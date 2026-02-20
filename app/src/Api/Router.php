<?php
declare(strict_types=1);

namespace App\Api;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][] = ['path' => $path, 'handler' => $handler];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // on enlève /api du début
        $uri = preg_replace('#^/api#', '', $uri);
        $uri = rtrim($uri, '/') ?: '/';

        if (!isset($this->routes[$method])) {
            $this->notFound();
            return;
        }

        foreach ($this->routes[$method] as $route) {
            $pattern = $this->toRegex($route['path']);

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // enlève le match complet
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        $this->notFound();
    }

    private function toRegex(string $path): string
    {
        $path = rtrim($path, '/') ?: '/';
        // {id} => nombre
        $regex = preg_replace('#\{id\}#', '([0-9]+)', $path);
        return '#^' . $regex . '$#';
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo json_encode(['error' => 'Not Found'], JSON_UNESCAPED_UNICODE);
    }
    public function post(string $path, callable $handler): void
{
    $this->routes['POST'][] = ['path' => $path, 'handler' => $handler];
}
    public function put(string $path, callable $handler): void
{
    $this->routes['PUT'][] = ['path' => $path, 'handler' => $handler];
}
}