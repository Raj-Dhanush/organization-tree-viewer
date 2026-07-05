<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'LoginController::index');
$routes->get('/login', 'LoginController::index');
$routes->post('/login', 'LoginController::authenticate');
$routes->get('/dashboard', 'DashboardController::index');
$routes->get('/employee-directory', 'EmployeeDirectoryController::index');
$routes->get('/organization-hierarchy', 'OrganizationHierarchyController::index');
$routes->get('/reports', 'ReportsController::index');
$routes->get('/reports/export-pdf', 'ReportsController::exportPdf');
$routes->get('/reports/export-excel', 'ReportsController::exportExcel');
$routes->get('/settings', 'SettingsController::index');
$routes->get('/employee-profile/(:num)', 'EmployeeProfileController::index/$1');
$routes->get('/logout', 'LoginController::logout');
