<?php

declare(strict_types=1);

namespace App\Repositories;

final class URLShortenerRepository extends BaseRepository
{
    protected string $table = 'urls';
}
