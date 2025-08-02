<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Arsip::index');
$routes->get('/Ar/(:any)', 'Arsip::arsipDigital/$1');

$routes->post('/login-user', 'Arsip::login');
$routes->post('/signup-user', 'Arsip::signUp');
$routes->get('/logout-user', 'Arsip::logout');

// Arsip Dokumen Surat Masuk
$routes->get('/data-surat-masuk', 'Arsip::dataTabelSuratMasuk');
$routes->post('/tambah-surat-masuk', 'Arsip::tambahSuratMasuk');
$routes->get('Arsip/unduhSuratMasuk/(:num)', 'Arsip::unduhSuratMasuk/$1');
$routes->post('/edit-surat-masuk', 'Arsip::editSuratMasuk');
$routes->post('/delete-surat-masuk', 'Arsip::deleteSuratMasuk');


// Arsip Dokumen Surat Keluar
$routes->get('/data-surat-keluar', 'Arsip::dataTabelSuratKeluar');
$routes->post('/tambah-surat-keluar', 'Arsip::tambahSuratKeluar');
$routes->get('Arsip/unduhSuratKeluar/(:num)', 'Arsip::unduhSuratKeluar/$1');
$routes->post('/edit-surat-keluar', 'Arsip::editSuratKeluar');
$routes->post('/delete-surat-keluar', 'Arsip::deleteSuratKeluar');

// Account Setting
$routes->get('/data-akun', 'Arsip::dataTabelAkun');
$routes->post('/tambah-akun', 'Arsip::tambahAkun');
$routes->post('/edit-akun', 'Arsip::editAkun');
$routes->post('/delete-akun', 'Arsip::deleteAkun');
