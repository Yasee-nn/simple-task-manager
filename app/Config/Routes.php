<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');
$routes->get('/addtask', 'AddtaskController::index');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::store');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::authenticate');
$routes->post('/logout', 'AuthController::logout');