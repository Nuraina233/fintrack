<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->setAutoRoute(true);
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);

$routes->get('language/(:segment)', 'LanguageController::switch/$1');

// Authentication
$routes->get('/', 'Auth\Home::login');
$routes->post('login/authenticate', 'Auth\Home::authenticate');
$routes->get('logout', 'Auth\Home::logout');

// Dashboard
$routes->get('dashboard', 'DashboardController::index');// Dashboard - Login required
// $routes->get('home', 'DashboardController::index', ['filter' => 'auth']);

$routes->group('profile', ['namespace' => 'App\Controllers\Profile'], static function ($routes) {
    $routes->get('/', 'ProfileController::index');
    $routes->post('update', 'Profile\ProfileController::update');
    $routes->get('security', 'ProfileController::security');
    $routes->post('security/update-password', 'ProfileController::updatePassword');
});

