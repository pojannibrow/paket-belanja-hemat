<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Katalog::index');
$routes->get('paket/(:num)', 'Katalog::detail/$1');
$routes->get('panduan', 'Katalog::docs');
$routes->get('api/kategori', 'Katalog::categories');
$routes->get('api/paket', 'Katalog::packages');
$routes->get('api/paket/(:num)', 'Katalog::package/$1');
$routes->get('api/paket/(:num)/estimasi', 'Katalog::estimate/$1');

$routes->get('admin', 'Admin::index');
$routes->post('admin/login', 'Admin::login');
$routes->post('admin/logout', 'Admin::logout');
$routes->post('admin/simpan', 'Admin::save');
$routes->get('admin/edit/(:num)', 'Admin::index/$1');
$routes->post('admin/hapus/(:num)', 'Admin::delete/$1');
