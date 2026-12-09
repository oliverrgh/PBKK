<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ReportController extends BaseController
{
    public function index(): string
    {
        $startDate     = trim((string) $this->request->getGet('start_date')) ?: date('Y-m-01');
        $endDate       = trim((string) $this->request->getGet('end_date')) ?: date('Y-m-d');
        $orderStatus   = trim((string) $this->request->getGet('order_status'));
        $paymentStatus = trim((string) $this->request->getGet('payment_status'));

        $orders = $this->queryReportRows($startDate, $endDate, $orderStatus, $paymentStatus);

        $totalOrders    = count($orders);
        $totalRevenue   = 0.0;
        $verifiedCount  = 0;
        $cancelledCount = 0;

        foreach ($orders as $row) {
            if ($row['order_status'] === 'cancelled') {
                $cancelledCount++;
            }
            if (($row['payment_status'] ?? '') === 'verified' && $row['order_status'] !== 'cancelled') {
                $totalRevenue += (float) $row['total'];
                $verifiedCount++;
            }
        }

        $avgOrderValue = $verifiedCount > 0 ? ($totalRevenue / $verifiedCount) : 0.0;

        return view('admin/reports/index', [
            'title'          => 'Laporan Penjualan — ShopEase Admin',
            'orders'         => $orders,
            'startDate'      => $startDate,
            'endDate'        => $endDate,
            'orderStatus'    => $orderStatus,
            'paymentStatus'  => $paymentStatus,
            'totalOrders'    => $totalOrders,
            'verifiedCount'  => $verifiedCount,
            'cancelledCount' => $cancelledCount,
            'totalRevenue'   => $totalRevenue,
            'avgOrderValue'  => $avgOrderValue,
        ]);
    }

    public function exportCsv(): ResponseInterface
    {
        $startDate     = trim((string) $this->request->getGet('start_date')) ?: date('Y-m-01');
        $endDate       = trim((string) $this->request->getGet('end_date')) ?: date('Y-m-d');
        $orderStatus   = trim((string) $this->request->getGet('order_status'));
        $paymentStatus = trim((string) $this->request->getGet('payment_status'));

        $orders = $this->queryReportRows($startDate, $endDate, $orderStatus, $paymentStatus);

        $fh = fopen('php://temp', 'w+');
        fputcsv($fh, ['Nomor Pesanan', 'Tanggal', 'Customer', 'Subtotal', 'Ongkir', 'Total', 'Status Pesanan', 'Status Pembayaran']);
        foreach ($orders as $row) {
            fputcsv($fh, [
                $row['order_number'],
                $row['order_date'],
                $row['customer_name'],
                $row['subtotal'],
                $row['shipping_cost'],
                $row['total'],
                $row['order_status'],
                $row['payment_status'] ?? 'unpaid',
            ]);
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-penjualan-' . $startDate . '-sd-' . $endDate . '.csv"')
            ->setBody((string) $csv);
    }

    private function queryReportRows(string $startDate, string $endDate, string $orderStatus, string $paymentStatus): array
    {
        $builder = db_connect()->table('orders')
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email, payments.payment_status')
            ->join('users', 'users.id = orders.user_id')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->where('orders.order_date >=', $startDate . ' 00:00:00')
            ->where('orders.order_date <=', $endDate . ' 23:59:59')
            ->orderBy('orders.order_date', 'DESC');

        if ($orderStatus !== '') {
            $builder->where('orders.order_status', $orderStatus);
        }
        if ($paymentStatus !== '') {
            $builder->where('payments.payment_status', $paymentStatus);
        }

        return $builder->get()->getResultArray();
    }
}
