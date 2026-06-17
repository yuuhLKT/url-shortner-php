<?php

declare(strict_types=1);

namespace App\Database\Contracts;

interface DatabaseConnection
{
    public function name(): string;

    public function table(string $name): Table;
}
