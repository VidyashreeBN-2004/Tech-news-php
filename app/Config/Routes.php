<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public News Pages
$routes->get('/', 'News::index');
$routes->get('article/(:num)', 'News::article/$1');
$routes->get('category', 'News::category');
$routes->get('category/(:segment)', 'News::category/$1');
$routes->get('search', 'News::search');

// Authentication Pages
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

// Reporter / Admin Article Management
$routes->group('admin', ['filter' => 'reporter'], static function (RouteCollection $routes): void {
    $routes->get('articles', 'AdminArticle::index');
    $routes->get('articles/new', 'AdminArticle::create');
    $routes->get('articles/edit/(:num)', 'AdminArticle::edit/$1');
    $routes->post('articles/save', 'AdminArticle::save');
    $routes->post('articles/delete/(:num)', 'AdminArticle::delete/$1');
});

// Existing test route
$routes->get('hello', 'Hello::index');
