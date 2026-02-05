<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/pacientes', 'Pacientes::index');
$routes->get('/pacientes/create', 'Pacientes::create');
$routes->post('/pacientes/store', 'Pacientes::store');
$routes->get('pacientes/edit/(:num)', 'Pacientes::edit/$1');
$routes->post('/pacientes/update/(:num)', 'Pacientes::update/$1');
$routes->get('pacientes/show/(:num)', 'Pacientes::show/$1');