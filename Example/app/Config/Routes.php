<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/Home', 'PrimaryPage::PrimaryP');
$routes->get('/Models', 'ModelsPage::ModelsP');