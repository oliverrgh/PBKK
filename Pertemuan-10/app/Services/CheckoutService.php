<?php

namespace App\Services;

use App\Models\AddressModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

class CheckoutService
{
    private BaseConnection $db;
    private OrderCalculationService $calculator;

    public function __construct(?BaseConnection $db = null, ?OrderCalculationService $calculator = null)
    {
        $this->db         = $db ?? db_connect();
        $this->calculator = $calculator ?? new OrderCalculationService();
    }

    /**
     * Execute atomic checkout transaction (BR-001..BR-010, BR-012):
     * - Locks product rows (FOR UPDATE) to prevent race-condition overselling
     * - Re-validates product active status & stock on backend
     * - Snapshots product name & price into order_items
     * - Recalculates subtotal, shipping_cost, total on backend
     * - Deducts stock atomically
     * - Creates order, order_items, payment, shipment, and audit log
     * - Clears user's cart
     *
     * @return array{order_id: int, order_number: string, total: string}
     */
    public function processCheckout(
        int $userId,
        int $addressId,
        string $paymentMethod = 'Transfer Bank BCA',
        ?string $notes = null
    ): array {
        $addressModel = new AddressModel();
        $address      = $addressModel->findUserAddress($addressId, $userId);
        if (! $address) {
            throw new RuntimeException('Alamat pengiriman tidak valid.');
        }

        $cartModel = new CartModel();
        $cart      = $cartModel->where('user_id', $userId)->first();
        if (! $cart) {
            throw new RuntimeException('Keranjang belanja Anda masih kosong.');
        }

        $this->db->transBegin();

        try {
            // Lock cart items and product rows to avoid concurrent stock overselling
            $sql = 'SELECT ci.id AS cart_item_id, ci.product_id, ci.quantity,
                           p.name, p.price, p.stock, p.status, c.is_active AS category_active
                    FROM cart_items ci
                    INNER JOIN products p ON p.id = ci.product_id
                    INNER JOIN categories c ON c.id = p.category_id
                    WHERE ci.cart_id = ?
                    FOR UPDATE';

            $lockedItems = $this->db->query($sql, [$cart['id']])->getResultArray();

            if (empty($lockedItems)) {
                throw new RuntimeException('Keranjang belanja Anda kosong atau sudah diproses.');
            }

            // Re-validate stock, active status, and recalculate totals strictly on backend
            $summary = $this->calculator->calculateOrderSummary($lockedItems);

            // Deduct stock atomically
            foreach ($summary['items'] as $snapItem) {
                $this->db->query(
                    'UPDATE products SET stock = stock - ?, updated_at = ? WHERE id = ? AND stock >= ?',
                    [$snapItem['quantity'], date('Y-m-d H:i:s'), $snapItem['product_id'], $snapItem['quantity']]
                );

                if ($this->db->affectedRows() !== 1) {
                    throw new RuntimeException("Stok untuk {$snapItem['product_name']} tidak mencukupi.");
                }
            }

            $now         = date('Y-m-d H:i:s');
            $orderModel  = new OrderModel();
            $orderNumber = $orderModel->generateOrderNumber();

            $orderId = (int) $orderModel->insert([
                'user_id'           => $userId,
                'address_id'        => $addressId,
                'order_number'      => $orderNumber,
                'order_date'        => $now,
                'subtotal'          => $summary['subtotal'],
                'shipping_cost'     => $summary['shipping_cost'],
                'total'             => $summary['total'],
                'order_status'      => 'pending_payment',
                'notes'             => $notes ? trim($notes) : null,
                'status_updated_by' => $userId,
                'status_updated_at' => $now,
            ], true);

            $orderItemModel = new OrderItemModel();
            foreach ($summary['items'] as $snapItem) {
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $snapItem['product_id'],
                    'product_name' => $snapItem['product_name'],
                    'price'        => $snapItem['price'],
                    'quantity'     => $snapItem['quantity'],
                    'subtotal'     => $snapItem['subtotal'],
                ]);
            }

            $paymentModel = new PaymentModel();
            $paymentModel->insert([
                'order_id'       => $orderId,
                'method'         => $paymentMethod,
                'amount'         => $summary['total'],
                'proof_file'     => null,
                'payment_status' => 'unpaid',
            ]);

            $shipmentModel = new ShipmentModel();
            $shipmentModel->insert([
                'order_id'        => $orderId,
                'courier'         => null,
                'tracking_number' => null,
                'shipment_status' => 'pending',
            ]);

            $logModel = new OrderStatusLogModel();
            $logModel->record(
                $orderId,
                $userId,
                'order',
                null,
                'pending_payment',
                'Pesanan dibuat melalui checkout. Menunggu pembayaran.'
            );

            // Clear user's cart
            $this->db->table('cart_items')->where('cart_id', $cart['id'])->delete();

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Terjadi kesalahan transaksi database saat menyimpan pesanan.');
            }

            $this->db->transCommit();

            return [
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
                'total'        => $summary['total'],
            ];
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Cancel an order and restore stock atomically in a database transaction.
     */
    public function cancelOrderAndRestoreStock(int $orderId, int $actorId, string $reason = 'Pesanan dibatalkan.'): void
    {
        $this->db->transBegin();

        try {
            $order = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $order) {
                throw new RuntimeException('Pesanan tidak ditemukan.');
            }

            if (in_array($order['order_status'], ['shipped', 'completed', 'cancelled'], true)) {
                throw new RuntimeException('Pesanan dengan status saat ini tidak dapat dibatalkan.');
            }

            $items = $this->db->table('order_items')->where('order_id', $orderId)->get()->getResultArray();
            $now   = date('Y-m-d H:i:s');

            foreach ($items as $item) {
                if (! empty($item['product_id'])) {
                    $this->db->query(
                        'UPDATE products SET stock = stock + ?, updated_at = ? WHERE id = ?',
                        [(int) $item['quantity'], $now, (int) $item['product_id']]
                    );
                }
            }

            $oldStatus = $order['order_status'];
            $this->db->table('orders')->where('id', $orderId)->update([
                'order_status'      => 'cancelled',
                'status_updated_by' => $actorId,
                'status_updated_at' => $now,
                'updated_at'        => $now,
            ]);

            $logModel = new OrderStatusLogModel();
            $logModel->record($orderId, $actorId, 'order', $oldStatus, 'cancelled', $reason);

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Gagal membatalkan pesanan.');
            }

            $this->db->transCommit();
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}
