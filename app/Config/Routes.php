<?php

namespace Config;

$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Auth routes
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Rooms
$routes->group('rooms', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Rooms::index');
    $routes->get('create', 'Rooms::create');
    $routes->post('save', 'Rooms::save');
    $routes->get('edit/(:num)', 'Rooms::edit/$1');
    $routes->post('update/(:num)', 'Rooms::update/$1');
    $routes->delete('delete/(:num)', 'Rooms::delete/$1');
    $routes->get('view/(:num)', 'Rooms::view/$1');
    $routes->get('get-available', 'Rooms::getAvailableRooms');
});

// Bookings
$routes->group('bookings', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Bookings::index');
    $routes->get('create', 'Bookings::create');
    $routes->post('save', 'Bookings::save');
    $routes->get('edit/(:num)', 'Bookings::edit/$1');
    $routes->post('update/(:num)', 'Bookings::update/$1');
    $routes->delete('delete/(:num)', 'Bookings::delete/$1');
    $routes->get('view/(:num)', 'Bookings::view/$1');
    $routes->post('check-availability', 'Bookings::checkAvailability');
    $routes->get('invoice/(:num)', 'Bookings::invoice/$1');
    $routes->get('calendar', 'Bookings::calendar');
});

// Guests
$routes->group('guests', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Guests::index');
    $routes->get('create', 'Guests::create');
    $routes->post('save', 'Guests::save');
    $routes->get('edit/(:num)', 'Guests::edit/$1');
    $routes->post('update/(:num)', 'Guests::update/$1');
    $routes->delete('delete/(:num)', 'Guests::delete/$1');
    $routes->get('view/(:num)', 'Guests::view/$1');
    $routes->get('search', 'Guests::search');
});

// Payments
$routes->group('payments', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Payments::index');
    $routes->get('create/(:num)', 'Payments::create/$1');
    $routes->post('save', 'Payments::save');
    $routes->get('receipt/(:num)', 'Payments::receipt/$1');
    $routes->get('view/(:num)', 'Payments::view/$1');
});

// Reports
$routes->group('reports', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Reports::index');
    $routes->get('occupancy', 'Reports::occupancy');
    $routes->get('revenue', 'Reports::revenue');
    $routes->get('bookings', 'Reports::bookings');
    $routes->post('generate', 'Reports::generate');
});

// Services
$routes->group('services', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Services::index');
    $routes->get('create', 'Services::create');
    $routes->post('save', 'Services::save');
    $routes->get('edit/(:num)', 'Services::edit/$1');
    $routes->post('update/(:num)', 'Services::update/$1');
    $routes->delete('delete/(:num)', 'Services::delete/$1');
});

// Settings
$routes->group('settings', ['filter' => 'auth'], function($routes) {
    $routes->get('profile', 'Settings::profile');
    $routes->post('update-profile', 'Settings::updateProfile');
    $routes->get('change-password', 'Settings::changePassword');
    $routes->post('update-password', 'Settings::updatePassword');
});