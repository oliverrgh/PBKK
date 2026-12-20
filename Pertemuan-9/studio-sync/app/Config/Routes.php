<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public routes
$routes->get('/', 'Home::index');

// Authentication routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');
$routes->post('logout', 'AuthController::logout');

// Customer booking routes (authenticated)
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('booking/(:num)', 'BookingController::create/$1');
    $routes->post('booking/store', 'BookingController::store');
    $routes->get('my-bookings', 'BookingController::myBookings');
    $routes->post('my-bookings/upload/(:num)', 'BookingController::uploadPayment/$1');
    $routes->post('my-bookings/cancel/(:num)', 'BookingController::cancel/$1');
});

// Admin routes
$routes->group('admin', ['filter' => 'admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('studios', 'Admin\StudioController::index');
    $routes->post('studios/store', 'Admin\StudioController::store');
    $routes->post('studios/update/(:num)', 'Admin\StudioController::update/$1');
    $routes->post('studios/delete/(:num)', 'Admin\StudioController::delete/$1');

    $routes->get('bookings', 'Admin\BookingController::index');
    $routes->post('bookings/status/(:num)', 'Admin\BookingController::updateStatus/$1');
});
