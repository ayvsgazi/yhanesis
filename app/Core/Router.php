<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, path: string, controller: string, action: string}> */
    private array $routes = [];

    public function add(string $method, string $path, string $controller, string $action): void
    {
        $method = strtoupper($method);
        $path = $path === '' ? '/' : $path;
        if ($path[0] !== '/') {
            $path = '/' . $path;
        }
        $path = $path !== '/' ? rtrim($path, '/') : $path;

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function dispatch(string $requestUri): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $path = $path !== '/' ? rtrim($path, '/') : $path;

        $basePath = App::basePath();
        if ($basePath !== '') {
            if ($path === $basePath) {
                $path = '/';
            } elseif (str_starts_with($path, $basePath . '/')) {
                $path = substr($path, strlen($basePath));
                $path = $path === '' ? '/' : $path;
            }
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                $controllerClass = 'App\\Controllers\\' . $route['controller'];
                if (!class_exists($controllerClass)) {
                    http_response_code(500);
                    echo 'Controller bulunamadi: ' . htmlspecialchars($controllerClass);
                    return;
                }
                $controller = new $controllerClass();
                $action = $route['action'];
                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    echo 'Action bulunamadi: ' . htmlspecialchars($controllerClass . '::' . $action);
                    return;
                }
                $controller->$action();
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }
}
