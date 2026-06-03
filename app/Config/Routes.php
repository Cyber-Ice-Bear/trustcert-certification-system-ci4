<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'Auth::login');

$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::processLogin');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/logout', 'Auth::logout');

$routes->get('/sertifikat', 'Sertifikat::index', ['filter' => 'auth']);
$routes->get('/sertifikat/create', 'Sertifikat::create', ['filter' => 'auth']);
$routes->post('/sertifikat/store', 'Sertifikat::store', ['filter' => 'auth']);
$routes->get('/sertifikat/edit/(:num)', 'Sertifikat::edit/$1', ['filter' => 'auth']);
$routes->post('/sertifikat/update/(:num)', 'Sertifikat::update/$1', ['filter' => 'auth']);
$routes->get('/sertifikat/delete/(:num)', 'Sertifikat::delete/$1', ['filter' => 'auth']);
$routes->get('/sertifikat/verify/(:num)', 'Sertifikat::verify/$1', ['filter' => 'auth']);

$routes->get('/users', 'User::index', ['filter' => 'auth']);
$routes->post('/users/store', 'User::store', ['filter' => 'auth']);
$routes->post('/users/update/(:num)', 'User::update/$1', ['filter' => 'auth']);
$routes->get('/users/delete/(:num)', 'User::delete/$1', ['filter' => 'auth']);