<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'HomeController::index');
    $routes->get('/addtask', 'TaskController::index');
    $routes->post('/addtask', 'TaskController::store');
    $routes->post('/deletetask/(:num)', 'TaskController::delete/$1');
    $routes->post('/updatetask/(:num)', 'TaskController::update/$1');
    $routes->post('/logout', 'AuthController::logout');
});

$routes->get('/register', 'AuthController::register', ['filter' => 'auth:guest']);
$routes->post('/register', 'AuthController::store', ['filter' => 'auth:guest']);

$routes->get('/login', 'AuthController::login', ['filter' => 'auth:guest']);
$routes->post('/login', 'AuthController::authenticate', ['filter' => 'auth:guest']);
