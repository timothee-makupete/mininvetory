<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Web UI
$routes->group('', ['filter' => 'csrf'], static function ($routes) {
    $routes->get('login', 'Web\Auth::login');
    $routes->post('login', 'Web\Auth::attemptLogin');
    $routes->get('register', 'Web\Auth::register');
    $routes->post('register', 'Web\Auth::attemptRegister');
    $routes->get('logout', 'Web\Auth::logout', ['filter' => 'auth']);
});

$routes->group('', ['filter' => ['auth', 'tenant']], static function ($routes) {
    $routes->get('dashboard', 'Web\Dashboard::index');
    $routes->post('items', 'Web\Inventory::store');
    $routes->post('items/(:num)', 'Web\Inventory::update/$1');
    $routes->post('items/(:num)/delete', 'Web\Inventory::delete/$1');
});

// REST API
$routes->group('api', static function ($routes) {
    $routes->post('register', 'Api\Auth::register');
    $routes->post('login', 'Api\Auth::login');

    $routes->group('', ['filter' => ['auth', 'tenant']], static function ($routes) {
        $routes->post('logout', 'Api\Auth::logout');
        $routes->get('profile', 'Api\Auth::profile');

        $routes->get('companies', 'Api\Companies::index');
        $routes->post('companies', 'Api\Companies::create');
        $routes->put('companies/(:num)', 'Api\Companies::update/$1');
        $routes->delete('companies/(:num)', 'Api\Companies::delete/$1');

        $routes->get('items', 'Api\Inventory::index');
        $routes->post('items', 'Api\Inventory::create');
        $routes->put('items/(:num)', 'Api\Inventory::update/$1');
        $routes->delete('items/(:num)', 'Api\Inventory::delete/$1');
    });
});
