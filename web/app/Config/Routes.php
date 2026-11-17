<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('erp', 'Erp\Auth::login', ['as' => 'erp']);
$routes->match(['GET', 'POST'], 'erp/login', 'Erp\Auth::login', ['as' => 'erp-login', 'filter' => 'csrf']);
$routes->get('erp/sin-permiso', 'Erp\Auth::forbidden', ['as' => 'erp-no-permission']);
$routes->post('erp/logout', 'Erp\Auth::logout', ['as' => 'erp-logout', 'filter' => 'csrf']);
$routes->get('erp/dashboard', 'Erp\Dashboard::index', ['as' => 'erp-dashboard', 'filter' => 'erpAdmin']);
$routes->get('erp/eventos', 'Erp\Events::index', ['as' => 'erp-events', 'filter' => 'erpAdmin']);
$routes->post('erp/eventos', 'Erp\Events::create', ['as' => 'erp-events-create', 'filter' => ['erpAdmin', 'csrf']]);
$routes->post('erp/eventos/(:num)', 'Erp\Events::update/$1', ['as' => 'erp-events-update', 'filter' => ['erpAdmin', 'csrf']]);
$routes->post('erp/eventos/(:num)/eliminar', 'Erp\Events::delete/$1', ['as' => 'erp-events-delete', 'filter' => ['erpAdmin', 'csrf']]);
$routes->get('erp/tickets', 'Erp\Tickets::index', ['as' => 'erp-tickets', 'filter' => 'erpAdmin']);
$routes->get('erp/empleados', 'Erp\Employees::index', ['as' => 'erp-employees', 'filter' => 'erpAdmin']);
$routes->get('api/v1/health', 'Api\V1\Health::index', ['as' => 'api-health']);

//Ruta login
$routes->post('api/v1/auth/login', 'Api\V1\Auth::login');
