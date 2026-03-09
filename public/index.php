<?php

// header dasar API
header('Content-Type: application/json; charset=utf-8');

// load config & core
require_once __DIR__ . '/../app/config/config.php';

require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/App.php';

// load controllers
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/VehicleController.php';
require_once __DIR__ . '/../app/controllers/RentalController.php';

// init router
$router = new Router();

// auth
$router->post('/api/login', 'AuthController@apiLogin', false);

// vehicles
$router->get('/api/vehicles', 'VehicleController@apiIndex');
$router->get('/api/vehicles/{id}', 'VehicleController@apiShow');
$router->post('/api/vehicles', 'VehicleController@apiCreate');
$router->put('/api/vehicles/{id}', 'VehicleController@apiUpdate');
$router->delete('/api/vehicles/{id}', 'VehicleController@apiDelete');

// rentals
$router->get('/api/rentals', 'RentalController@apiIndex');
$router->get('/api/rentals/{id}', 'RentalController@apiShow');
$router->post('/api/rentals', 'RentalController@apiCreate');
$router->put('/api/rentals/{id}', 'RentalController@apiUpdate');
$router->delete('/api/rentals/{id}', 'RentalController@apiDelete');

// run app
$app = new App($router);
$app->run();