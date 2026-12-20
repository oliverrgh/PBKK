<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(int|float|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('cart_item_count')) {
    function cart_item_count(): int
    {
        $cart = session()->get('cart') ?? [];
        if (! is_array($cart)) {
            return 0;
        }
        $total = 0;
        foreach ($cart as $qty) {
            $total += (int) $qty;
        }
        return $total;
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): array
    {
        return match ($status) {
            'pending'   => ['label' => 'Menunggu Pembayaran', 'class' => 'badge-status-pending'],
            'paid'      => ['label' => 'Dibayar', 'class' => 'badge-status-paid'],
            'shipped'   => ['label' => 'Dikirim', 'class' => 'badge-status-shipped'],
            'completed' => ['label' => 'Selesai', 'class' => 'badge-status-completed'],
            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'badge-status-cancelled'],
            default     => ['label' => ucfirst($status), 'class' => 'bg-secondary text-white'],
        };
    }
}

if (! function_exists('book_cover_url')) {
    function book_cover_url(?string $coverImage): ?string
    {
        if (empty($coverImage)) {
            return null;
        }
        return base_url('uploads/books/' . $coverImage);
    }
}
