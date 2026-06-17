<?php

declare(strict_types=1);

namespace App\Database\Drivers\Json;

use App\Database\Contracts\DatabaseConnection;
use App\Database\Contracts\Table;
use RuntimeException;

final class JsonConnection implements DatabaseConnection
{
    public function __construct(private readonly string $path)
    {
        $directory = dirname($this->path);

        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new RuntimeException("Nao foi possivel criar a pasta [{$directory}].");
        }

        if (!is_file($this->path)) {
            file_put_contents($this->path, '{}');
        }
    }

    public function name(): string
    {
        return 'json';
    }

    public function table(string $name): Table
    {
        return new JsonTable($this, $name);
    }

    /** @return array<string, array<int, array<string, mixed>>> */
    public function read(): array
    {
        $content = file_get_contents($this->path);
        $data = json_decode($content === false ? '{}' : $content, true);

        return is_array($data) ? $data : [];
    }

    /** @param array<string, array<int, array<string, mixed>>> $data */
    public function write(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false || file_put_contents($this->path, $json) === false) {
            throw new RuntimeException("Nao foi possivel salvar o banco JSON [{$this->path}].");
        }
    }
}
