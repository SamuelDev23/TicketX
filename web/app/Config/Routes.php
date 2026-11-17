<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('erp', 'Erp\Dashboard::index', ['as' => 'erp']);
$routes->get('api/v1/health', 'Api\V1\Health::index', ['as' => 'api-health']);

//EVENTOS
$routes->get('eventos', 'Events::index', ['as' => 'events.index']);
$routes->get('eventos/(:segment)', 'Events::show/$1', ['as' => 'events.show']);

// CHECKOUT Y REDSYS (sin persistencia hasta conectar la base de datos)
$routes->get('checkout/(:segment)', 'Checkout::show/$1', ['as' => 'checkout.show']);
$routes->post('checkout/(:segment)/redsys', 'Checkout::start/$1', ['as' => 'checkout.start', 'filter' => 'csrf']);
$routes->match(['get', 'post'], 'pago/confirmado', 'Checkout::success', ['as' => 'checkout.success']);
$routes->match(['get', 'post'], 'pago/cancelado', 'Checkout::failure', ['as' => 'checkout.failure']);
$routes->post('pago/redsys/notificacion', 'Checkout::notify', ['as' => 'checkout.notify']);

// ACCESO (solo interfaz; la persistencia se conectara mas adelante)
$routes->get('registro', 'Auth::register', ['as' => 'auth.register']);
$routes->get('login', 'Auth::login', ['as' => 'auth.login']);

// CONTACTO (formulario de interfaz; el envio real se conectara mas adelante)
$routes->get('contacto', 'Contact::index', ['as' => 'contact']);

// PERFIL (interfaz estática; la persistencia se conectará más adelante)
$routes->get('perfil', 'Profile::index', ['as' => 'profile']);
//Ruta login
$routes->post('api/v1/auth/login', 'Api\V1\Auth::login');
