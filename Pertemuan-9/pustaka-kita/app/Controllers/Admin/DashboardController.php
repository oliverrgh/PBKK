<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\CategoryModel;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookModel     = new BookModel();
        $categoryModel = new CategoryModel();
        $orderModel    = new OrderModel();

        $revenueStats   = $orderModel->getRevenueStats();
        $totalBooks     = $bookModel->countAllResults();
        $totalCategory  = $categoryModel->countAllResults();
        $lowStockBooks  = $bookModel->getLowStockBooks(5);
        $recentOrders   = $orderModel->getRecentOrders(6);

        return view('admin/dashboard', [
            'title'         => 'Dashboard Admin — PustakaKita',
            'totalRevenue'  => $revenueStats['total_revenue'],
            'totalOrders'   => $revenueStats['total_orders'],
            'pendingOrders' => $revenueStats['pending_orders'],
            'totalBooks'    => $totalBooks,
            'totalCategory' => $totalCategory,
            'lowStockBooks' => $lowStockBooks,
            'recentOrders'  => $recentOrders,
        ]);
    }
}
