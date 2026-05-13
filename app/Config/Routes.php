<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Pages publiques
$routes->get('/', 'AuthController::home');
// $routes->get('/home', 'AuthController::home');

