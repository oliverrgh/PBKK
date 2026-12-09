<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Storefront Routes (still powered by DummyCatalog from Pertemuan 10)
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');

// Authentication Routes (Guest only for login/register)
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Customer Protected Area (RBAC: customer)
$routes->get('profile', 'AccountController::index', ['filter' => 'auth:customer']);

// Administrator Protected Area (RBAC: admin)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
});

// Operator Protected Area (RBAC: operator)
$routes->group('operator', ['namespace' => 'App\Controllers\Operator', 'filter' => 'auth:operator'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
});
