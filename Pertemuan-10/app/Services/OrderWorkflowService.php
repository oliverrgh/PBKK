<?php

namespace App\Services;

class OrderWorkflowService
{
    public const ORDER_STATUSES = [
        'pending_payment',
        'waiting_verification',
        'processing',
        'shipped',
        'completed',
        'cancelled',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid',
        'submitted',
        'verified',
        'rejected',
    ];

    public const SHIPMENT_STATUSES = [
        'pending',
        'packed',
        'shipped',
        'delivered',
    ];

    /**
     * Allowed order status transitions (Section 9.1 & BR-008).
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED_ORDER_TRANSITIONS = [
        'pending_payment'      => ['waiting_verification', 'cancelled'],
        'waiting_verification' => ['processing', 'pending_payment', 'cancelled'],
        'processing'           => ['shipped', 'cancelled'],
        'shipped'              => ['completed'],
        'completed'            => [],
        'cancelled'            => [],
    ];

    /**
     * Check whether a user role is allowed to verify/reject payments (BR-007).
     *
     * @return array{allowed: bool, message: string}
     */
    public function canVerifyPayment(string $paymentStatus, string $orderStatus, string $role): array
    {
        if ($role !== 'admin') {
            return ['allowed' => false, 'message' => 'Hanya administrator yang berwenang memverifikasi pembayaran.'];
        }

        if ($orderStatus === 'cancelled' || $orderStatus === 'completed') {
            return ['allowed' => false, 'message' => 'Pembayaran tidak dapat diverifikasi untuk pesanan yang sudah selesai atau dibatalkan.'];
        }

        if ($paymentStatus !== 'submitted') {
            return ['allowed' => false, 'message' => 'Hanya bukti pembayaran berstatus menunggu verifikasi yang dapat diproses.'];
        }

        return ['allowed' => true, 'message' => 'OK'];
    }

    /**
     * Check whether customer can upload/re-upload payment proof.
     *
     * @return array{allowed: bool, message: string}
     */
    public function canUploadPaymentProof(string $paymentStatus, string $orderStatus): array
    {
        if (! in_array($orderStatus, ['pending_payment', 'waiting_verification'], true)) {
            return ['allowed' => false, 'message' => 'Bukti pembayaran tidak dapat diunggah untuk status pesanan saat ini.'];
        }

        if (! in_array($paymentStatus, ['unpaid', 'rejected'], true)) {
            return ['allowed' => false, 'message' => 'Bukti pembayaran sudah diunggah atau sudah terverifikasi.'];
        }

        return ['allowed' => true, 'message' => 'OK'];
    }

    /**
     * Validate order status transition by backend rules and role.
     *
     * @return array{allowed: bool, message: string}
     */
    public function canTransitionOrderStatus(string $from, string $to, string $role, string $paymentStatus): array
    {
        if (! in_array($to, self::ORDER_STATUSES, true)) {
            return ['allowed' => false, 'message' => 'Status pesanan tujuan tidak valid.'];
        }

        if ($from === $to) {
            return ['allowed' => true, 'message' => 'OK'];
        }

        $allowedTargets = self::ALLOWED_ORDER_TRANSITIONS[$from] ?? [];
        if (! in_array($to, $allowedTargets, true)) {
            return ['allowed' => false, 'message' => "Transisi status pesanan dari '{$from}' ke '{$to}' tidak diizinkan."];
        }

        // Cannot move to processing/shipped/completed unless payment is verified (BR-008)
        if (in_array($to, ['processing', 'shipped', 'completed'], true) && $paymentStatus !== 'verified') {
            return ['allowed' => false, 'message' => 'Pesanan tidak dapat diproses atau dikirim sebelum pembayaran diverifikasi.'];
        }

        // Operator can only handle fulfillment transitions (processing -> shipped -> completed)
        if ($role === 'operator') {
            if (! in_array($to, ['shipped', 'completed'], true)) {
                return ['allowed' => false, 'message' => 'Operator hanya berwenang memperbarui status pengiriman dan penyelesaian pesanan.'];
            }
        } elseif ($role === 'customer') {
            $customerAllowed = ($from === 'pending_payment' && $to === 'cancelled')
                || ($from === 'shipped' && $to === 'completed');
            if (! $customerAllowed) {
                return ['allowed' => false, 'message' => 'Customer tidak berwenang mengubah status pesanan ke status tersebut.'];
            }
        } elseif ($role !== 'admin') {
            return ['allowed' => false, 'message' => 'Role tidak memiliki hak akses mengubah status pesanan.'];
        }

        return ['allowed' => true, 'message' => 'OK'];
    }

    /**
     * Validate whether role can update shipment info.
     *
     * @return array{allowed: bool, message: string}
     */
    public function canUpdateShipment(string $orderStatus, string $paymentStatus, string $role): array
    {
        if (! in_array($role, ['admin', 'operator'], true)) {
            return ['allowed' => false, 'message' => 'Hanya admin atau operator yang dapat mengelola pengiriman.'];
        }

        if ($paymentStatus !== 'verified') {
            return ['allowed' => false, 'message' => 'Pengiriman hanya dapat diperbarui setelah pembayaran diverifikasi.'];
        }

        if (! in_array($orderStatus, ['processing', 'shipped', 'completed'], true)) {
            return ['allowed' => false, 'message' => 'Status pesanan saat ini belum siap untuk pengiriman.'];
        }

        return ['allowed' => true, 'message' => 'OK'];
    }

    /**
     * BR-011: Paid orders must never be physically deleted via admin UI.
     */
    public function canPhysicallyDeleteOrder(string $paymentStatus): bool
    {
        return false;
    }
}
