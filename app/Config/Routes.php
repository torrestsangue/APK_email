<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// $routes->get('/', 'Home::index');



$routes->group('api', function ($routes) {
    
     // Créer email
    $routes->post('emails', 'Api\EmailController::create');
    
        // Envoyer email
    $routes->post('emails/send/(:num)', 'Api\EmailController::send/$1');
    $routes->post('api/email/create', 'EmailController::create');
});