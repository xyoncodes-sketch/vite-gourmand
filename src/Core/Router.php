<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Minimal HTTP router.
 *
 * Routes are registered per HTTP method with a path pattern that may contain
 * named placeholders like "/menus/{id}". Matched parameters are passed to the
 * handler as an associative array.
 */
final class Router
{
    /** @var array<string, array<int, array{pattern:string, regex:string, params:string[], handler:callable}>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $params = [];
        $regex = preg_replace_callback('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', function ($m) use (&$params) {
            $params[] = $m[1];
            return '([^/]+)';
        }, $path);

        $this->routes[$method][] = [
            'pattern' => $path,
            'regex'   => '#^' . $regex . '$#',
            'params'  => $params,
            'handler' => $handler,
        ];
    }

    /**
     * Dispatch the current request. Returns false if no route matched (404).
     */
    public function dispatch(string $method, string $uri): bool
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rtrim($path, '/') ?: '/';

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                array_shift($matches);
                $args = array_combine($route['params'], $matches) ?: [];
                ($route['handler'])($args);
                return true;
            }
        }
        return false;
    }
}
