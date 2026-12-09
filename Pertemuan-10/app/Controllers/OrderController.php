<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use App\Services\CheckoutService;
use App\Services\OrderWorkflowService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class OrderController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();

        $orders = $orderModel
            ->select('orders.*, payments.payment_status, payments.method AS payment_method, shipments.shipment_status, shipments.courier, shipments.tracking_number')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left')
            ->where('orders.user_id', $userId)
            ->orderBy('orders.order_date', 'DESC')
            ->paginate(10, 'orders');

        return view('frontend/orders', [
            'title'     => 'Riwayat Pesanan — ShopEase',
            'orders'    => $orders,
            'pager'     => $orderModel->pager,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function show(int $orderId): string|ResponseInterface
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($orderId);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        // BR-006 & AC-10: Customer can ONLY view their own orders
        if ((int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'title'   => 'Akses Ditolak (403)',
                'message' => 'Anda hanya dapat melihat detail pesanan milik Anda sendiri.',
            ]));
        }

        $itemModel = new OrderItemModel();
        $logModel  = new OrderStatusLogModel();
        $workflow  = new OrderWorkflowService();

        $uploadCheck = $workflow->canUploadPaymentProof(
            (string) ($order['payment_status'] ?? 'unpaid'),
            (string) $order['order_status']
        );

        return view('frontend/order_detail', [
            'title'           => 'Detail Pesanan ' . $order['order_number'] . ' — ShopEase',
            'order'           => $order,
            'items'           => $itemModel->getByOrderId($orderId),
            'timeline'        => $logModel->getTimeline($orderId),
            'canUploadProof'  => $uploadCheck['allowed'],
            'cartCount'       => $this->getCartCount(),
        ]);
    }

    public function uploadPayment(int $orderId): RedirectResponse|ResponseInterface
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($orderId);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ((int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'title'   => 'Akses Ditolak (403)',
                'message' => 'Anda tidak berwenang mengunggah bukti pembayaran untuk pesanan ini.',
            ]));
        }

        $workflow = new OrderWorkflowService();
        $check    = $workflow->canUploadPaymentProof(
            (string) ($order['payment_status'] ?? 'unpaid'),
            (string) $order['order_status']
        );

        if (! $check['allowed']) {
            return redirect()->to('/orders/' . $orderId)->with('error', $check['message']);
        }

        // Strict upload validation (Section 13): max 2MB, jpg/jpeg/png/pdf, validated MIME & ext
        $rules = [
            'proof_file' => [
                'label' => 'Bukti Pembayaran',
                'rules' => 'uploaded[proof_file]|max_size[proof_file,2048]|ext_in[proof_file,jpg,jpeg,png,pdf]|mime_in[proof_file,image/jpeg,image/png,application/pdf]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/orders/' . $orderId)->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('proof_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/orders/' . $orderId)->with('error', 'File bukti pembayaran tidak valid.');
        }

        $uploadDir = WRITEPATH . 'uploads/payments';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        // Remove old proof file if re-uploading after rejection
        if (! empty($order['proof_file'])) {
            $oldPath = $uploadDir . DIRECTORY_SEPARATOR . basename($order['proof_file']);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $now          = date('Y-m-d H:i:s');
        $paymentModel = new PaymentModel();
        $logModel     = new OrderStatusLogModel();

        $oldPaymentStatus = (string) ($order['payment_status'] ?? 'unpaid');
        $oldOrderStatus   = (string) $order['order_status'];

        $paymentModel->where('order_id', $orderId)->set([
            'proof_file'        => $newName,
            'payment_status'    => 'submitted',
            'verification_note' => null,
        ])->update();

        $orderModel->update($orderId, [
            'order_status'      => 'waiting_verification',
            'status_updated_by' => $userId,
            'status_updated_at' => $now,
        ]);

        $logModel->record($orderId, $userId, 'payment', $oldPaymentStatus, 'submitted', 'Customer mengunggah bukti pembayaran.');
        $logModel->record($orderId, $userId, 'order', $oldOrderStatus, 'waiting_verification', 'Menunggu verifikasi pembayaran oleh admin.');

        return redirect()->to('/orders/' . $orderId)->with('success', 'Bukti pembayaran berhasil diunggah. Pesanan Anda menunggu verifikasi admin.');
    }

    public function cancel(int $orderId): RedirectResponse|ResponseInterface
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($orderId);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ((int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'title'   => 'Akses Ditolak (403)',
                'message' => 'Anda tidak berwenang membatalkan pesanan ini.',
            ]));
        }

        $workflow = new OrderWorkflowService();
        $check    = $workflow->canTransitionOrderStatus(
            (string) $order['order_status'],
            'cancelled',
            'customer',
            (string) ($order['payment_status'] ?? 'unpaid')
        );

        if (! $check['allowed']) {
            return redirect()->to('/orders/' . $orderId)->with('error', $check['message']);
        }

        try {
            $checkoutService = new CheckoutService();
            $checkoutService->cancelOrderAndRestoreStock($orderId, $userId, 'Dibatalkan oleh customer sebelum pembayaran.');

            return redirect()->to('/orders/' . $orderId)->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
        } catch (Throwable $e) {
            return redirect()->to('/orders/' . $orderId)->with('error', $e->getMessage());
        }
    }

    public function confirmReceived(int $orderId): RedirectResponse|ResponseInterface
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($orderId);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ((int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'title'   => 'Akses Ditolak (403)',
                'message' => 'Anda tidak berwenang mengonfirmasi pesanan ini.',
            ]));
        }

        $workflow = new OrderWorkflowService();
        $check    = $workflow->canTransitionOrderStatus(
            (string) $order['order_status'],
            'completed',
            'customer',
            (string) ($order['payment_status'] ?? 'unpaid')
        );

        if (! $check['allowed']) {
            return redirect()->to('/orders/' . $orderId)->with('error', $check['message']);
        }

        $now           = date('Y-m-d H:i:s');
        $shipmentModel = new ShipmentModel();
        $logModel      = new OrderStatusLogModel();

        $orderModel->update($orderId, [
            'order_status'      => 'completed',
            'status_updated_by' => $userId,
            'status_updated_at' => $now,
        ]);

        $shipmentModel->where('order_id', $orderId)->set([
            'shipment_status' => 'delivered',
            'delivered_at'    => $now,
            'updated_by'      => $userId,
        ])->update();

        $logModel->record($orderId, $userId, 'order', 'shipped', 'completed', 'Customer mengonfirmasi pesanan telah diterima.');

        return redirect()->to('/orders/' . $orderId)->with('success', 'Terima kasih! Pesanan ditandai selesai.');
    }

    /**
     * Securely serve uploaded payment proof only to the order owner, admin, or operator.
     */
    public function viewPaymentProof(int $orderId): ResponseInterface
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getFullOrder($orderId);

        if (! $order || empty($order['proof_file'])) {
            throw PageNotFoundException::forPageNotFound('Bukti pembayaran tidak ditemukan.');
        }

        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('user_role');

        if (! in_array($role, ['admin', 'operator'], true) && (int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'title'   => 'Akses Ditolak (403)',
                'message' => 'Anda tidak memiliki izin melihat bukti pembayaran ini.',
            ]));
        }

        $safeName = basename($order['proof_file']);
        $filePath = WRITEPATH . 'uploads/payments/' . $safeName;
        if (! is_file($filePath)) {
            throw PageNotFoundException::forPageNotFound('File bukti pembayaran tidak ditemukan di server.');
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $safeName . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($filePath));
    }
}
