<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('erp', 'Erp\Auth::login', ['as' => 'erp']);
$routes->get('erp/login', 'Erp\Auth::login');
$routes->get('erp/sin-permiso', 'Erp\Auth::forbidden', ['as' => 'erp-no-permission']);
$routes->post('erp/logout', 'Erp\Auth::logout', ['as' => 'erp-logout', 'filter' => 'csrf']);
$routes->get('erp/dashboard', 'Erp\Dashboard::index', ['as' => 'erp-dashboard', 'filter' => 'erpAdmin']);
$routes->get('erp/eventos', 'Erp\Events::index', ['as' => 'erp-events', 'filter' => 'erpAdmin']);
$routes->post('erp/eventos', 'Erp\Events::create', ['as' => 'erp-events-create', 'filter' => ['erpAdmin', 'csrf']]);
$routes->post('erp/eventos/(:num)', 'Erp\Events::update/$1', ['as' => 'erp-events-update', 'filter' => ['erpAdmin', 'csrf']]);
$routes->post('erp/eventos/(:num)/eliminar', 'Erp\Events::delete/$1', ['as' => 'erp-events-delete', 'filter' => ['erpAdmin', 'csrf']]);
$routes->get('erp/tickets', 'Erp\Tickets::index', ['as' => 'erp-tickets', 'filter' => 'erpAdmin']);
$routes->get('erp/empleados', 'Erp\Employees::index', ['as' => 'erp-employees', 'filter' => 'erpAdmin']);
$routes->post('erp/empleados', 'Erp\Employees::create', ['as' => 'erp-employees-create', 'filter' => ['erpAdmin', 'csrf']]);
$routes->post('erp/empleados/(:num)', 'Erp\Employees::update/$1', ['as' => 'erp-employees-update', 'filter' => ['erpAdmin', 'csrf']]);
$routes->post('erp/empleados/(:num)/eliminar', 'Erp\Employees::delete/$1', ['as' => 'erp-employees-delete', 'filter' => ['erpAdmin', 'csrf']]);
$routes->get('api/v1/health', 'Api\V1\Health::index', ['as' => 'api-health']);

//EVENTOS
$routes->get('eventos', 'Events::index', ['as' => 'events.index']);
$routes->get('eventos/(:segment)', 'Events::show/$1', ['as' => 'events.show']);

// CHECKOUT Y PAGOS (las entradas se persisten al confirmar el pago)
$routes->get('checkout/(:segment)', 'Checkout::show/$1', ['as' => 'checkout.show']);
$routes->post('checkout/(:segment)/redsys', 'Checkout::start/$1', ['as' => 'checkout.start', 'filter' => 'csrf']);
$routes->post('checkout/(:segment)/paypal/order', 'Checkout::paypalCreateOrder/$1', ['as' => 'checkout.paypal.create']);
$routes->post('checkout/(:segment)/paypal/capture', 'Checkout::paypalCaptureOrder/$1', ['as' => 'checkout.paypal.capture']);
$routes->post('checkout/(:segment)/paypal/cancel', 'Checkout::paypalCancelOrder/$1', ['as' => 'checkout.paypal.cancel']);
$routes->match(['get', 'post'], 'pago/confirmado', 'Checkout::success', ['as' => 'checkout.success']);
$routes->match(['get', 'post'], 'pago/cancelado', 'Checkout::failure', ['as' => 'checkout.failure']);
$routes->post('pago/redsys/notificacion', 'Checkout::notify', ['as' => 'checkout.notify']);

// ACCESO
$routes->match(['GET', 'POST'], 'registro', 'Auth::register', ['as' => 'auth.register', 'filter' => 'csrf']);
$routes->match(['GET', 'POST'], 'login', 'Auth::login', ['as' => 'auth.login', 'filter' => 'csrf']);
$routes->post('auth/google', 'Auth::google', ['as' => 'auth.google', 'filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['as' => 'auth.logout', 'filter' => 'csrf']);

// CONTACTO
$routes->get('contacto', 'Contact::index', ['as' => 'contact']);
$routes->post('contacto', 'Contact::submit', ['as' => 'contact.submit', 'filter' => 'csrf']);

$routes->get('perfil', 'Profile::index', ['as' => 'profile']);
$routes->get('perfil/entradas', 'Profile::tickets', ['as' => 'profile.tickets']);
$routes->get('entrada/compartir/(:segment)', 'Profile::sharedTicket/$1', ['as' => 'profile.shared-ticket']);
$routes->get('perfil/configuracion', 'Profile::settings', ['as' => 'profile.settings']);
$routes->post('perfil/configuracion/contrasena', 'Profile::updatePassword', ['as' => 'profile.password', 'filter' => 'csrf']);
$routes->post('perfil/configuracion/eliminar', 'Profile::deleteAccount', ['as' => 'profile.delete', 'filter' => 'csrf']);
$routes->post('perfil', 'Profile::update', ['as' => 'profile.update', 'filter' => 'csrf']);
//Ruta login
$routes->post('api/v1/auth/login', 'Api\V1\Auth::login');



$routes->group('api/v1/', ['filter' => 'apiAuth'], static function($routes) {

    //Ruta logout
    $routes->post('auth/logout', 'Api\V1\Auth::logout');

    // Rutas para eventos
    $routes->get('eventos', 'Api\V1\Eventos::index');

    // Ruta para consultar un evento por su ID
    $routes->get('eventos/(:num)', 'Api\V1\Eventos::show/$1');

    // Rutas para tipos de entrada
    $routes->get('eventos/(:num)/tipos-entrada', 'Api\V1\TiposEntrada::index/$1');
    $routes->get('tipos-entrada/(:num)', 'Api\V1\TiposEntrada::show/$1');

    // Consultar estadísticas de entradas de un evento
    $routes->get('eventos/(:num)/entradas', 'Api\V1\Entradas::index/$1');

    $routes->post('validacionentrada', 'Api\V1\ValidacionEntrada::validar');

    $routes->post('entradas/vender', 'Api\V1\Entradas::vender');

});

