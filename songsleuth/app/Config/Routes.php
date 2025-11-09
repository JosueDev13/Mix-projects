<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::Principal_Page');
$routes->get('/Artists', 'PhotografyController::Page_Photos');
$routes->get('/Artist', 'ArtistController::Page_Artists');
$routes->post('/create_artista','ArtistController::create');
$routes->post('/update_artista','ArtistController::update');
$routes->post('/delete_artista','ArtistController::delete');
$routes->get('/read_artista','ArtistController::read');