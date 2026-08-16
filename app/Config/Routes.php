<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Pages::about');
$routes->get('/contact', 'Pages::contact');
$routes->get('/user/(:num)', 'Pages::show/$1');
$routes->get('/articles', 'Articles::index');
$routes->get('/articles/create', 'Articles::create');
$routes->post('/articles/store', 'Articles::store');
