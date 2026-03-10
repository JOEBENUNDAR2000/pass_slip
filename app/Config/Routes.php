<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'PassSlip::form');
$routes->post('pass-slip/submit', 'PassSlip::submit');

$routes->get('pass-slip/view/(:num)', 'PassSlip::view/$1');

$routes->get('pass-slip/guard/(:num)', 'PassSlip::guard/$1');

$routes->post('pass-slip/set-out/(:num)', 'PassSlip::setOut/$1');

$routes->post('pass-slip/set-return/(:num)', 'PassSlip::setReturn/$1');