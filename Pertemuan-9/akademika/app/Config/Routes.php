<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Root & Auth
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->match(['GET', 'POST'], 'logout', 'AuthController::logout');

// Admin Routes
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Program Studi
    $routes->get('prodi', 'Admin\ProdiController::index');
    $routes->get('prodi/create', 'Admin\ProdiController::create');
    $routes->post('prodi/store', 'Admin\ProdiController::store');
    $routes->get('prodi/edit/(:num)', 'Admin\ProdiController::edit/$1');
    $routes->post('prodi/update/(:num)', 'Admin\ProdiController::update/$1');
    $routes->post('prodi/delete/(:num)', 'Admin\ProdiController::delete/$1');

    // Dosen
    $routes->get('dosen', 'Admin\DosenController::index');
    $routes->get('dosen/create', 'Admin\DosenController::create');
    $routes->post('dosen/store', 'Admin\DosenController::store');
    $routes->get('dosen/edit/(:num)', 'Admin\DosenController::edit/$1');
    $routes->post('dosen/update/(:num)', 'Admin\DosenController::update/$1');
    $routes->post('dosen/delete/(:num)', 'Admin\DosenController::delete/$1');

    // Mahasiswa
    $routes->get('mahasiswa', 'Admin\MahasiswaController::index');
    $routes->get('mahasiswa/create', 'Admin\MahasiswaController::create');
    $routes->post('mahasiswa/store', 'Admin\MahasiswaController::store');
    $routes->get('mahasiswa/edit/(:num)', 'Admin\MahasiswaController::edit/$1');
    $routes->post('mahasiswa/update/(:num)', 'Admin\MahasiswaController::update/$1');
    $routes->post('mahasiswa/delete/(:num)', 'Admin\MahasiswaController::delete/$1');

    // Mata Kuliah
    $routes->get('matkul', 'Admin\MataKuliahController::index');
    $routes->get('matkul/create', 'Admin\MataKuliahController::create');
    $routes->post('matkul/store', 'Admin\MataKuliahController::store');
    $routes->get('matkul/edit/(:num)', 'Admin\MataKuliahController::edit/$1');
    $routes->post('matkul/update/(:num)', 'Admin\MataKuliahController::update/$1');
    $routes->post('matkul/delete/(:num)', 'Admin\MataKuliahController::delete/$1');

    // Kelas
    $routes->get('kelas', 'Admin\KelasController::index');
    $routes->get('kelas/create', 'Admin\KelasController::create');
    $routes->post('kelas/store', 'Admin\KelasController::store');
    $routes->get('kelas/edit/(:num)', 'Admin\KelasController::edit/$1');
    $routes->post('kelas/update/(:num)', 'Admin\KelasController::update/$1');
    $routes->post('kelas/delete/(:num)', 'Admin\KelasController::delete/$1');
});

// Dosen Routes
$routes->group('dosen', ['filter' => 'role:dosen'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Dosen\DashboardController::index');
    $routes->get('kelas', 'Dosen\KelasController::index');
    $routes->get('nilai/(:num)', 'Dosen\NilaiController::edit/$1');
    $routes->post('nilai/(:num)', 'Dosen\NilaiController::update/$1');
    $routes->get('perwalian', 'Dosen\PerwalianController::index');
});

// Mahasiswa Routes
$routes->group('mahasiswa', ['filter' => 'role:mahasiswa'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Mahasiswa\DashboardController::index');
    $routes->get('krs', 'Mahasiswa\KrsController::index');
    $routes->post('krs/ambil', 'Mahasiswa\KrsController::ambil');
    $routes->post('krs/drop/(:num)', 'Mahasiswa\KrsController::drop/$1');
    $routes->get('nilai', 'Mahasiswa\NilaiController::index');
    $routes->get('cetak-krs', 'Mahasiswa\NilaiController::cetakKrs');
    $routes->get('cetak-transkrip', 'Mahasiswa\NilaiController::cetakTranskrip');
});
