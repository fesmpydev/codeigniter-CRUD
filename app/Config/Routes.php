<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/movies/list', 'Movie::list');
$routes->get('/movies/create', 'Movie::create');
$routes->get('/movies/edit/(:num)', 'Movie::edit/$1');
$routes->get('/movies/delete/(:num)', 'Movie::delete/$1');
$routes->post('/movies/store', 'Movie::store');
$routes->post('/movies/update/(:num)', 'Movie::editstore/$1');
