<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('about', 'Home::about');
$routes->get('projects', 'Home::projects');
$routes->match(['get', 'post'], 'contact', 'Home::contact');
$routes->get('school', 'Home::school');
$routes->get('developers', 'Home::developers');