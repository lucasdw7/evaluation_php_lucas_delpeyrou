<?php

//Import de l'autoloader
include __DIR__ . "/../vendor/autoload.php";
//Chargement des variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable("../");
$dotenv->load();

/** Import des classes */
use App\Controller\BookController;
use App\Controller\CategoryController;
use App\Controller\SecurityController;

/** Bloc Router */

use Mithridatem\Routing\Route;
use Mithridatem\Routing\Router;
use Mithridatem\Routing\Exception\RouterException;
use Mithridatem\Routing\Auth\ArrayGrantChecker;

//instance du router
$router = new Router();
$router->setGrantChecker(new ArrayGrantChecker($_SESSION["grants"] ?? ["ROLE_PUBLIC"]));

/** Ajouter les routes */
$router->map(Route::controller('GET', '/', SecurityController::class, 'index'));
$router->map(Route::controller('GET', '/register', SecurityController::class, 'register'));
$router->map(Route::controller('POST', '/register', SecurityController::class, 'register'));
$router->map(Route::controller('GET', '/login', SecurityController::class, 'login'));
$router->map(Route::controller('POST', '/login', SecurityController::class, 'login'));
$router->map(Route::controller('GET', '/logout', SecurityController::class, 'logout'));
$router->map(Route::controller('GET', '/book', SecurityController::class, 'book'));
$router->map(Route::controller('POST', '/book', SecurityController::class, 'book'));

try {
    $router->dispatch();
} catch (RouterException $e) {
    if ( $e->getCode() == 404) {
        $errorController->error404();
    }
    if ($e->getCode() == 403) {
        $errorController->error403();
    }
}


