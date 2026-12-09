<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();
        $orderModel    = new OrderModel();
        $db            = db_connect();

        $totalProducts     = $productModel->countAllResults();
        $activeProducts    = $productModel->where('status', 'active')->countAllResults();
        $lowStockProducts  = $productModel->where('status', 'active')->where('stock <=', 5)->orderBy('stock', 'ASC')->findAll(5);
        $totalCategories   = $categoryModel->countAllResults();
        $totalCustomers    = $userModel->where('role', 'customer')->countAllResults();
        $totalOrders       = $orderModel->countAllResults();

        $waitingVerification = $db->table('payments')
            ->where('payment_status', 'submitted')
            ->countAllResults();

        $revenueRow = $db->table('orders')
            ->selectSum('orders.total', 'total_revenue')
            ->join('payments', 'payments.order_id = orders.id')
            ->where('payments.payment_status', 'verified')
            ->where('orders.order_status !=', 'cancelled')
            ->get()
            ->getRowArray();

        $statusBreakdown = $db->table('orders')
            ->select('order_status, COUNT(*) AS total_count')
            ->groupBy('order_status')
            ->get()
            ->getResultArray();

        $recentOrders = $orderModel
            ->buildAdminListQuery()
            ->findAll(6);

        return view('admin/dashboard', [
            'title'               => 'Dashboard Admin — ShopEase',
            'totalProducts'       => $totalProducts,
            'activeProducts'      => $activeProducts,
            'lowStockProducts'    => $lowStockProducts,
            'totalCategories'     => $totalCategories,
            'totalCustomers'      => $totalCustomers,
            'totalOrders'         => $totalOrders,
            'waitingVerification' => $waitingVerification,
            'totalRevenue'        => (float) ($revenueRow['total_revenue'] ?? 0),
            'statusBreakdown'     => $statusBreakdown,
            'recentOrders'        => $recentOrders,
        ]);
    }
}
