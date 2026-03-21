<?php

use App\Controllers\HomeController;
use App\Controllers\ParentsController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', [HomeController::class, 'index'], ['as' => 'home']);

$routes->group('parents', static function ($routes) {
	$routes->get('/', [ParentsController::class, 'index'], ['as' => 'parents.index']);
	$routes->get('new', [ParentsController::class, 'create'], ['as' => 'parents.create']);
	$routes->post('create', [ParentsController::class, 'store'], ['as' => 'parents.store']);
	$routes->get('show/(:num)', [ParentsController::class, 'show/$1'], ['as' => 'parents.show']);
	$routes->get('edit/(:num)', [ParentsController::class, 'edit/$1'], ['as' => 'parents.edit']);
	$routes->post('update/(:num)', [ParentsController::class, 'update/$1'], ['as' => 'parents.update']);
	$routes->post('delete/(:num)', [ParentsController::class, 'delete/$1'], ['as' => 'parents.delete']);
});
