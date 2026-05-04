<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AntiFormController::index');
$routes->post('/submit', 'AntiFormController::submit');


