<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\Contracts\DatabaseConnection;
use App\Database\Contracts\Table;
use App\Database\Database;
use InvalidArgumentException;

abstract class BaseRepository
{
    protected string $table = '';

    private ?Table $tableInstance = null;

    public function __construct(private readonly ?DatabaseConnection $connection = null)
    {
        if ($this->table === '') {
            throw new InvalidArgumentException('Defina a propriedade $table no repository.');
        }
    }

    /** @return array<int, array<string, mixed>> */
    public function findAll(): array
    {
        return $this->getTable()->all();
    }

    /** @return array<string, mixed>|null */
    public function find(int|string $id): ?array
    {
        return $this->getTable()->find($id);
    }

    /** @return array<string, mixed>|null */
    public function findOne(string $field, mixed $value): ?array
    {
        return $this->where($field, $value)[0] ?? null;
    }

    /** @param array<string, mixed> $data */
    public function insert(array $data): array
    {
        return $this->getTable()->insert($data);
    }

    /** @param array<string, mixed> $data */
    public function update(int|string $id, array $data): ?array
    {
        return $this->getTable()->update($id, $data);
    }

    public function delete(int|string $id): bool
    {
        return $this->getTable()->delete($id);
    }

    /** @return array<int, array<string, mixed>> */
    public function where(string $field, mixed $value): array
    {
        return $this->getTable()->where($field, $value);
    }

    public function exists(string $field, mixed $value): bool
    {
        return $this->findOne($field, $value) !== null;
    }

    protected function getTable(): Table
    {
        return $this->tableInstance ??= ($this->connection ?? Database::connection())->table($this->table);
    }
}
