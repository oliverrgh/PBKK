<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

class ReportService
{
    public const REPORT_TYPES = [
        'events'            => 'Daftar Acara',
        'sales'             => 'Penjualan Tiket',
        'payments'          => 'Transaksi Pembayaran',
        'revenue'           => 'Pendapatan per Acara',
        'ticket_categories' => 'Penjualan per Kategori Tiket',
        'attendees'         => 'Daftar Peserta',
        'attendance'        => 'Kehadiran Peserta (Check-in)',
    ];

    /**
     * Dashboard statistics for Admin (organizerId = null) or Event Organizer (organizerId = int).
     */
    public function getDashboardStats(?int $organizerId = null): array
    {
        $db = \Config\Database::connect();

        // Total events
        $evBuilder = $db->table('events')->where('deleted_at IS NULL');
        if ($organizerId !== null) {
            $evBuilder->where('organizer_id', $organizerId);
        }
        $totalEvents     = (int) $evBuilder->countAllResults(false);
        $publishedEvents = (int) $evBuilder->where('status', 'published')->countAllResults();

        // Total users (Admin only)
        $totalUsers = $organizerId === null
            ? (int) $db->table('users')->where('deleted_at IS NULL')->countAllResults()
            : 0;

        // Quota, sold, available from ticket_categories
        $tcBuilder = $db->table('ticket_categories tc')
            ->select('COALESCE(SUM(tc.quota), 0) AS total_quota, COALESCE(SUM(tc.sold_qty), 0) AS total_sold, COALESCE(SUM(tc.reserved_qty), 0) AS total_reserved', false)
            ->join('events e', 'e.id = tc.event_id')
            ->where('tc.deleted_at IS NULL')
            ->where('e.deleted_at IS NULL');
        if ($organizerId !== null) {
            $tcBuilder->where('e.organizer_id', $organizerId);
        }
        $tcStats        = $tcBuilder->get()->getRowArray() ?: [];
        $totalQuota     = (int) ($tcStats['total_quota'] ?? 0);
        $totalSold      = (int) ($tcStats['total_sold'] ?? 0);
        $totalReserved  = (int) ($tcStats['total_reserved'] ?? 0);
        $totalAvailable = max(0, $totalQuota - $totalReserved - $totalSold);

        // Bookings & revenue
        $bkBuilder = $db->table('bookings b')
            ->select('COUNT(*) AS total_bookings,
                      SUM(CASE WHEN b.status = "paid" THEN 1 ELSE 0 END) AS paid_bookings,
                      SUM(CASE WHEN b.status = "pending" THEN 1 ELSE 0 END) AS pending_bookings,
                      COALESCE(SUM(CASE WHEN b.status = "paid" THEN b.total_amount ELSE 0 END), 0) AS total_revenue', false)
            ->join('events e', 'e.id = b.event_id');
        if ($organizerId !== null) {
            $bkBuilder->where('e.organizer_id', $organizerId);
        }
        $bkStats = $bkBuilder->get()->getRowArray() ?: [];

        // Issued e-tickets & check-ins
        $etBuilder = $db->table('e_tickets et')
            ->select('COUNT(*) AS issued_tickets,
                      SUM(CASE WHEN et.status = "used" THEN 1 ELSE 0 END) AS checked_in_count', false)
            ->join('events e', 'e.id = et.event_id')
            ->where('et.status !=', 'cancelled');
        if ($organizerId !== null) {
            $etBuilder->where('e.organizer_id', $organizerId);
        }
        $etStats        = $etBuilder->get()->getRowArray() ?: [];
        $issuedTickets  = (int) ($etStats['issued_tickets'] ?? 0);
        $checkedInCount = (int) ($etStats['checked_in_count'] ?? 0);
        $attendanceRate = $issuedTickets > 0 ? round(($checkedInCount / $issuedTickets) * 100, 1) : 0.0;

        // Revenue chart last 7 days
        $chartLabels  = [];
        $chartRevenue = [];
        $chartOrders  = [];
        for ($i = 6; $i >= 0; $i--) {
            $day           = date('Y-m-d', strtotime("-{$i} days"));
            $chartLabels[] = date('d M', strtotime($day));

            $dayBuilder = $db->table('bookings b')
                ->select('COALESCE(SUM(b.total_amount), 0) AS rev, COUNT(*) AS cnt', false)
                ->join('events e', 'e.id = b.event_id')
                ->where('b.status', 'paid')
                ->where('DATE(b.booking_date)', $day);
            if ($organizerId !== null) {
                $dayBuilder->where('e.organizer_id', $organizerId);
            }
            $dayRow         = $dayBuilder->get()->getRowArray();
            $chartRevenue[] = (float) ($dayRow['rev'] ?? 0);
            $chartOrders[]  = (int) ($dayRow['cnt'] ?? 0);
        }

        // Sales by event category (for doughnut chart)
        $catBuilder = $db->table('event_categories ec')
            ->select('ec.category_name, COALESCE(SUM(tc.sold_qty), 0) AS sold_tickets', false)
            ->join('events e', 'e.category_id = ec.id AND e.deleted_at IS NULL', 'left')
            ->join('ticket_categories tc', 'tc.event_id = e.id AND tc.deleted_at IS NULL', 'left')
            ->where('ec.deleted_at IS NULL')
            ->groupBy('ec.id');
        if ($organizerId !== null) {
            $catBuilder->where('e.organizer_id', $organizerId);
        }
        $categorySales = $catBuilder->get()->getResultArray();

        // Popular events (top 5)
        $popBuilder = $db->table('events e')
            ->select('e.id, e.event_name, e.slug, e.event_date, e.city, ec.category_name')
            ->select('COALESCE(SUM(tc.quota), 0) AS total_quota', false)
            ->select('COALESCE(SUM(tc.sold_qty), 0) AS total_sold', false)
            ->select('COALESCE((SELECT SUM(b.total_amount) FROM bookings b WHERE b.event_id = e.id AND b.status = "paid"), 0) AS revenue', false)
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('ticket_categories tc', 'tc.event_id = e.id AND tc.deleted_at IS NULL', 'left')
            ->where('e.deleted_at IS NULL')
            ->groupBy('e.id')
            ->orderBy('total_sold', 'DESC')
            ->limit(5);
        if ($organizerId !== null) {
            $popBuilder->where('e.organizer_id', $organizerId);
        }
        $popularEvents = $popBuilder->get()->getResultArray();

        // Recent bookings
        $recentBuilder = $db->table('bookings b')
            ->select('b.*, e.event_name')
            ->join('events e', 'e.id = b.event_id')
            ->orderBy('b.booking_date', 'DESC')
            ->limit(6);
        if ($organizerId !== null) {
            $recentBuilder->where('e.organizer_id', $organizerId);
        }
        $recentBookings = $recentBuilder->get()->getResultArray();

        return [
            'total_events'     => $totalEvents,
            'published_events' => $publishedEvents,
            'total_users'      => $totalUsers,
            'total_quota'      => $totalQuota,
            'total_sold'       => $totalSold,
            'total_reserved'   => $totalReserved,
            'total_available'  => $totalAvailable,
            'total_bookings'   => (int) ($bkStats['total_bookings'] ?? 0),
            'paid_bookings'    => (int) ($bkStats['paid_bookings'] ?? 0),
            'pending_bookings' => (int) ($bkStats['pending_bookings'] ?? 0),
            'total_revenue'    => (float) ($bkStats['total_revenue'] ?? 0),
            'issued_tickets'   => $issuedTickets,
            'checked_in_count' => $checkedInCount,
            'attendance_rate'  => $attendanceRate,
            'chart_labels'     => $chartLabels,
            'chart_revenue'    => $chartRevenue,
            'chart_orders'     => $chartOrders,
            'category_sales'   => $categorySales,
            'popular_events'   => $popularEvents,
            'recent_bookings'  => $recentBookings,
        ];
    }

    /**
     * Build structured dataset for all 7 PRD reports (FR-061 .. FR-067).
     *
     * @return array{title: string, columns: list<string>, rows: list<list<mixed>>, summary: array<string, mixed>}
     */
    public function buildReport(string $type, array $filters = [], ?int $organizerId = null): array
    {
        $db        = \Config\Database::connect();
        $startDate = ! empty($filters['start_date']) ? $filters['start_date'] : null;
        $endDate   = ! empty($filters['end_date']) ? $filters['end_date'] : null;
        $eventId   = ! empty($filters['event_id']) ? (int) $filters['event_id'] : null;

        switch ($type) {
            case 'events':
                $b = $db->table('events e')
                    ->select('e.event_name, ec.category_name, u.name AS organizer_name, e.event_date, e.venue, e.city, e.status')
                    ->select('COALESCE(SUM(tc.quota), 0) AS total_quota, COALESCE(SUM(tc.sold_qty), 0) AS total_sold', false)
                    ->join('event_categories ec', 'ec.id = e.category_id')
                    ->join('users u', 'u.id = e.organizer_id')
                    ->join('ticket_categories tc', 'tc.event_id = e.id AND tc.deleted_at IS NULL', 'left')
                    ->where('e.deleted_at IS NULL')
                    ->groupBy('e.id')
                    ->orderBy('e.event_date', 'ASC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($startDate) {
                    $b->where('e.event_date >=', $startDate);
                }
                if ($endDate) {
                    $b->where('e.event_date <=', $endDate);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data = $b->get()->getResultArray();
                $rows = [];
                foreach ($data as $r) {
                    $rows[] = [
                        $r['event_name'],
                        $r['category_name'],
                        $r['organizer_name'],
                        $r['event_date'],
                        $r['venue'] . ', ' . $r['city'],
                        (int) $r['total_quota'],
                        (int) $r['total_sold'],
                        status_label_id($r['status']),
                    ];
                }

                return [
                    'title'   => 'Laporan Daftar Acara',
                    'columns' => ['Nama Acara', 'Kategori', 'Organizer', 'Tanggal', 'Lokasi', 'Total Kuota', 'Terjual', 'Status'],
                    'rows'    => $rows,
                    'summary' => ['Total Acara' => count($rows)],
                ];

            case 'payments':
                $b = $db->table('payments p')
                    ->select('p.payment_reference, b.booking_code, e.event_name, b.customer_name, p.payment_method, p.payment_channel, p.amount, p.payment_status, p.paid_at, p.created_at')
                    ->join('bookings b', 'b.id = p.booking_id')
                    ->join('events e', 'e.id = b.event_id')
                    ->orderBy('p.created_at', 'DESC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($startDate) {
                    $b->where('DATE(p.created_at) >=', $startDate);
                }
                if ($endDate) {
                    $b->where('DATE(p.created_at) <=', $endDate);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data      = $b->get()->getResultArray();
                $rows      = [];
                $totalPaid = 0.0;
                foreach ($data as $r) {
                    if ($r['payment_status'] === 'paid') {
                        $totalPaid += (float) $r['amount'];
                    }
                    $rows[] = [
                        $r['payment_reference'],
                        $r['booking_code'],
                        $r['event_name'],
                        $r['customer_name'],
                        payment_method_label($r['payment_method']) . ($r['payment_channel'] ? ' (' . $r['payment_channel'] . ')' : ''),
                        format_rupiah($r['amount']),
                        status_label_id($r['payment_status']),
                        $r['paid_at'] ? format_datetime_id($r['paid_at']) : '-',
                    ];
                }

                return [
                    'title'   => 'Laporan Transaksi Pembayaran',
                    'columns' => ['Ref. Pembayaran', 'Kode Booking', 'Acara', 'Pemesan', 'Metode', 'Nominal', 'Status', 'Waktu Bayar'],
                    'rows'    => $rows,
                    'summary' => ['Total Transaksi' => count($rows), 'Total Lunas' => format_rupiah($totalPaid)],
                ];

            case 'revenue':
                $b = $db->table('events e')
                    ->select('e.event_name, ec.category_name, e.event_date')
                    ->select('COUNT(DISTINCT CASE WHEN b.status = "paid" THEN b.id END) AS paid_orders', false)
                    ->select('COALESCE(SUM(CASE WHEN b.status = "paid" THEN b.subtotal ELSE 0 END), 0) AS ticket_revenue', false)
                    ->select('COALESCE(SUM(CASE WHEN b.status = "paid" THEN b.admin_fee ELSE 0 END), 0) AS admin_revenue', false)
                    ->select('COALESCE(SUM(CASE WHEN b.status = "paid" THEN b.total_amount ELSE 0 END), 0) AS gross_revenue', false)
                    ->join('event_categories ec', 'ec.id = e.category_id')
                    ->join('bookings b', 'b.event_id = e.id', 'left')
                    ->where('e.deleted_at IS NULL')
                    ->groupBy('e.id')
                    ->orderBy('gross_revenue', 'DESC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($startDate) {
                    $b->where('DATE(b.booking_date) >=', $startDate);
                }
                if ($endDate) {
                    $b->where('DATE(b.booking_date) <=', $endDate);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data  = $b->get()->getResultArray();
                $rows  = [];
                $grand = 0.0;
                foreach ($data as $r) {
                    $grand += (float) $r['gross_revenue'];
                    $rows[] = [
                        $r['event_name'],
                        $r['category_name'],
                        $r['event_date'],
                        (int) $r['paid_orders'],
                        format_rupiah($r['ticket_revenue']),
                        format_rupiah($r['admin_revenue']),
                        format_rupiah($r['gross_revenue']),
                    ];
                }

                return [
                    'title'   => 'Laporan Pendapatan per Acara',
                    'columns' => ['Nama Acara', 'Kategori', 'Tanggal Acara', 'Transaksi Lunas', 'Pendapatan Tiket', 'Biaya Admin', 'Total Pendapatan'],
                    'rows'    => $rows,
                    'summary' => ['Grand Total Pendapatan' => format_rupiah($grand)],
                ];

            case 'ticket_categories':
                $b = $db->table('ticket_categories tc')
                    ->select('e.event_name, tc.ticket_name, tc.price, tc.quota, tc.reserved_qty, tc.sold_qty, tc.status')
                    ->join('events e', 'e.id = tc.event_id')
                    ->where('tc.deleted_at IS NULL')
                    ->where('e.deleted_at IS NULL')
                    ->orderBy('e.event_date', 'ASC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data = $b->get()->getResultArray();
                $rows = [];
                foreach ($data as $r) {
                    $avail  = max(0, (int) $r['quota'] - (int) $r['reserved_qty'] - (int) $r['sold_qty']);
                    $rows[] = [
                        $r['event_name'],
                        $r['ticket_name'],
                        format_rupiah($r['price']),
                        (int) $r['quota'],
                        (int) $r['reserved_qty'],
                        (int) $r['sold_qty'],
                        $avail,
                        format_rupiah((float) $r['price'] * (int) $r['sold_qty']),
                    ];
                }

                return [
                    'title'   => 'Laporan Penjualan per Kategori Tiket',
                    'columns' => ['Nama Acara', 'Kategori Tiket', 'Harga', 'Kuota', 'Direservasi', 'Terjual', 'Tersisa', 'Estimasi Nilai Terjual'],
                    'rows'    => $rows,
                    'summary' => ['Total Kategori Tiket' => count($rows)],
                ];

            case 'attendees':
                $b = $db->table('e_tickets et')
                    ->select('et.ticket_code, b.booking_code, et.attendee_name, et.attendee_email, e.event_name, bi.ticket_name_snapshot, et.status, et.issued_at')
                    ->join('bookings b', 'b.id = et.booking_id')
                    ->join('booking_items bi', 'bi.id = et.booking_item_id')
                    ->join('events e', 'e.id = et.event_id')
                    ->orderBy('et.issued_at', 'DESC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($startDate) {
                    $b->where('DATE(et.issued_at) >=', $startDate);
                }
                if ($endDate) {
                    $b->where('DATE(et.issued_at) <=', $endDate);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data = $b->get()->getResultArray();
                $rows = [];
                foreach ($data as $r) {
                    $rows[] = [
                        $r['ticket_code'],
                        $r['booking_code'],
                        $r['attendee_name'],
                        $r['attendee_email'],
                        $r['event_name'],
                        $r['ticket_name_snapshot'],
                        status_label_id($r['status']),
                        format_datetime_id($r['issued_at']),
                    ];
                }

                return [
                    'title'   => 'Laporan Daftar Peserta (E-Ticket)',
                    'columns' => ['Kode Tiket', 'Kode Booking', 'Nama Peserta', 'Email Peserta', 'Acara', 'Kategori Tiket', 'Status', 'Diterbitkan'],
                    'rows'    => $rows,
                    'summary' => ['Total Peserta' => count($rows)],
                ];

            case 'attendance':
                $b = $db->table('check_ins ci')
                    ->select('ci.checkin_time, et.ticket_code, et.attendee_name, e.event_name, bi.ticket_name_snapshot, u.name AS officer_name, ci.status, ci.notes')
                    ->join('e_tickets et', 'et.id = ci.e_ticket_id', 'left')
                    ->join('booking_items bi', 'bi.id = et.booking_item_id', 'left')
                    ->join('events e', 'e.id = ci.event_id')
                    ->join('users u', 'u.id = ci.officer_id')
                    ->orderBy('ci.checkin_time', 'DESC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($startDate) {
                    $b->where('DATE(ci.checkin_time) >=', $startDate);
                }
                if ($endDate) {
                    $b->where('DATE(ci.checkin_time) <=', $endDate);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data         = $b->get()->getResultArray();
                $rows         = [];
                $successCount = 0;
                foreach ($data as $r) {
                    if ($r['status'] === 'success') {
                        $successCount++;
                    }
                    $rows[] = [
                        format_datetime_id($r['checkin_time']),
                        $r['ticket_code'] ?: '-',
                        $r['attendee_name'] ?: '-',
                        $r['event_name'],
                        $r['ticket_name_snapshot'] ?: '-',
                        $r['officer_name'],
                        status_label_id($r['status']),
                        $r['notes'] ?: '-',
                    ];
                }

                return [
                    'title'   => 'Laporan Kehadiran Peserta (Check-in)',
                    'columns' => ['Waktu Scan', 'Kode Tiket', 'Peserta', 'Acara', 'Kategori Tiket', 'Petugas', 'Status', 'Catatan'],
                    'rows'    => $rows,
                    'summary' => ['Total Scan' => count($rows), 'Check-in Valid' => $successCount],
                ];

            case 'sales':
            default:
                $b = $db->table('bookings b')
                    ->select('b.booking_code, b.booking_date, e.event_name, b.customer_name, b.customer_email, b.subtotal, b.admin_fee, b.total_amount, b.status')
                    ->select('(SELECT COALESCE(SUM(bi.quantity), 0) FROM booking_items bi WHERE bi.booking_id = b.id) AS total_qty', false)
                    ->join('events e', 'e.id = b.event_id')
                    ->orderBy('b.booking_date', 'DESC');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                if ($startDate) {
                    $b->where('DATE(b.booking_date) >=', $startDate);
                }
                if ($endDate) {
                    $b->where('DATE(b.booking_date) <=', $endDate);
                }
                if ($eventId) {
                    $b->where('e.id', $eventId);
                }
                $data    = $b->get()->getResultArray();
                $rows    = [];
                $paidSum = 0.0;
                $qtySum  = 0;
                foreach ($data as $r) {
                    if ($r['status'] === 'paid') {
                        $paidSum += (float) $r['total_amount'];
                        $qtySum  += (int) $r['total_qty'];
                    }
                    $rows[] = [
                        $r['booking_code'],
                        format_datetime_id($r['booking_date']),
                        $r['event_name'],
                        $r['customer_name'],
                        (int) $r['total_qty'],
                        format_rupiah($r['subtotal']),
                        format_rupiah($r['admin_fee']),
                        format_rupiah($r['total_amount']),
                        status_label_id($r['status']),
                    ];
                }

                return [
                    'title'   => 'Laporan Penjualan Tiket',
                    'columns' => ['Kode Booking', 'Tanggal', 'Acara', 'Pemesan', 'Jml Tiket', 'Subtotal', 'Biaya Admin', 'Total', 'Status'],
                    'rows'    => $rows,
                    'summary' => ['Total Transaksi' => count($rows), 'Tiket Terjual (Lunas)' => $qtySum, 'Total Pendapatan' => format_rupiah($paidSum)],
                ];
        }
    }

    public function exportPdf(string $type, array $filters = [], ?int $organizerId = null): string
    {
        $report = $this->buildReport($type, $filters, $organizerId);
        $html   = view('pdf/report', [
            'report'      => $report,
            'filters'     => $filters,
            'generatedAt' => date('d M Y, H:i') . ' WIB',
        ]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }

    public function exportExcel(string $type, array $filters = [], ?int $organizerId = null): string
    {
        $report  = $this->buildReport($type, $filters, $organizerId);
        $tmpFile = WRITEPATH . 'cache/report-' . $type . '-' . uniqid('', true) . '.xlsx';

        $writer = new Writer();
        $writer->openToFile($tmpFile);

        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(14)
            ->setFontColor('123B72');

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor('FFFFFF')
            ->setBackgroundColor('123B72');

        $writer->addRow(Row::fromValues(['TIKETIN — ' . $report['title']], $titleStyle));
        $writer->addRow(Row::fromValues(['Diekspor pada: ' . date('d M Y H:i') . ' WIB']));
        $writer->addRow(Row::fromValues([]));
        $writer->addRow(Row::fromValues($report['columns'], $headerStyle));

        foreach ($report['rows'] as $row) {
            $writer->addRow(Row::fromValues($row));
        }

        if (! empty($report['summary'])) {
            $writer->addRow(Row::fromValues([]));
            foreach ($report['summary'] as $label => $val) {
                $writer->addRow(Row::fromValues([$label, (string) $val]));
            }
        }

        $writer->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary;
    }

    public function renderETicketPdf(array $ticket, string $qrDataUri): string
    {
        $html = view('pdf/eticket', [
            'ticket'    => $ticket,
            'qrDataUri' => $qrDataUri,
        ]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
