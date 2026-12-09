<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);
        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}

if (! function_exists('product_image_url')) {
    function product_image_url(?string $image): string
    {
        if (! empty($image) && is_file(FCPATH . 'uploads/products/' . $image)) {
            return base_url('uploads/products/' . rawurlencode($image));
        }
        return base_url('assets/img/placeholder-product.svg');
    }
}

if (! function_exists('order_status_label')) {
    function order_status_label(string $status): string
    {
        return match ($status) {
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi',
            'processing'           => 'Diproses',
            'shipped'              => 'Dikirim',
            'completed'            => 'Selesai',
            'cancelled'            => 'Dibatalkan',
            default                => ucfirst(str_replace('_', ' ', $status)),
        };
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): string
    {
        $class = match ($status) {
            'pending_payment'      => 'bg-warning text-dark',
            'waiting_verification' => 'bg-info text-dark',
            'processing'           => 'bg-primary',
            'shipped'              => 'bg-indigo text-white',
            'completed'            => 'bg-success',
            'cancelled'            => 'bg-danger',
            default                => 'bg-secondary',
        };
        return '<span class="badge rounded-pill ' . $class . '">' . esc(order_status_label($status)) . '</span>';
    }
}

if (! function_exists('payment_status_label')) {
    function payment_status_label(string $status): string
    {
        return match ($status) {
            'unpaid'    => 'Belum Dibayar',
            'submitted' => 'Menunggu Verifikasi',
            'verified'  => 'Terverifikasi',
            'rejected'  => 'Ditolak',
            default     => ucfirst($status),
        };
    }
}

if (! function_exists('payment_status_badge')) {
    function payment_status_badge(string $status): string
    {
        $class = match ($status) {
            'unpaid'    => 'bg-secondary',
            'submitted' => 'bg-info text-dark',
            'verified'  => 'bg-success',
            'rejected'  => 'bg-danger',
            default     => 'bg-secondary',
        };
        return '<span class="badge rounded-pill ' . $class . '">' . esc(payment_status_label($status)) . '</span>';
    }
}

if (! function_exists('shipment_status_label')) {
    function shipment_status_label(string $status): string
    {
        return match ($status) {
            'pending'   => 'Menunggu',
            'packed'    => 'Dikemas',
            'shipped'   => 'Dalam Pengiriman',
            'delivered' => 'Terkirim',
            default     => ucfirst($status),
        };
    }
}

if (! function_exists('shipment_status_badge')) {
    function shipment_status_badge(string $status): string
    {
        $class = match ($status) {
            'pending'   => 'bg-secondary',
            'packed'    => 'bg-primary',
            'shipped'   => 'bg-info text-dark',
            'delivered' => 'bg-success',
            default     => 'bg-secondary',
        };
        return '<span class="badge rounded-pill ' . $class . '">' . esc(shipment_status_label($status)) . '</span>';
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return (bool) session()->get('is_logged_in');
    }
}

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        if (! is_logged_in()) {
            return null;
        }
        return [
            'id'    => session()->get('user_id'),
            'name'  => session()->get('user_name'),
            'email' => session()->get('user_email'),
            'role'  => session()->get('user_role'),
        ];
    }
}

if (! function_exists('has_role')) {
    function has_role(string ...$roles): bool
    {
        $role = session()->get('user_role');
        return $role !== null && in_array($role, $roles, true);
    }
}

if (! function_exists('make_slug')) {
    function make_slug(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        return trim($slug, '-') ?: 'item-' . time();
    }
}
