<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'LoginController::index');
$routes->get('/login', 'LoginController::index');
$routes->post('/login', 'LoginController::authenticate');
$routes->get('/organization-hierarchy', 'OrganizationHierarchyController::index');
$routes->get('/organization-hierarchy/children', 'OrganizationHierarchyController::loadChildren');
$routes->get('/logout', 'LoginController::logout');
