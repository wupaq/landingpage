<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('index.html', 'Home::index');
$routes->get('rastreo', 'Home::page/rastreo');
$routes->get('rastreo.html', 'Home::page/rastreo');
$routes->get('integraciones', 'Home::page/integraciones');
$routes->get('integraciones.html', 'Home::page/integraciones');
$routes->get('empresa', 'Home::page/empresa');
$routes->get('empresa.html', 'Home::page/empresa');
$routes->get('terminos', 'Home::page/terminos');
$routes->get('terminos.html', 'Home::page/terminos');
$routes->get('privacidad', 'Home::page/privacidad');
$routes->get('privacidad.html', 'Home::page/privacidad');
$routes->get('cookies', 'Home::page/cookies');
$routes->get('cookies.html', 'Home::page/cookies');
$routes->post('api/quote', 'Quote::quote');
