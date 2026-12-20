<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Storefront & Catalog
$routes->get('/', 'ShopController::index');
$routes->get('catalog', 'ShopController::catalog');
$routes->get('book/(:segment)', 'ShopController::detail/$1');

// Shopping Cart (Session-based)
$routes->get('cart', 'CartController::index');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/update', 'CartController::update');
$routes->post('cart/remove/(:segment)', 'CartController::remove/$1');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');
$routes->post('logout', 'AuthController::logout');

// Authenticated Customer Routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('checkout', 'OrderController::checkout');
    $routes->post('checkout/process', 'OrderController::process');
    $routes->get('my-orders', 'OrderController::myOrders');
});

// Admin Panel Routes
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Categories CRUD
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // Books CRUD
    $routes->get('books', 'Admin\BookController::index');
    $routes->get('books/create', 'Admin\BookController::create');
    $routes->post('books/store', 'Admin\BookController::store');
    $routes->get('books/edit/(:num)', 'Admin\BookController::edit/$1');
    $routes->post('books/update/(:num)', 'Admin\BookController::update/$1');
    $routes->post('books/delete/(:num)', 'Admin\BookController::delete/$1');

    // Orders Management
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->post('orders/status/(:num)', 'Admin\OrderController::updateStatus/$1');
});
