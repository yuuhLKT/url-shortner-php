<?php

declare(strict_types=1);

use App\Core\Response;
use App\Database\Database;
use App\Database\Contracts\DatabaseConnection;

if (!function_exists('dd')) {
    function dd(mixed ...$values): never
    {
        echo '<pre>';
        var_dump(...$values);
        echo '</pre>';
        exit;
    }
}

if (!function_exists('response_json')) {
    function response_json(mixed $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        return $value === false ? $default : $value;
    }
}

if (!function_exists('cleanWww')) {
    function cleanWww(string $url): string
    {
        $parts = parse_url($url);

        if (!isset($parts['host']) || !str_starts_with($parts['host'], 'www.')) {
            return $url;
        }

        $host = substr($parts['host'], 4);
        $scheme = isset($parts['scheme']) ? $parts['scheme'] . '://' : '';
        $user = $parts['user'] ?? '';
        $pass = isset($parts['pass']) ? ':' . $parts['pass'] : '';
        $auth = $user !== '' ? $user . $pass . '@' : '';
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = $parts['path'] ?? '';
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return $scheme . $auth . $host . $port . $path . $query . $fragment;
    }
}

if (!function_exists('load_env_file')) {
    function load_env_file(string $path): void
    {
        if (!is_file($path) || !is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);

            if ($key === '' || getenv($key) !== false || isset($_ENV[$key], $_SERVER[$key])) {
                continue;
            }

            $value = trim($value);
            $value = trim($value, "\"'");

            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
            putenv($key . '=' . $value);
        }
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = dirname(__DIR__);

        return $path === '' ? $base : $base . DIRECTORY_SEPARATOR . ltrim($path, '/\\');
    }
}

if (!function_exists('path_from_base')) {
    function path_from_base(string $path): string
    {
        if ($path === '') {
            return base_path();
        }

        $isWindowsAbsolutePath = strlen($path) >= 3
            && ctype_alpha($path[0])
            && $path[1] === ':'
            && ($path[2] === '/' || $path[2] === '\\');

        if ($isWindowsAbsolutePath || str_starts_with($path, '/') || str_starts_with($path, '\\')) {
            return $path;
        }

        return base_path($path);
    }
}

if (!function_exists('db')) {
    function db(?string $connection = null): DatabaseConnection
    {
        return Database::connection($connection);
    }
}
