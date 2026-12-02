<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    public function __construct(
        private array $routes,
        private array $notFoundHandler
    ) {}

    public function dispatch(string $httpMethod, string $requestUri): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $method = strtoupper($httpMethod);
        $handler = $this->routes[$method][$path] ?? $this->notFoundHandler;

        [$target, $action] = $handler;
        $controller = is_object($target) ? $target : new $target();
        $controller->$action();
    }
}