<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use App\Services\CheckoutService;
use App\Services\OrderWorkflowService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orderModel    = new OrderModel();
        $search        = trim((string) $this->request->getGet('q'));
        $orderStatus   = trim((string) $this->request->getGet('order_status'));
        $paymentStatus = trim((string) $this->request->getGet('payment_status'));

        $orders = $orderModel
            ->buildAdminListQuery($search ?: null, $orderStatus ?: null, $paymentStatus ?: null)
            ->paginate(12, 'admin_orders');

        return view('admin/orders/index', [
            'title'                => 'Manajemen Pesanan — ShopEase',
            'orders'               => $orders,
            'pager'                => $orderModel->pager,
            'search'               => $search,
            'currentOrderStatus'   => $orderStatus,
            'currentPaymentStatus' => $paymentStatus,
        ]);
    }

    public function show(int $id): string
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($id);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $itemModel = new OrderItemModel();
        $logModel  = new OrderStatusLogModel();
        $workflow  = new OrderWorkflowService();
        $role      = (string) session()->get('user_role');

        $verifyCheck   = $workflow->canVerifyPayment((string) ($order['payment_status'] ?? 'unpaid'), (string) $order['order_status'], $role);
        $shipmentCheck = $workflow->canUpdateShipment((string) $order['order_status'], (string) ($order['payment_status'] ?? 'unpaid'), $role);

        return view('admin/orders/show', [
            'title'             => 'Detail Pesanan ' . $order['order_number'] . ' — ShopEase',
            'order'             => $order,
            'items'             => $itemModel->getByOrderId($id),
            'timeline'          => $logModel->getTimeline($id),
            'canVerifyPayment'  => $verifyCheck['allowed'],
            'canUpdateShipment' => $shipmentCheck['allowed'],
            'shipmentReason'    => $shipmentCheck['message'],
        ]);
    }

    /**
     * Admin-only payment verification (BR-007, FR-015, AC-11).
     */
    public function verifyPayment(int $id): RedirectResponse
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($id);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $role     = (string) session()->get('user_role');
        $actorId  = (int) session()->get('user_id');
        $workflow = new OrderWorkflowService();

        $check = $workflow->canVerifyPayment(
            (string) ($order['payment_status'] ?? 'unpaid'),
            (string) $order['order_status'],
            $role
        );

        if (! $check['allowed']) {
            return redirect()->to('/admin/orders/' . $id)->with('error', $check['message']);
        }

        $rules = [
            'decision'          => 'required|in_list[verified,rejected]',
            'verification_note' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/orders/' . $id)->with('errors', $this->validator->getErrors());
        }

        $decision = (string) $this->request->getPost('decision');
        $note     = trim((string) $this->request->getPost('verification_note'));
        $now      = date('Y-m-d H:i:s');

        $paymentModel = new PaymentModel();
        $logModel     = new OrderStatusLogModel();

        $paymentModel->where('order_id', $id)->set([
            'payment_status'    => $decision,
            'verification_note' => $note ?: ($decision === 'verified' ? 'Pembayaran disetujui.' : 'Bukti pembayaran ditolak.'),
            'verified_by'       => $actorId,
            'verified_at'       => $now,
        ])->update();

        $oldOrderStatus = (string) $order['order_status'];
        $newOrderStatus = $decision === 'verified' ? 'processing' : 'pending_payment';

        $orderModel->update($id, [
            'order_status'      => $newOrderStatus,
            'status_updated_by' => $actorId,
            'status_updated_at' => $now,
        ]);

        $logModel->record($id, $actorId, 'payment', 'submitted', $decision, $note ?: "Status pembayaran diubah menjadi {$decision}.");
        $logModel->record($id, $actorId, 'order', $oldOrderStatus, $newOrderStatus, $decision === 'verified' ? 'Pembayaran terverifikasi, pesanan siap diproses.' : 'Bukti pembayaran ditolak, menunggu unggah ulang customer.');

        $msg = $decision === 'verified'
            ? 'Pembayaran berhasil diverifikasi. Status pesanan diperbarui menjadi Diproses.'
            : 'Bukti pembayaran ditolak. Customer dapat mengunggah ulang bukti pembayaran.';

        return redirect()->to('/admin/orders/' . $id)->with('success', $msg);
    }

    /**
     * Update order status with strict state-transition and role checks (BR-008, BR-011, BR-012).
     */
    public function updateStatus(int $id): RedirectResponse
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($id);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $rules = [
            'order_status' => 'required|in_list[pending_payment,waiting_verification,processing,shipped,completed,cancelled]',
            'note'         => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/orders/' . $id)->with('errors', $this->validator->getErrors());
        }

        $targetStatus = (string) $this->request->getPost('order_status');
        $note         = trim((string) $this->request->getPost('note'));
        $role         = (string) session()->get('user_role');
        $actorId      = (int) session()->get('user_id');

        $workflow = new OrderWorkflowService();
        $check    = $workflow->canTransitionOrderStatus(
            (string) $order['order_status'],
            $targetStatus,
            $role,
            (string) ($order['payment_status'] ?? 'unpaid')
        );

        if (! $check['allowed']) {
            return redirect()->to('/admin/orders/' . $id)->with('error', $check['message']);
        }

        if ($targetStatus === 'cancelled') {
            try {
                $checkoutService = new CheckoutService();
                $checkoutService->cancelOrderAndRestoreStock($id, $actorId, $note ?: 'Pesanan dibatalkan oleh administrator.');
                return redirect()->to('/admin/orders/' . $id)->with('success', 'Pesanan dibatalkan dan stok produk dikembalikan.');
            } catch (Throwable $e) {
                return redirect()->to('/admin/orders/' . $id)->with('error', $e->getMessage());
            }
        }

        $now       = date('Y-m-d H:i:s');
        $oldStatus = (string) $order['order_status'];

        $orderModel->update($id, [
            'order_status'      => $targetStatus,
            'status_updated_by' => $actorId,
            'status_updated_at' => $now,
        ]);

        $logModel = new OrderStatusLogModel();
        $logModel->record($id, $actorId, 'order', $oldStatus, $targetStatus, $note ?: 'Status pesanan diperbarui.');

        return redirect()->to('/admin/orders/' . $id)->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Operator & Admin shipment fulfillment update (FR-016, AC-12).
     */
    public function updateShipment(int $id): RedirectResponse
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($id);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $role     = (string) session()->get('user_role');
        $actorId  = (int) session()->get('user_id');
        $workflow = new OrderWorkflowService();

        $check = $workflow->canUpdateShipment(
            (string) $order['order_status'],
            (string) ($order['payment_status'] ?? 'unpaid'),
            $role
        );

        if (! $check['allowed']) {
            return redirect()->to('/admin/orders/' . $id)->with('error', $check['message']);
        }

        $rules = [
            'courier'         => 'required|min_length[2]|max_length[80]',
            'tracking_number' => 'permit_empty|max_length[100]',
            'shipment_status' => 'required|in_list[pending,packed,shipped,delivered]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/admin/orders/' . $id)->withInput()->with('errors', $this->validator->getErrors());
        }

        $courier        = trim((string) $this->request->getPost('courier'));
        $trackingNumber = trim((string) $this->request->getPost('tracking_number'));
        $shipmentStatus = (string) $this->request->getPost('shipment_status');

        if (in_array($shipmentStatus, ['shipped', 'delivered'], true) && $trackingNumber === '') {
            return redirect()->to('/admin/orders/' . $id)->withInput()->with('error', 'Nomor resi wajib diisi saat status pengiriman Dikirim atau Terkirim.');
        }

        $now           = date('Y-m-d H:i:s');
        $shipmentModel = new ShipmentModel();
        $logModel      = new OrderStatusLogModel();

        $oldShipmentStatus = (string) ($order['shipment_status'] ?? 'pending');
        $updateData        = [
            'courier'         => $courier,
            'tracking_number' => $trackingNumber ?: null,
            'shipment_status' => $shipmentStatus,
            'updated_by'      => $actorId,
        ];

        if ($shipmentStatus === 'shipped' && empty($order['shipped_at'])) {
            $updateData['shipped_at'] = $now;
        }
        if ($shipmentStatus === 'delivered') {
            if (empty($order['shipped_at'])) {
                $updateData['shipped_at'] = $now;
            }
            $updateData['delivered_at'] = $now;
        }

        $shipmentModel->where('order_id', $id)->set($updateData)->update();

        $logModel->record(
            $id,
            $actorId,
            'shipment',
            $oldShipmentStatus,
            $shipmentStatus,
            "Kurir: {$courier}" . ($trackingNumber ? " | Resi: {$trackingNumber}" : '')
        );

        // Synchronize order_status cleanly when shipped/delivered
        $oldOrderStatus = (string) $order['order_status'];
        if ($shipmentStatus === 'shipped' && $oldOrderStatus === 'processing') {
            $orderModel->update($id, [
                'order_status'      => 'shipped',
                'status_updated_by' => $actorId,
                'status_updated_at' => $now,
            ]);
            $logModel->record($id, $actorId, 'order', $oldOrderStatus, 'shipped', 'Pesanan dikirim oleh kurir ' . $courier . '.');
        } elseif ($shipmentStatus === 'delivered' && in_array($oldOrderStatus, ['processing', 'shipped'], true)) {
            $orderModel->update($id, [
                'order_status'      => 'completed',
                'status_updated_by' => $actorId,
                'status_updated_at' => $now,
            ]);
            $logModel->record($id, $actorId, 'order', $oldOrderStatus, 'completed', 'Pengiriman selesai / paket diterima.');
        }

        return redirect()->to('/admin/orders/' . $id)->with('success', 'Data pengiriman berhasil diperbarui.');
    }
}
