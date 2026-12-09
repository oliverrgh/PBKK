<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Libraries\DummyCatalog;

class DashboardController extends BaseController
{
    public function index(): string
    {
        return view('operator/dashboard', [
            'title'        => 'Dashboard Operator — ShopEase',
            'catalogStats' => DummyCatalog::getSummaryStats(),
            'products'     => DummyCatalog::getActiveProducts(),
        ]);
    }
}
