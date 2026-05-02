<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('reservation', 'Reservation::index');
$routes->post('reservation/submit', 'Reservation::submit');
$routes->get('admin', 'Admin::index');
$routes->post('admin/update/(:num)', 'Admin::update/$1');
$routes->post('admin/delete/(:num)', 'Admin::delete/$1');
$routes->get('profile', 'Profile::index');
$routes->get('contacts', 'Contacts::index');
