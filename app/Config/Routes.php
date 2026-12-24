<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->setAutoRoute(false);
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);

$routes->get('language/(:segment)', 'LanguageController::switch/$1');

// Authentication
$routes->get('/', 'Auth\Home::index');
$routes->get('login', 'Auth\Home::login');
$routes->post('login/authenticate', 'Auth\Home::authenticate');
$routes->get('logout', 'Auth\Home::logout');

// Dashboard
$routes->get('home', 'DashboardController::index');// Dashboard - Login required
// $routes->get('home', 'DashboardController::index', ['filter' => 'auth']);