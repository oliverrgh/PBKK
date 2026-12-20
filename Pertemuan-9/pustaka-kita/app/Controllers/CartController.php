<?php

namespace App\Controllers;

use App\Models\BookModel;

class CartController extends BaseController
{
    public function index()
    {
        $cartData = $this->buildValidatedCart();

        return view('cart/index', [
            'title'    => 'Keranjang Belanja — PustakaKita',
            'items'    => $cartData['items'],
            'total'    => $cartData['total'],
            'warnings' => $cartData['warnings'],
        ]);
    }

    public function add()
    {
        $bookId = (int) $this->request->getPost('book_id');
        $qty    = max(1, (int) $this->request->getPost('quantity'));

        $bookModel = new BookModel();
        $book      = $bookModel->find($bookId);

        if (! $book) {
            return redirect()->back()->with('error', 'Buku tidak ditemukan.');
        }

        if ((int) $book['stock'] <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku "' . $book['title'] . '" sedang habis.');
        }

        $cart       = session()->get('cart') ?? [];
        $currentQty = (int) ($cart[$bookId] ?? 0);
        $newQty     = $currentQty + $qty;

        if ($newQty > (int) $book['stock']) {
            $newQty = (int) $book['stock'];
            $cart[$bookId] = $newQty;
            session()->set('cart', $cart);
            return redirect()->to('/cart')->with('warning', 'Jumlah buku "' . $book['title'] . '" disesuaikan dengan sisa stok (' . $book['stock'] . ').');
        }

        $cart[$bookId] = $newQty;
        session()->set('cart', $cart);

        return redirect()->back()->with('success', '"' . $book['title'] . '" berhasil ditambahkan ke keranjang.');
    }

    public function update()
    {
        $quantities = $this->request->getPost('quantities');
        if (! is_array($quantities)) {
            return redirect()->to('/cart');
        }

        $bookModel = new BookModel();
        $cart      = session()->get('cart') ?? [];
        $messages  = [];

        foreach ($quantities as $bookId => $qty) {
            $bookId = (int) $bookId;
            $qty    = (int) $qty;

            if ($qty <= 0) {
                unset($cart[$bookId]);
                continue;
            }

            $book = $bookModel->find($bookId);
            if (! $book || (int) $book['stock'] <= 0) {
                unset($cart[$bookId]);
                $messages[] = 'Sebagian buku dihapus karena tidak lagi tersedia.';
                continue;
            }

            if ($qty > (int) $book['stock']) {
                $qty = (int) $book['stock'];
                $messages[] = 'Jumlah "' . $book['title'] . '" disesuaikan ke stok maksimum (' . $book['stock'] . ').';
            }

            $cart[$bookId] = $qty;
        }

        session()->set('cart', $cart);

        if (! empty($messages)) {
            return redirect()->to('/cart')->with('warning', implode(' ', $messages));
        }

        return redirect()->to('/cart')->with('success', 'Keranjang belanja diperbarui.');
    }

    public function remove(string $bookId)
    {
        $cart = session()->get('cart') ?? [];
        $id   = (int) $bookId;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->set('cart', $cart);
        }

        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Build cart items validated against the latest DB prices & stock.
     */
    private function buildValidatedCart(): array
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return ['items' => [], 'total' => 0, 'warnings' => []];
        }

        $bookModel = new BookModel();
        $bookIds   = array_map('intval', array_keys($cart));
        $books     = $bookModel->select('books.*, categories.name AS category_name')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->whereIn('books.id', $bookIds)
            ->findAll();

        $booksById = [];
        foreach ($books as $b) {
            $booksById[(int) $b['id']] = $b;
        }

        $items       = [];
        $total       = 0;
        $warnings    = [];
        $updatedCart = [];

        foreach ($cart as $bookId => $qty) {
            $bookId = (int) $bookId;
            $qty    = (int) $qty;

            if (! isset($booksById[$bookId])) {
                $warnings[] = 'Satu item dihapus karena buku sudah tidak tersedia.';
                continue;
            }

            $book = $booksById[$bookId];
            if ((int) $book['stock'] <= 0) {
                $warnings[] = 'Buku "' . $book['title'] . '" dihapus dari keranjang karena stok habis.';
                continue;
            }

            if ($qty > (int) $book['stock']) {
                $qty = (int) $book['stock'];
                $warnings[] = 'Jumlah buku "' . $book['title'] . '" disesuaikan menjadi ' . $qty . ' sesuai stok terbaru.';
            }

            $price    = (int) $book['price'];
            $subtotal = $price * $qty;
            $total   += $subtotal;

            $updatedCart[$bookId] = $qty;
            $items[] = [
                'book'     => $book,
                'quantity' => $qty,
                'price'    => $price,
                'subtotal' => $subtotal,
            ];
        }

        session()->set('cart', $updatedCart);

        return [
            'items'    => $items,
            'total'    => $total,
            'warnings' => $warnings,
        ];
    }
}
