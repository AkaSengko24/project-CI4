<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('tambahdata', 'BukuController::tambahdata');
$routes->post('tambahdata', 'BukuController::tambahdata');
$routes->post('tambahdata', 'App\Controllers\BukuController::tambahdata');



?>

