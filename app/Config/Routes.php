<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTE YANG WAJIB LOGIN (Dijaga oleh 'auth') ---
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Rute utama aplikasi
    $routes->get('/', 'Home::index');
    $routes->addRedirect('home', '/');

    // Rute untuk halaman Akun
    $routes->get('akun', 'Akun::index');
    $routes->post('akun/update_profil', 'Akun::updateProfil');
    $routes->post('akun/update_sandi', 'Akun::updateSandi');

    // --- RUTE UNTUK MANAJEMEN DATASET ---
    $routes->get('dataset', 'Dataset::index');
    $routes->post('dataset/import', 'Dataset::import');
    $routes->get('dataset/hapusSemua', 'Dataset::hapusSemua');

    // --- RUTE UNTUK FITUR ANALISIS ---
    $routes->get('analisis', 'Analisis::index');
    $routes->post('analisis/proses', 'Analisis::proses');
    $routes->post('analisis/simpan', 'Analisis::simpan');

    $routes->get('history', 'History::index');
    $routes->get('history/(:num)', 'History::detail/$1'); // Untuk melihat detail
    $routes->post('history/delete/(:num)', 'History::delete/$1'); // Untuk proses hapus
});


// --- RUTE UNTUK TAMU (Halaman Login & Register) ---
$routes->group('', ['filter' => 'guest'], function ($routes) {
    $routes->get('login', 'Auth::index', ['as' => 'login']);
    $routes->get('register', 'Auth::register', ['as' => 'register']);
});


// --- RUTE AKSI PUBLIK (Proses Login, Register, Logout) ---
$routes->post('login', 'Auth::login');
$routes->post('register', 'Auth::processRegister');
$routes->get('logout', 'Auth::logout');
