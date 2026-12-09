<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        return view('frontend/home', [
            'title'            => 'ShopEase — Belanja Online Praktis & Aman',
            'categories'       => $categoryModel->getCategoriesWithProductCount(),
            'featuredProducts' => $productModel->getFeaturedProducts(8),
            'cartCount'        => $this->getCartCount(),
        ]);
    }
}
