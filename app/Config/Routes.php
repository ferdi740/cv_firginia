<?php

use CodeIgniter\Router\RouteCollection;
use SebastianBergmann\CodeCoverage\Filter;

service('auth')->routes($routes);

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'CvController::index');

// ✅ ADMIN ROUTES (INI YANG BENAR)
// "Satpam" ['filter' => 'role:admin'] sudah menjaga SELURUH grup ini.
$routes->group('admin', ['filter' => 'group:admin'], function($routes) {
$routes->get('logout', 'AdminController::logout', ['filter' => 'session']);
    
    // KITA HAPUS SEMUA ['filter' => 'auth'] DARI DALAM SINI
    
    $routes->get('dashboard', 'AdminController::dashboard',); // <-- SUDAH BERSIH
    
    // CRUD Routes
    $routes->get('biodata', 'AdminController::biodata'); // <-- SUDAH BERSIH
    $routes->post('biodata/update', 'AdminController::updateBiodata'); // <-- SUDAH BERSIH
    
    $routes->get('pendidikan', 'AdminController::pendidikan'); // <-- SUDAH BERSIH
    $routes->post('pendidikan/add', 'AdminController::addPendidikan');
    $routes->post('pendidikan/update/(:num)', 'AdminController::updatePendidikan/$1');
    $routes->get('pendidikan/delete/(:num)', 'AdminController::deletePendidikan/$1');
    
    $routes->get('pengalaman', 'AdminController::pengalaman'); // <-- SUDAH BERSIH
    $routes->post('pengalaman/add', 'AdminController::addPengalaman');
    $routes->post('pengalaman/update/(:num)', 'AdminController::updatePengalaman/$1');
    $routes->get('pengalaman/delete/(:num)', 'AdminController::deletePengalaman/$1');
    
    $routes->get('keahlian', 'AdminController::keahlian'); // <-- SUDAH BERSIH
    $routes->post('keahlian/add', 'AdminController::addKeahlian');
    $routes->post('keahlian/update/(:num)', 'AdminController::updateKeahlian/$1');
    $routes->get('keahlian/delete/(:num)', 'AdminController::deleteKeahlian/$1');
    
    $routes->get('proyek', 'AdminController::proyek'); // <-- SUDAH BERSIH
    $routes->post('proyek/add', 'AdminController::addProyek');
    $routes->post('proyek/update/(:num)', 'AdminController::updateProyek/$1');
    $routes->get('proyek/delete/(:num)', 'AdminController::deleteProyek/$1');
    
    $routes->get('settings', 'AdminController::settings'); // <-- SUDAH BERSIH
    $routes->post('settings/update-password', 'AdminController::updatePassword');
});