<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setAutoRoute(false);

// $routes->get('/', 'Home::index');

// $routes->group('api/v1', function ($routes) {

//     // Public routes
//     $routes->get('products', 'Api\ProductController::index');
//     $routes->get('products/(:segment)', 'Api\ProductController::show/$1');

//     // Protected routes
//     $routes->group('', ['filter' => 'auth'], function ($routes) {
//         $routes->post('products', 'Api\ProductController::create');
//         $routes->put('products/(:segment)', 'Api\ProductController::update/$1');
//         $routes->delete('products/(:segment)', 'Api\ProductController::delete/$1');
//     });

// });

// $routes->group('api/v1', ['filter' => 'auth'], function ($routes) {
//     $routes->resource('products', [
//         'controller' => 'Api\ProductController'
//     ]);
// });

$routes->group('api/v1', function ($routes) {
    $routes->resource('products', [
        'controller' => 'Api\ProductController'
    ]);
});