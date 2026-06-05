<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('/', 'HomeController::index');
$routes->get('kampanye', 'HomeController::kampanye');
$routes->get('kampanye/(:segment)', 'HomeController::kampanye/$1');
$routes->get('kategori/(:num)', 'HomeController::kategori/$1');

// Daftar Donatur (Public)
$routes->get('daftar-donatur', 'DaftarDonaturController::index');
$routes->post('daftar-donatur', 'DaftarDonaturController::store');
$routes->get('daftar-donatur/sukses', 'DaftarDonaturController::sukses');

// Auth Routes
$routes->group('auth', function ($routes) {
    // Donatur & Penerima Login (combined)
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
    $routes->get('logout', 'AuthController::logout');

    // Admin Login (separate)
    $routes->get('admin/login', 'AuthController::loginAdmin');
    $routes->post('admin/login', 'AuthController::attemptLoginAdmin');
});

// Donasi Routes (requires auth)
$routes->group('donasi', ['filter' => 'auth'], function ($routes) {
    $routes->get('(:num)', 'DonasiController::create/$1');
    $routes->post('store', 'DonasiController::store');
    $routes->get('konfirmasi/(:segment)', 'DonasiController::konfirmasi/$1');
    $routes->post('upload-bukti/(:segment)', 'DonasiController::uploadBukti/$1');
});

// Riwayat Routes (requires auth)
$routes->group('riwayat', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'RiwayatController::index');
    $routes->get('(:segment)', 'RiwayatController::detail/$1');
});

// Admin Routes
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Kategori
    $routes->get('kategori', 'KategoriController::index');
    $routes->get('kategori/create', 'KategoriController::create');
    $routes->post('kategori/store', 'KategoriController::store');
    $routes->get('kategori/edit/(:num)', 'KategoriController::edit/$1');
    $routes->post('kategori/update/(:num)', 'KategoriController::update/$1');
    $routes->get('kategori/delete/(:num)', 'KategoriController::delete/$1');

    // Kampanye
    $routes->get('kampanye', 'KampanyeController::index');
    $routes->get('kampanye/create', 'KampanyeController::create');
    $routes->post('kampanye/store', 'KampanyeController::store');
    $routes->get('kampanye/edit/(:num)', 'KampanyeController::edit/$1');
    $routes->post('kampanye/update/(:num)', 'KampanyeController::update/$1');
    $routes->get('kampanye/delete/(:num)', 'KampanyeController::delete/$1');
    $routes->get('kampanye/show/(:num)', 'KampanyeController::show/$1');

    // Penerima Bantuan
    $routes->get('penerima', 'PenerimaBantuanController::index');
    $routes->get('penerima/create', 'PenerimaBantuanController::create');
    $routes->post('penerima/store', 'PenerimaBantuanController::store');
    $routes->get('penerima/edit/(:num)', 'PenerimaBantuanController::edit/$1');
    $routes->post('penerima/update/(:num)', 'PenerimaBantuanController::update/$1');
    $routes->get('penerima/delete/(:num)', 'PenerimaBantuanController::delete/$1');
    $routes->get('penerima/verify/(:num)', 'PenerimaBantuanController::verify/$1');
    $routes->get('penerima/reject/(:num)', 'PenerimaBantuanController::reject/$1');

    // Pemberi Bantuan (Donatur)
    $routes->get('pemberi', 'PemberiBantuanController::index');
    $routes->get('pemberi/create', 'PemberiBantuanController::create');
    $routes->post('pemberi/store', 'PemberiBantuanController::store');
    $routes->get('pemberi/edit/(:num)', 'PemberiBantuanController::edit/$1');
    $routes->post('pemberi/update/(:num)', 'PemberiBantuanController::update/$1');
    $routes->get('pemberi/delete/(:num)', 'PemberiBantuanController::delete/$1');
    $routes->get('pemberi/verify/(:num)', 'PemberiBantuanController::verify/$1');
    $routes->get('pemberi/reject/(:num)', 'PemberiBantuanController::reject/$1');

    // Penyaluran
    $routes->get('penyaluran', 'PenyaluranController::index');
    $routes->get('penyaluran/create', 'PenyaluranController::create');
    $routes->post('penyaluran/store', 'PenyaluranController::store');
    $routes->get('penyaluran/kampanye/(:num)', 'PenyaluranController::byKampanye/$1');
    $routes->get('penyaluran/available-funds/(:num)', 'PenyaluranController::getAvailableFunds/$1');
    $routes->get('penyaluran/approve/(:num)', 'PenyaluranController::approve/$1');
    $routes->get('penyaluran/reject/(:num)', 'PenyaluranController::reject/$1');
    $routes->get('penyaluran/delete/(:num)', 'PenyaluranController::delete/$1');

    // Laporan
    $routes->get('laporan/donasi', 'LaporanController::donasi');
    $routes->get('laporan/penyaluran', 'LaporanController::penyaluran');
    $routes->get('laporan/donasi/export', 'LaporanController::exportDonasiExcel');
    $routes->get('laporan/penyaluran/export', 'LaporanController::exportPenyaluranExcel');
    $routes->get('laporan/donasi/print', 'LaporanController::printDonasi');
    $routes->get('laporan/penyaluran/print', 'LaporanController::printPenyaluran');

    // Transaksi Management
    $routes->get('transaksi/approve/(:num)', 'DashboardController::approveTransaksi/$1');
    $routes->get('transaksi/reject/(:num)', 'DashboardController::rejectTransaksi/$1');
});

// Donatur Dashboard Routes (requires auth)
$routes->group('donatur', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'DonaturController::index');
    $routes->get('profil', 'DonaturController::profil');
    $routes->post('profil/update', 'DonaturController::updateProfil');
    $routes->post('profil/password', 'DonaturController::updatePassword');
    $routes->post('profil/foto', 'DonaturController::updateFoto');
    $routes->get('profil/foto/delete', 'DonaturController::deleteFoto');
    $routes->get('invoice/(:segment)', 'DonaturController::invoice/$1');
    $routes->get('invoice/print/(:segment)', 'DonaturController::printInvoice/$1');
});

// Penerima Dashboard Routes (requires auth)
$routes->group('penerima', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'PenerimaController::index');
    $routes->get('bantuan', 'PenerimaController::bantuan');
    $routes->get('profil', 'PenerimaController::profil');
    $routes->post('profil/update', 'PenerimaController::updateProfil');
    $routes->post('profil/password', 'PenerimaController::updatePassword');
    $routes->post('profil/foto', 'PenerimaController::updateFoto');
    $routes->get('profil/foto/delete', 'PenerimaController::deleteFoto');
});

// Admin Profil Routes
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('profil', 'Admin\ProfilController::index');
    $routes->post('profil/update', 'Admin\ProfilController::update');
    $routes->post('profil/password', 'Admin\ProfilController::updatePassword');
    $routes->post('profil/foto', 'Admin\ProfilController::updateFoto');
    $routes->get('profil/foto/delete', 'Admin\ProfilController::deleteFoto');
});
