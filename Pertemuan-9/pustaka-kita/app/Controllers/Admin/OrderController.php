<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function index()
    {
        $statusFilter   = $this->request->getGet('status');
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $orders   = $orderModel->getAdminOrders($statusFilter);
        $orderIds = array_column($orders, 'id');
        $itemsMap = $orderItemModel->getGroupedByOrderIds($orderIds);

        return view('admin/orders/index', [
            'title'        => 'Kelola Pesanan — Admin PustakaKita',
            'orders'       => $orders,
            'itemsMap'     => $itemsMap,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function updateStatus(int $id)
    {
        $allowedStatuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
        $newStatus       = (string) $this->request->getPost('status');

        if (! in_array($newStatus, $allowedStatuses, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $order          = $orderModel->find($id);

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $oldStatus = $order['status'];

        // Prevent re-activating a cancelled order
        if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.');
        }

        if ($oldStatus === $newStatus) {
            return redirect()->back()->with('success', 'Status pesanan tidak berubah.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $orderModel->update($id, ['status' => $newStatus]);

        // Automatically restock books exactly once when transitioning to cancelled
        if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
            $items = $orderItemModel->getByOrderId($id);
            foreach ($items as $item) {
                if (! empty($item['book_id'])) {
                    $db->table('books')
                        ->where('id', (int) $item['book_id'])
                        ->set('stock', 'stock + ' . (int) $item['quantity'], false)
                        ->update();
                }
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memperbarui status pesanan.');
        }

        $msg = 'Status pesanan ' . $order['order_code'] . ' diperbarui menjadi ' . strtoupper($newStatus) . '.';
        if ($newStatus === 'cancelled') {
            $msg .= ' Stok buku telah dikembalikan secara otomatis.';
        }

        return redirect()->back()->with('success', $msg);
    }
}
