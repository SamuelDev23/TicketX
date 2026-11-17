<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('erp', 'Erp\Dashboard::index', ['as' => 'erp']);
$routes->get('api/v1/health', 'Api\V1\Health::index', ['as' => 'api-health']);

//Ruta login
$routes->post('api/v1/auth/login', 'Api\V1\Auth::login');

//Ruta logout
$routes->post('api/v1/auth/logout', 'Api\V1\Auth::logout');

// Rutas para eventos
$routes->get('api/v1/eventos', 'Api\V1\Eventos::index');

// Ruta para consultar un evento por su ID
$routes->get('api/v1/eventos', 'Api\V1\Eventos::index');
$routes->get('api/v1/eventos/(:num)', 'Api\V1\Eventos::show/$1');

