<?php

namespace App\Services;

use InvalidArgumentException;

class OrderCalculationService
{
    public const FLAT_SHIPPING_COST      = '15000.00';
    public const FREE_SHIPPING_THRESHOLD = '500000.00';

    /**
     * Validate item availability and quantity against BR-002 and BR-003.
     *
     * @return array{valid: bool, message: string}
     */
    public function validateItemForPurchase(
        int $quantity,
        int $availableStock,
        string $productStatus = 'active',
        bool $categoryActive = true
    ): array {
        if ($productStatus !== 'active' || ! $categoryActive) {
            return [
                'valid'   => false,
                'message' => 'Produk tidak aktif dan tidak dapat dibeli.',
            ];
        }

        if ($quantity < 1) {
            return [
                'valid'   => false,
                'message' => 'Kuantitas item minimal 1.',
            ];
        }

        if ($availableStock < 1) {
            return [
                'valid'   => false,
                'message' => 'Stok produk sedang habis.',
            ];
        }

        if ($quantity > $availableStock) {
            return [
                'valid'   => false,
                'message' => "Kuantitas melebihi stok tersedia ({$availableStock} unit).",
            ];
        }

        return ['valid' => true, 'message' => 'OK'];
    }

    /**
     * Calculate exact subtotal using decimal arithmetic (BR-005).
     */
    public function calculateItemSubtotal(string|float|int $unitPrice, int $quantity): string
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Kuantitas item harus minimal 1.');
        }

        $priceNormalized = number_format((float) $unitPrice, 2, '.', '');
        if ((float) $priceNormalized < 0) {
            throw new InvalidArgumentException('Harga produk tidak boleh negatif.');
        }

        return bcmul($priceNormalized, (string) $quantity, 2);
    }

    /**
     * Shipping cost rule: flat Rp 15.000, gratis ongkir untuk belanja >= Rp 500.000.
     */
    public function calculateShippingCost(string|float|int $subtotal): string
    {
        $subNormalized = number_format((float) $subtotal, 2, '.', '');
        if (bccomp($subNormalized, '0.00', 2) <= 0) {
            return '0.00';
        }

        if (bccomp($subNormalized, self::FREE_SHIPPING_THRESHOLD, 2) >= 0) {
            return '0.00';
        }

        return self::FLAT_SHIPPING_COST;
    }

    /**
     * Build backend-recalculated order summary and snapshots from authoritative DB items (BR-004, BR-005).
     *
     * @param array<int, array<string, mixed>> $items
     * @return array{
     *   items: array<int, array<string, mixed>>,
     *   subtotal: string,
     *   shipping_cost: string,
     *   total: string
     * }
     */
    public function calculateOrderSummary(array $items): array
    {
        if (empty($items)) {
            throw new InvalidArgumentException('Keranjang belanja kosong.');
        }

        $subtotal      = '0.00';
        $snapshotItems = [];

        foreach ($items as $item) {
            $qty            = (int) ($item['quantity'] ?? 0);
            $stock          = (int) ($item['stock'] ?? 0);
            $status         = (string) ($item['status'] ?? 'inactive');
            $categoryActive = (bool) ($item['category_active'] ?? true);

            $check = $this->validateItemForPurchase($qty, $stock, $status, $categoryActive);
            if (! $check['valid']) {
                $productName = (string) ($item['name'] ?? 'Produk');
                throw new InvalidArgumentException("{$productName}: {$check['message']}");
            }

            $unitPrice    = number_format((float) $item['price'], 2, '.', '');
            $itemSubtotal = $this->calculateItemSubtotal($unitPrice, $qty);
            $subtotal     = bcadd($subtotal, $itemSubtotal, 2);

            $snapshotItems[] = [
                'product_id'   => (int) $item['product_id'],
                'product_name' => (string) $item['name'],
                'price'        => $unitPrice,
                'quantity'     => $qty,
                'subtotal'     => $itemSubtotal,
            ];
        }

        $shippingCost = $this->calculateShippingCost($subtotal);
        $total        = bcadd($subtotal, $shippingCost, 2);

        return [
            'items'         => $snapshotItems,
            'subtotal'      => $subtotal,
            'shipping_cost' => $shippingCost,
            'total'         => $total,
        ];
    }
}
