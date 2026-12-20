<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ShopController extends BaseController
{
    public function index()
    {
        $bookModel     = new BookModel();
        $categoryModel = new CategoryModel();

        $featuredBooks = $bookModel->getFeaturedBooks(4);
        $latestBooks   = $bookModel->getCatalogBooks(['sort' => 'newest']);
        $categories    = $categoryModel->getWithBookCounts();

        return view('shop/home', [
            'title'         => 'PustakaKita — Toko Buku Online Pilihan Pembaca',
            'featuredBooks' => $featuredBooks,
            'latestBooks'   => array_slice($latestBooks, 0, 8),
            'categories'    => $categories,
        ]);
    }

    public function catalog()
    {
        $bookModel     = new BookModel();
        $categoryModel = new CategoryModel();

        $filters = [
            'q'        => $this->request->getGet('q') ?? '',
            'category' => $this->request->getGet('category') ?? '',
            'format'   => $this->request->getGet('format') ?? '',
            'sort'     => $this->request->getGet('sort') ?? 'newest',
        ];

        $books      = $bookModel->getCatalogBooks($filters);
        $categories = $categoryModel->getWithBookCounts();

        return view('shop/catalog', [
            'title'      => 'Katalog Buku — PustakaKita',
            'books'      => $books,
            'categories' => $categories,
            'filters'    => $filters,
        ]);
    }

    public function detail(string $slug)
    {
        $bookModel = new BookModel();
        $book      = $bookModel->findBySlug($slug);

        if (! $book) {
            throw PageNotFoundException::forPageNotFound('Buku yang Anda cari tidak ditemukan.');
        }

        $relatedBooks = $bookModel->getRelatedBooks((int) $book['category_id'], (int) $book['id'], 4);

        return view('shop/detail', [
            'title'        => $book['title'] . ' — PustakaKita',
            'book'         => $book,
            'relatedBooks' => $relatedBooks,
        ]);
    }
}
