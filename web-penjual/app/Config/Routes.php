<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous, we keep it false for security
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// 1. JALUR GERBANG UTAMA (Buka dash.idekawan.web.id langsung diarahkan ke Login)
$routes->get('/', 'Auth::index');

// 2. JALUR PROSES AUTENTIKASI LOGIN & LOGOUT
$routes->get('auth', 'Auth::index');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/registerProcess', 'Auth::registerProcess');


// 3. JALUR AMAN DASHBOARD (Hanya bisa dibuka jika lolos Satpam Filter 'isLoggedIn')
$routes->group('dashboard', ['filter' => 'isLoggedIn'], function($routes) {
    
    // Halaman utama dashboard penjual
    $routes->get('/', 'Dashboard::index'); 
    
    // Contoh Jalur Kelola Produk (Sesuaikan dengan nama Controller Produk Abang)
    $routes->get('produk', 'Produk::index');
    $routes->get('produk/tambah', 'Produk::tambah');
    $routes->post('produk/simpan', 'Produk::simpan');
    $routes->get('produk/edit/(:num)', 'Produk::edit/$1');
    $routes->post('produk/update/(:num)', 'Produk::update/$1');
    $routes->get('produk/hapus/(:num)', 'Produk::hapus/$1');
    
    // Jika Abang punya controller inventori, transaksi, dll., tinggal tambahkan di bawah sini...
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * if they exist.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
