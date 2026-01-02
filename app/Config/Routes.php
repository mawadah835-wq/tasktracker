<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Home::index');

// Auth routes (guest only)
$routes->group('', ['filter' => 'guest'], function ($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
});

// Logout
$routes->get('logout', 'AuthController::logout');

// Protected routes (auth required)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::store');
    $routes->put('categories/(:num)', 'CategoryController::update/$1');
    $routes->delete('categories/(:num)', 'CategoryController::delete/$1');

    // Statuses
    $routes->get('statuses', 'StatusController::index');
    $routes->post('statuses', 'StatusController::store');
    $routes->put('statuses/(:num)', 'StatusController::update/$1');
    $routes->delete('statuses/(:num)', 'StatusController::delete/$1');
    $routes->post('statuses/reorder', 'StatusController::reorder');
    $routes->put('statuses/(:num)/default', 'StatusController::setDefault/$1');

    // Tasks
    $routes->get('tasks', 'TaskController::index');
    $routes->get('tasks/kanban', 'TaskController::kanban');
    $routes->get('tasks/list', 'TaskController::list');
    $routes->get('tasks/table', 'TaskController::table');
    $routes->post('tasks', 'TaskController::store');
    $routes->get('tasks/(:num)', 'TaskController::show/$1');
    $routes->put('tasks/(:num)', 'TaskController::update/$1');
    $routes->delete('tasks/(:num)', 'TaskController::delete/$1');
    $routes->put('tasks/(:num)/status', 'TaskController::updateStatus/$1');
    $routes->put('tasks/(:num)/position', 'TaskController::updatePosition/$1');
    $routes->post('tasks/reorder', 'TaskController::reorder');

    // Reports
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export/pdf', 'ReportController::exportPdf');
    $routes->get('reports/export/excel', 'ReportController::exportExcel');

    // Activity Logs
    $routes->get('activities', 'ActivityController::index');
});
