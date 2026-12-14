<?php
/**
 * Front Controller: punt d'entrada únic de l'aplicació MVC.
 */

session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/Router.php';

use App\Router;

$router = new Router();

// Pàgina principal
$router->addRoute('GET', '/', 'HomeController', 'index');

// Rutes de tasques
$router->addRoute('GET',  '/tasques',             'TaskController', 'index');
$router->addRoute('GET',  '/tasques/create',      'TaskController', 'create');
$router->addRoute('POST', '/tasques',             'TaskController', 'store');
$router->addRoute('GET',  '/tasques/{id}/edit',   'TaskController', 'edit');
$router->addRoute('POST', '/tasques/{id}',        'TaskController', 'update');
$router->addRoute('POST', '/tasques/{id}/delete', 'TaskController', 'delete');

// Processar la petició actual
$router->dispatch();