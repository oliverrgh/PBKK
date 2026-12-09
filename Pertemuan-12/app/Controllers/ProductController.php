<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $search       = trim((string) $this->request->getGet('q'));
        $categorySlug = trim((string) $this->request->getGet('category'));
        $sort         = trim((string) $this->request->getGet('sort')) ?: 'newest';

        $allowedSorts = ['newest', 'price_asc', 'price_desc', 'name_asc'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        $products = $productModel
            ->buildCatalogQuery($search ?: null, $categorySlug ?: null, $sort)
            ->paginate(9, 'catalog');

        return view('frontend/catalog', [
            'title'           => 'Katalog Produk — ShopEase',
            'products'        => $products,
            'pager'           => $productModel->pager,
            'categories'      => $categoryModel->getCategoriesWithProductCount(),
            'search'          => $search,
            'currentCategory' => $categorySlug,
            'currentSort'     => $sort,
            'cartCount'       => $this->getCartCount(),
        ]);
    }

    public function show(string $slug): string
    {
        $productModel = new ProductModel();
        $product      = $productModel->findActiveBySlug($slug);

        // BR-002: Inactive products must not be accessible in customer storefront
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sedang tidak aktif.');
        }

        $relatedProducts = $productModel
            ->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->where('products.status', 'active')
            ->where('categories.is_active', 1)
            ->orderBy('products.created_at', 'DESC')
            ->findAll(4);

        return view('frontend/product_detail', [
            'title'           => $product['name'] . ' — ShopEase',
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
            'cartCount'       => $this->getCartCount(),
        ]);
    }
}
