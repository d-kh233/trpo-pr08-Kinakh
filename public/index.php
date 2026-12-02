<?php

declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Router;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

$homeController = new HomeController(__DIR__ . '/../data/dataset/pages.json');

$productRepository = new ProductRepository(__DIR__ . '/../data/dataset/products.json');
$categoryRepository = new CategoryRepository(__DIR__ . '/../data/dataset/categories.json');
$catalogController = new CatalogController($productRepository, $categoryRepository);

$routes = [
    'GET' => [
        '/' => [$homeController, 'index'],
        '/catalog' => [$catalogController, 'index'],
        '/product' => [$catalogController, 'show'],
        '/about' => [$homeController, 'about'],
        '/missing' => [ErrorController::class, 'notFound'],
    ],
];

$router = new Router($routes, [ErrorController::class, 'notFound']);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');