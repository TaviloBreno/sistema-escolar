<?php

use App\Controllers\HomeController;
use App\Controllers\ParentsController;
use App\Controllers\StudentsController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', [HomeController::class, 'index'], ['as' => 'home']);

$routes->group('parents', static function ($routes) {
	$routes->get('/', [ParentsController::class, 'index'], ['as' => 'parents.index']);
	$routes->get('new', [ParentsController::class, 'create'], ['as' => 'parents.create']);
	$routes->post('create', [ParentsController::class, 'store'], ['as' => 'parents.store']);
	$routes->get('show/(:num)', [ParentsController::class, 'show'], ['as' => 'parents.show']);
	$routes->get('edit/(:num)', [ParentsController::class, 'edit'], ['as' => 'parents.edit']);
	$routes->post('update/(:num)', [ParentsController::class, 'update'], ['as' => 'parents.update']);
	$routes->post('delete/(:num)', [ParentsController::class, 'delete'], ['as' => 'parents.delete']);
});

$routes->group('students', static function ($routes) {
	$routes->get('/', [StudentsController::class, 'index'], ['as' => 'students.index']);
	$routes->get('new', [StudentsController::class, 'create'], ['as' => 'students.create']);
	$routes->post('create', [StudentsController::class, 'store'], ['as' => 'students.store']);
	$routes->get('edit/(:num)', [StudentsController::class, 'edit'], ['as' => 'students.edit']);
	$routes->post('update/(:num)', [StudentsController::class, 'update'], ['as' => 'students.update']);
	$routes->post('delete/(:num)', [StudentsController::class, 'delete'], ['as' => 'students.delete']);
	$routes->get('search-parent', [StudentsController::class, 'searchParent'], ['as' => 'students.searchParent']);
});
