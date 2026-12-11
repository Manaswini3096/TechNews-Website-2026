<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('categories', 'Categories::index');

$routes->get('search', 'Search::index');

$routes->get('login', 'Auth::login');

$routes->get('register', 'Auth::register');

$routes->get('forgot-password', 'Auth::forgot');

// Admin Pages
$routes->get('add', 'Admin::add');
$routes->get('article', 'Admin::article');
$routes->get('edit', 'Admin::edit');
$routes->get('post', 'Admin::post');
$routes->get('subscribe', 'Admin::subscribe');
$routes->get('account', 'Admin::account');