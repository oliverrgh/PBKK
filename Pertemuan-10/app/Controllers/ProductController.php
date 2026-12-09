<?php

namespace App\Controllers;

use App\Libraries\DummyCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $search       = trim((string) $this->request->getGet('q'));
        $categorySlug = trim((string) $this->request->getGet('category'));
        $sort         = trim((string) $this->request->getGet('sort')) ?: 'newest';
        $page         = max(1, (int) ($this->request->getGet('page') ?? 1));

        $allowedSorts = ['newest', 'price_asc', 'price_desc', 'name_asc'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        $result = DummyCatalog::filterProducts($search ?: null, $categorySlug ?: null, $sort, $page, 9);

        return view('frontend/catalog', [
            'title'           => 'Katalog Produk — ShopEase',
            'products'        => $result['items'],
            'pagination'      => $result,
            'categories'      => DummyCatalog::getCategoriesWithProductCount(),
            'search'          => $search,
            'currentCategory' => $categorySlug,
            'currentSort'     => $sort,
        ]);
    }

    public function show(string $slug): string
    {
        $product = DummyCatalog::findActiveBySlug($slug);

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sedang tidak aktif.');
        }

        return view('frontend/product_detail', [
            'title'           => $product['name'] . ' — ShopEase',
            'product'         => $product,
            'relatedProducts' => DummyCatalog::getRelatedProducts((int) $product['category_id'], (int) $product['id'], 4),
        ]);
    }
}
