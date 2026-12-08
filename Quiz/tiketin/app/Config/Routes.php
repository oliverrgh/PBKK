<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// -------------------------------------------------------------------------
// Public Storefront Routes
// -------------------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// -------------------------------------------------------------------------
// Authentication Routes (FR-001 .. FR-004)
// -------------------------------------------------------------------------
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('auth/forgot-password', 'AuthController::processForgotPassword');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('auth/reset-password', 'AuthController::processResetPassword');

// -------------------------------------------------------------------------
// Payment Gateway Webhook (CSRF-exempt; HMAC-SHA256 signature verified)
// -------------------------------------------------------------------------
$routes->post('webhooks/payment', 'PaymentController::webhook');

// -------------------------------------------------------------------------
// Customer Portal Routes (Requires Login)
// -------------------------------------------------------------------------
$routes->group('customer', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'CustomerController::index');
    $routes->get('profile', 'CustomerController::profile');
    $routes->post('profile', 'CustomerController::updateProfile');
    $routes->post('profile/password', 'CustomerController::updatePassword');

    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');

    $routes->post('payments', 'PaymentController::store');
    $routes->post('payments/(:num)/simulate', 'PaymentController::simulateSandbox/$1');

    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)', 'ETicketController::show/$1');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::downloadPdf/$1');
});

// -------------------------------------------------------------------------
// Super Admin Portal Routes (RBAC: admin)
// -------------------------------------------------------------------------
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::admin');

    // Users (FR-005, FR-007)
    $routes->get('users', 'UserController::index');
    $routes->get('users/create', 'UserController::create');
    $routes->post('users', 'UserController::store');
    $routes->get('users/(:num)/edit', 'UserController::edit/$1');
    $routes->post('users/(:num)/update', 'UserController::update/$1');
    $routes->post('users/(:num)/toggle', 'UserController::toggleStatus/$1');
    $routes->post('users/(:num)/delete', 'UserController::delete/$1');

    // Event Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::store');
    $routes->post('categories/(:num)/update', 'CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');

    // Events (PRD REST + Form endpoints)
    $routes->get('events', 'EventController::manageIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->put('events/(:num)', 'EventController::update/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->delete('events/(:num)', 'EventController::delete/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');
    $routes->post('events/(:num)/status', 'EventController::updateStatus/$1');

    // Ticket Categories & Event Officer Assignment
    $routes->get('events/(:num)/tickets', 'TicketController::index/$1');
    $routes->post('events/(:num)/tickets', 'TicketController::store/$1');
    $routes->post('tickets/(:num)/update', 'TicketController::update/$1');
    $routes->post('tickets/(:num)/toggle', 'TicketController::toggleStatus/$1');
    $routes->post('tickets/(:num)/delete', 'TicketController::delete/$1');
    $routes->post('events/(:num)/officers', 'TicketController::assignOfficer/$1');
    $routes->post('events/(:num)/officers/(:num)/remove', 'TicketController::removeOfficer/$1/$2');

    // Bookings, Payments, E-Tickets
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('bookings/(:segment)', 'BookingController::adminShow/$1');
    $routes->post('bookings/(:num)/cancel', 'BookingController::adminCancel/$1');
    $routes->post('bookings/(:num)/refund', 'BookingController::adminRefund/$1');

    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/(:num)/verify', 'PaymentController::verifyManual/$1');

    $routes->get('tickets', 'ETicketController::manageIndex');

    // QR Validation & Check-in
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/verify', 'ValidationController::verify');

    // Reporting (PDF & Excel)
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/pdf', 'ReportController::exportPdf');
    $routes->get('reports/excel', 'ReportController::exportExcel');

    // Settings & Audit Logs
    $routes->get('settings', 'SettingController::index');
    $routes->post('settings/profile', 'SettingController::updateProfile');
    $routes->post('settings/password', 'SettingController::updatePassword');
});

// -------------------------------------------------------------------------
// Event Organizer Portal Routes (RBAC: organizer, admin)
// -------------------------------------------------------------------------
$routes->group('organizer', ['filter' => 'role:organizer,admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::organizer');

    $routes->get('events', 'EventController::manageIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->put('events/(:num)', 'EventController::update/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');
    $routes->post('events/(:num)/status', 'EventController::updateStatus/$1');

    $routes->get('events/(:num)/tickets', 'TicketController::index/$1');
    $routes->post('events/(:num)/tickets', 'TicketController::store/$1');
    $routes->post('tickets/(:num)/update', 'TicketController::update/$1');
    $routes->post('tickets/(:num)/toggle', 'TicketController::toggleStatus/$1');
    $routes->post('tickets/(:num)/delete', 'TicketController::delete/$1');
    $routes->post('events/(:num)/officers', 'TicketController::assignOfficer/$1');
    $routes->post('events/(:num)/officers/(:num)/remove', 'TicketController::removeOfficer/$1/$2');

    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('bookings/(:segment)', 'BookingController::adminShow/$1');
    $routes->post('bookings/(:num)/cancel', 'BookingController::adminCancel/$1');
    $routes->post('bookings/(:num)/refund', 'BookingController::adminRefund/$1');

    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/(:num)/verify', 'PaymentController::verifyManual/$1');

    $routes->get('tickets', 'ETicketController::manageIndex');

    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/verify', 'ValidationController::verify');

    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/pdf', 'ReportController::exportPdf');
    $routes->get('reports/excel', 'ReportController::exportExcel');

    $routes->get('settings', 'SettingController::index');
    $routes->post('settings/profile', 'SettingController::updateProfile');
    $routes->post('settings/password', 'SettingController::updatePassword');
});

// -------------------------------------------------------------------------
// Ticket Officer Portal Routes (RBAC: officer, organizer, admin)
// -------------------------------------------------------------------------
$routes->group('officer', ['filter' => 'role:officer,organizer,admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DashboardController::officer');
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/verify', 'ValidationController::verify');
    $routes->get('settings', 'SettingController::index');
    $routes->post('settings/profile', 'SettingController::updateProfile');
    $routes->post('settings/password', 'SettingController::updatePassword');
});
