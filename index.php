<?php

require __DIR__ . '/vendor/autoload.php';

use Bramus\Router\Router;
use App\Models\Cat;

use App\Controllers\CatsController;

require __DIR__ . '/config/database.php';
$pdo = getConnection();

$catModel = new Cat($pdo);
$catController = new CatsController($catModel);

$router = new Router();

$router->get('/', function() {
    echo "Welcome to the AUF SIA API Platform";
});


$router->mount('/cats', function() use ($router, $catController) {

    $router->get('/', [$catController, 'index']);        // GET /cats
    $router->get('/(\d+)', [$catController, 'show']);   // GET /cats/{id}
    $router->post('/', [$catController, 'store']);      // POST /cats
    $router->put('/(\d+)', [$catController, 'update']); // PUT /cats/{id}
    $router->patch('/(\d+)', [$catController, 'update']); // PATCH /cats/{id}
    $router->delete('/(\d+)', [$catController, 'destroy']); // DELETE /cats/{id}

});

// Run the router
$router->run();
