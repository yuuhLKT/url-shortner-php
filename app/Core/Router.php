<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\HttpStatus;

final class Router
{
    /** @var array<string, array<int, array{path: string, handler: callable|array|string}>> */
    private array $routes = [];

    public function get(string $path, callable|array|string $handler): self
    {
        return $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array|string $handler): self
    {
        return $this->add('POST', $path, $handler);
    }

    public function put(string $path, callable|array|string $handler): self
    {
        return $this->add('PUT', $path, $handler);
    }

    public function patch(string $path, callable|array|string $handler): self
    {
        return $this->add('PATCH', $path, $handler);
    }

    public function delete(string $path, callable|array|string $handler): self
    {
        return $this->add('DELETE', $path, $handler);
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes[$request->method()] ?? [] as $route) {
            $params = $this->match($route['path'], $request->path());

            if ($params === null) {
                continue;
            }

            return $this->runHandler($route['handler'], $request, $params);
        }

        return Response::json(['error' => 'Rota nao encontrada'], HttpStatus::NOT_FOUND);
    }

    private function add(string $method, string $path, callable|array|string $handler): self
    {
        $this->routes[$method][] = [
            'path' => $this->normalizePath($path),
            'handler' => $handler,
        ];

        return $this;
    }

    /** @return array<string, string>|null */
    private function match(string $routePath, string $requestPath): ?array
    {
        $paramNames = [];
        $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function (array $matches) use (&$paramNames): string {
            $paramNames[] = $matches[1];

            return '([^/]+)';
        }, $routePath);

        if ($pattern === null || !preg_match('#^' . $pattern . '$#', $requestPath, $matches)) {
            return null;
        }

        array_shift($matches);

        return array_combine($paramNames, array_map('urldecode', $matches)) ?: [];
    }

    /** @param array<string, string> $params */
    private function runHandler(callable|array|string $handler, Request $request, array $params): Response
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $handler = [new $class(), $method];
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);
            $handler = [new $class(), $method];
        }

        $result = call_user_func($handler, $request, $params);

        if ($result instanceof Response) {
            return $result;
        }

        if (is_array($result)) {
            return Response::json($result);
        }

        return Response::html((string) $result);
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
