<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Pertemuan 10 — Public Storefront Routes (Routing, Controller, View Layouts & DummyCatalog)
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');
