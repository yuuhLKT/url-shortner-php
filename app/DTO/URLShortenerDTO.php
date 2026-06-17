<?php

namespace App\DTO;

final readonly class URLShortenerDTO extends BaseDTO
{
    public function __construct(
        public string $url
    ) {}
}
