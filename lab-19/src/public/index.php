<?php
require_once dirname(__DIR__) . '/app/core/Model.php';
require_once dirname(__DIR__) . '/app/core/Controller.php';
require_once dirname(__DIR__) . '/app/core/Router.php';
require_once dirname(__DIR__) . '/app/models/Category.php';
require_once dirname(__DIR__) . '/app/models/Ad.php';
require_once dirname(__DIR__) . '/app/models/User.php';
require_once dirname(__DIR__) . '/app/controllers/CategoryController.php';
require_once dirname(__DIR__) . '/app/controllers/AdController.php';
require_once dirname(__DIR__) . '/app/controllers/UserController.php';
$pdo = require dirname(__DIR__) . '/app/config/database.php';

session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
header('Content-Type: text/html; charset=UTF-8');

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $resource, string $action = 'index', ?int $id = null): string
{
    $path = '/' . $resource;
    if ($action === 'create') {
        $path .= '/create';
    } elseif ($id !== null) {
        $path .= '/' . $id;
        if ($action !== 'show') {
            $path .= '/' . $action;
        }
    }
    return 'index.php?' . http_build_query(['route' => $path]);
}

$categories = new CategoryController($pdo);
$ads = new AdController($pdo);
$users = new UserController($pdo);
$router = new Router();
$router->addRoute('GET', '/', [$categories, 'index']);
$router->addRoute('GET', '/categories', [$categories, 'index']);
$router->addRoute('GET', '/categories/create', [$categories, 'create']);
$router->addRoute('GET', '/categories/{id}', [$categories, 'show']);
$router->addRoute('GET', '/categories/{id}/edit', [$categories, 'edit']);
$router->addRoute('POST', '/categories', [$categories, 'store']);
$router->addRoute('POST', '/categories/{id}/update', [$categories, 'update']);
$router->addRoute('POST', '/categories/{id}/delete', [$categories, 'delete']);
$router->addRoute('GET', '/ads', [$ads, 'index']);
$router->addRoute('GET', '/ads/{id}', [$ads, 'show']);
$router->addRoute('GET', '/users', [$users, 'index']);
$router->addRoute('GET', '/users/{id}', [$users, 'show']);

// Шлях передається явно: приклад працює без налаштування rewrite.
$path = $_GET['route'] ?? '/';
if (!is_string($path)) {
    http_response_code(404);
    exit('Некоректний шлях.');
}
$router->handleRequest($_SERVER['REQUEST_METHOD'], $path);
