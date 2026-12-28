<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->post('login', 'AuthController::login');
$routes->post('logout', 'AuthController::logout');

$routes->group('api', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('dashboard', 'ApiController::dashboard');
    $routes->get('resources', 'ApiController::resources');
    $routes->post('resources', 'ApiController::createResource');
    $routes->put('resources/(:num)', 'ApiController::updateResource/$1');
    $routes->delete('resources/(:num)', 'ApiController::deleteResource/$1');
    $routes->get('bookings', 'ApiController::bookings');
    $routes->post('bookings', 'ApiController::createBooking');
    $routes->put('bookings/(:num)', 'ApiController::updateBooking/$1');
    $routes->delete('bookings/(:num)', 'ApiController::deleteBooking/$1');
});
