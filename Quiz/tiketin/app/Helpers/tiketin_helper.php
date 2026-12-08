<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        $val = (float) ($amount ?? 0);

        return 'Rp ' . number_format($val, 0, ',', '.');
    }
}

if (! function_exists('format_date_id')) {
    function format_date_id(?string $date, bool $withDay = false): string
    {
        if (empty($date)) {
            return '-';
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return $date;
        }

        $days = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];

        $months = [
            1  => 'Jan', 2  => 'Feb', 3  => 'Mar', 4  => 'Apr',
            5  => 'Mei', 6  => 'Jun', 7  => 'Jul', 8  => 'Agu',
            9  => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $d = (int) date('j', $timestamp);
        $m = $months[(int) date('n', $timestamp)] ?? '';
        $y = date('Y', $timestamp);

        if ($withDay) {
            $dayName = $days[date('l', $timestamp)] ?? '';

            return "{$dayName}, {$d} {$m} {$y}";
        }

        return "{$d} {$m} {$y}";
    }
}

if (! function_exists('format_datetime_id')) {
    function format_datetime_id(?string $datetime): string
    {
        if (empty($datetime)) {
            return '-';
        }

        $timestamp = strtotime($datetime);
        if ($timestamp === false) {
            return $datetime;
        }

        return format_date_id($datetime) . ', ' . date('H:i', $timestamp) . ' WIB';
    }
}

if (! function_exists('format_time_wib')) {
    function format_time_wib(?string $time): string
    {
        if (empty($time)) {
            return '-';
        }

        return substr($time, 0, 5) . ' WIB';
    }
}

if (! function_exists('status_badge_class')) {
    function status_badge_class(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'paid', 'published', 'active', 'valid', 'success' => 'badge-soft-success',
            'pending', 'draft'                                => 'badge-soft-warning',
            'used', 'refunded'                                => 'badge-soft-info',
            'expired', 'cancelled', 'failed', 'inactive', 'archived', 'rejected_used', 'rejected_invalid', 'rejected_unpaid', 'rejected_wrong_event' => 'badge-soft-danger',
            default => 'badge-soft-secondary',
        };
    }
}

if (! function_exists('category_theme_key')) {
    function category_theme_key(?string $slugOrName): string
    {
        $val = strtolower(trim((string) $slugOrName));

        if (str_contains($val, 'seminar') || str_contains($val, 'workshop')) {
            return 'seminar';
        }
        if (str_contains($val, 'konser') || str_contains($val, 'pertunjukan')) {
            return 'konser';
        }
        if (str_contains($val, 'pendidikan') || str_contains($val, 'edukasi')) {
            return 'pendidikan';
        }
        if (str_contains($val, 'festival') || str_contains($val, 'pameran')) {
            return 'festival';
        }
        if (str_contains($val, 'komunitas')) {
            return 'komunitas';
        }

        return 'default';
    }
}

if (! function_exists('category_badge_class')) {
    function category_badge_class(?string $slugOrName): string
    {
        return match (category_theme_key($slugOrName)) {
            'seminar'    => 'badge-cat-seminar',
            'konser'     => 'badge-cat-konser',
            'pendidikan' => 'badge-cat-pendidikan',
            'festival'   => 'badge-cat-festival',
            'komunitas'  => 'badge-cat-komunitas',
            default      => 'badge-soft-primary',
        };
    }
}

if (! function_exists('category_chart_color')) {
    function category_chart_color(?string $slugOrName): string
    {
        return match (category_theme_key($slugOrName)) {
            'seminar'    => '#7C3AED',
            'konser'     => '#E11D48',
            'pendidikan' => '#0D9488',
            'festival'   => '#D97706',
            'komunitas'  => '#059669',
            default      => '#25388C',
        };
    }
}

if (! function_exists('category_lucide_icon')) {
    function category_lucide_icon(?string $iconOrSlug): string
    {
        $val = strtolower(trim((string) $iconOrSlug));

        return match (true) {
            str_contains($val, 'easel'), str_contains($val, 'seminar'), str_contains($val, 'workshop')       => 'presentation',
            str_contains($val, 'music'), str_contains($val, 'konser'), str_contains($val, 'pertunjukan')     => 'music',
            str_contains($val, 'mortarboard'), str_contains($val, 'pendidikan')                              => 'graduation-cap',
            str_contains($val, 'stars'), str_contains($val, 'festival'), str_contains($val, 'pameran')       => 'sparkles',
            str_contains($val, 'people'), str_contains($val, 'komunitas')                                    => 'users',
            default                                                                                           => 'calendar-days',
        };
    }
}

if (! function_exists('quota_badge_class')) {
    function quota_badge_class(int $available, int $lowThreshold = 15): string
    {
        if ($available <= 0) {
            return 'badge-soft-danger';
        }
        if ($available <= $lowThreshold) {
            return 'badge-soft-warning';
        }

        return 'badge-soft-success';
    }
}

if (! function_exists('quota_badge_label')) {
    function quota_badge_label(int $available): string
    {
        if ($available <= 0) {
            return 'Habis';
        }

        return 'Sisa ' . number_format($available, 0, ',', '.') . ' tiket';
    }
}

if (! function_exists('ticket_stamp_meta')) {
    function ticket_stamp_meta(?string $status): array
    {
        return match (strtolower((string) $status)) {
            'valid' => ['label' => 'ACTIVE', 'class' => 'tk-stamp-active'],
            'used'  => ['label' => 'USED', 'class' => 'tk-stamp-used'],
            default => ['label' => 'VOID', 'class' => 'tk-stamp-invalid'],
        };
    }
}

if (! function_exists('status_label_id')) {
    function status_label_id(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'pending'              => 'Menunggu Bayar',
            'paid'                 => 'Lunas',
            'expired'              => 'Kedaluwarsa',
            'cancelled'            => 'Dibatalkan',
            'failed'               => 'Gagal',
            'refunded'             => 'Refund',
            'valid'                => 'Valid',
            'used'                 => 'Sudah Digunakan',
            'published'            => 'Dipublikasikan',
            'draft'                => 'Draft',
            'archived'             => 'Diarsipkan',
            'active'               => 'Aktif',
            'inactive'             => 'Nonaktif',
            'success'              => 'Berhasil Check-in',
            'rejected_used'        => 'Ditolak (Sudah Dipakai)',
            'rejected_invalid'     => 'Ditolak (Tidak Valid)',
            'rejected_unpaid'      => 'Ditolak (Belum Lunas)',
            'rejected_wrong_event' => 'Ditolak (Salah Acara)',
            default                => ucfirst((string) $status),
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        return match (strtolower((string) $method)) {
            'virtual_account' => 'Virtual Account',
            'qris'            => 'QRIS Instan',
            'e_wallet'        => 'E-Wallet',
            'bank_transfer'   => 'Transfer Bank',
            'manual_transfer' => 'Konfirmasi Manual',
            default           => ucwords(str_replace('_', ' ', (string) $method)),
        };
    }
}

if (! function_exists('poster_url')) {
    function poster_url(?string $poster): string
    {
        if (empty($poster)) {
            return base_url('uploads/posters/default-poster.svg');
        }
        if (str_starts_with($poster, 'http://') || str_starts_with($poster, 'https://')) {
            return $poster;
        }

        return base_url('uploads/posters/' . ltrim($poster, '/'));
    }
}

if (! function_exists('role_dashboard_url')) {
    function role_dashboard_url(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'admin'     => site_url('admin/dashboard'),
            'organizer' => site_url('organizer/dashboard'),
            'officer'   => site_url('officer/dashboard'),
            default     => site_url('customer/dashboard'),
        };
    }
}

if (! function_exists('slugify_text')) {
    function slugify_text(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';

        return trim($slug, '-') ?: 'item-' . time();
    }
}
