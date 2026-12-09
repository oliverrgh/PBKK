<?php

namespace App\Controllers;

use App\Libraries\DummyCatalog;

class PageController extends BaseController
{
    public function about(): string
    {
        return view('frontend/about', [
            'title' => 'Tentang ShopEase',
            'stats' => DummyCatalog::getSummaryStats(),
        ]);
    }

    public function contact(): string
    {
        return view('frontend/contact', [
            'title' => 'Hubungi Kami — ShopEase',
        ]);
    }
}
