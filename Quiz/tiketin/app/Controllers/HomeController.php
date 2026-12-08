<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Services\BookingService;

class HomeController extends BaseController
{
    public function index(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $categoryModel = new EventCategoryModel();
        $eventModel    = new EventModel();

        $categories     = $categoryModel->getWithEventCount();
        $featuredEvents = $eventModel->getPublishedEvents(['featured' => true, 'limit' => 4, 'sort' => 'popular']);
        $popularEvents  = $eventModel->getPublishedEvents(['sort' => 'popular', 'limit' => 6]);
        $latestEvents   = $eventModel->getPublishedEvents(['sort' => 'newest', 'limit' => 6]);
        $cities         = $eventModel->getDistinctCities();

        $db = \Config\Database::connect();
        $stats = [
            'events'     => (int) $db->table('events')->where('status', 'published')->where('deleted_at IS NULL')->countAllResults(),
            'categories' => count($categories),
            'tickets'    => (int) ($db->table('ticket_categories')->selectSum('sold_qty')->where('deleted_at IS NULL')->get()->getRowArray()['sold_qty'] ?? 0),
        ];

        return view('public/home', [
            'title'          => 'TIKETIN — Platform Pemesanan Tiket Acara Online',
            'activeMenu'     => 'home',
            'categories'     => $categories,
            'featuredEvents' => $featuredEvents,
            'popularEvents'  => $popularEvents,
            'latestEvents'   => $latestEvents,
            'cities'         => $cities,
            'stats'          => $stats,
        ]);
    }
}
