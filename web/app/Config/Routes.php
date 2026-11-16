<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('erp', 'Erp\Dashboard::index', ['as' => 'erp']);
$routes->get('api/v1/health', 'Api\V1\Health::index', ['as' => 'api-health']);

//Ruta login
$routes->post('api/v1/auth/login', 'Api\V1\Auth::login');
