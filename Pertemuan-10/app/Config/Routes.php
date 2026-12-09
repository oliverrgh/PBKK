<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Storefront Routes
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');

// Authentication Routes (Guest only for login/register)
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Payment proof secure stream (authorized inside controller: owner / admin / operator)
$routes->get('orders/(:num)/payment-proof', 'OrderController::viewPaymentProof/$1', ['filter' => 'auth']);

// Customer Protected Routes (BR-001, FR-004)
$routes->group('', ['filter' => ['auth', 'role:customer']], static function (RouteCollection $routes) {
    // Cart
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    // Checkout & Addresses
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/address', 'CheckoutController::storeAddress');
    $routes->post('checkout/process', 'CheckoutController::process');

    // Customer Order History & Detail
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::uploadPayment/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::confirmReceived/$1');
});

// Admin & Operator Order Management Routes (FR-004, FR-016)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:admin,operator']], static function (RouteCollection $routes) {
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/status', 'OrderController::updateStatus/$1');
    $routes->post('orders/(:num)/shipment', 'OrderController::updateShipment/$1');
});

// Strictly Admin-Only Routes (BR-007, FR-004, FR-005, FR-006, FR-015, FR-018, FR-019)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:admin']], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');

    // Payment Verification (Admin ONLY per BR-007)
    $routes->post('orders/(:num)/verify-payment', 'OrderController::verifyPayment/$1');

    // Categories CRUD
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Products CRUD
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
    $routes->post('products/toggle/(:num)', 'ProductController::toggleStatus/$1');

    // Customers
    $routes->get('customers', 'CustomerController::index');
    $routes->post('customers/toggle/(:num)', 'CustomerController::toggleActive/$1');

    // Reports
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export', 'ReportController::exportCsv');
});
