<?php

namespace App\Controllers;

use App\Libraries\DummyCatalog;

class HomeController extends BaseController
{
    public function index(): string
    {
        return view('frontend/home', [
            'title'            => 'ShopEase — Belanja Online Praktis & Aman',
            'categories'       => DummyCatalog::getCategoriesWithProductCount(),
            'featuredProducts' => DummyCatalog::getFeaturedProducts(8),
        ]);
    }
}
