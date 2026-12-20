<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class OrderController extends BaseController
{
    public function checkout()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $bookModel = new BookModel();
        $bookIds   = array_map('intval', array_keys($cart));
        $books     = $bookModel->whereIn('id', $bookIds)->findAll();

        $booksById = [];
        foreach ($books as $b) {
            $booksById[(int) $b['id']] = $b;
        }

        $items = [];
        $total = 0;

        foreach ($cart as $bookId => $qty) {
            $bookId = (int) $bookId;
            $qty    = (int) $qty;
            if (! isset($booksById[$bookId])) {
                continue;
            }
            $book = $booksById[$bookId];
            if ((int) $book['stock'] < $qty || (int) $book['stock'] <= 0) {
                return redirect()->to('/cart')->with('error', 'Stok buku "' . $book['title'] . '" tidak mencukupi. Silakan periksa kembali keranjang Anda.');
            }
            $subtotal = (int) $book['price'] * $qty;
            $total   += $subtotal;
            $items[] = [
                'book'     => $book,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        if (empty($items)) {
            session()->remove('cart');
            return redirect()->to('/cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) session()->get('user_id'));

        return view('orders/checkout', [
            'title' => 'Checkout Pesanan — PustakaKita',
            'items' => $items,
            'total' => $total,
            'user'  => $user,
        ]);
    }

    public function process()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $rules = [
            'recipient_name'   => 'required|min_length[3]|max_length[120]',
            'phone'            => 'required|min_length[8]|max_length[30]',
            'shipping_address' => 'required|min_length[10]|max_length[1000]',
            'payment_method'   => 'required|in_list[Transfer Bank,E-Wallet (QRIS),Virtual Account,COD]',
            'notes'            => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db             = \Config\Database::connect();
        $bookModel      = new BookModel();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        // Validate latest stock & compute total from DB
        $preparedItems = [];
        $totalPrice    = 0;

        foreach ($cart as $bookId => $qty) {
            $bookId = (int) $bookId;
            $qty    = (int) $qty;

            if ($qty <= 0) {
                continue;
            }

            $book = $bookModel->find($bookId);
            if (! $book) {
                return redirect()->to('/cart')->with('error', 'Salah satu buku di keranjang sudah tidak tersedia.');
            }

            if ((int) $book['stock'] < $qty) {
                return redirect()->to('/cart')->with('error', 'Stok buku "' . $book['title'] . '" tersisa ' . $book['stock'] . '. Mohon sesuaikan jumlah pesanan.');
            }

            $price    = (int) $book['price'];
            $subtotal = $price * $qty;
            $totalPrice += $subtotal;

            $preparedItems[] = [
                'book_id'     => $bookId,
                'book_title'  => $book['title'],
                'book_format' => $book['format'],
                'price'       => $price,
                'quantity'    => $qty,
                'subtotal'    => $subtotal,
            ];
        }

        if (empty($preparedItems)) {
            return redirect()->to('/cart')->with('error', 'Tidak ada item valid untuk diproses.');
        }

        // Generate unique order code: PK-YYYYMMDD-XXXXX
        $orderCode = 'PK-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $orderCode = substr($orderCode, 0, 17); // PK-YYYYMMDD-XXXXX (17 chars)

        $db->transStart();

        $orderId = $orderModel->insert([
            'order_code'       => $orderCode,
            'user_id'          => (int) session()->get('user_id'),
            'recipient_name'   => trim((string) $this->request->getPost('recipient_name')),
            'phone'            => trim((string) $this->request->getPost('phone')),
            'shipping_address' => trim((string) $this->request->getPost('shipping_address')),
            'payment_method'   => (string) $this->request->getPost('payment_method'),
            'total_price'      => $totalPrice,
            'status'           => 'pending',
            'notes'            => trim((string) $this->request->getPost('notes')) ?: null,
        ]);

        foreach ($preparedItems as $item) {
            $orderItemModel->insert([
                'order_id'    => $orderId,
                'book_id'     => $item['book_id'],
                'book_title'  => $item['book_title'],
                'book_format' => $item['book_format'],
                'price'       => $item['price'],
                'quantity'    => $item['quantity'],
                'subtotal'    => $item['subtotal'],
            ]);

            // Deduct stock atomically
            $db->table('books')
                ->where('id', $item['book_id'])
                ->where('stock >=', $item['quantity'])
                ->set('stock', 'stock - ' . (int) $item['quantity'], false)
                ->update();

            if ($db->affectedRows() === 0) {
                $db->transRollback();
                return redirect()->to('/cart')->with('error', 'Stok buku "' . $item['book_title'] . '" baru saja berubah. Silakan coba lagi.');
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }

        session()->remove('cart');

        return redirect()->to('/my-orders')->with('success', 'Pesanan ' . $orderCode . ' berhasil dibuat! Terima kasih telah berbelanja di PustakaKita.');
    }

    public function myOrders()
    {
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $orders   = $orderModel->getUserOrders((int) session()->get('user_id'));
        $orderIds = array_column($orders, 'id');
        $itemsMap = $orderItemModel->getGroupedByOrderIds($orderIds);

        return view('orders/my_orders', [
            'title'    => 'Pesanan Saya — PustakaKita',
            'orders'   => $orders,
            'itemsMap' => $itemsMap,
        ]);
    }
}
