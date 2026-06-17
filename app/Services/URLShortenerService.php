<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\URLShortenerDTO;
use App\Helpers\DateHelper;
use App\Repositories\URLShortenerRepository;
use Exception;
use Random\Randomizer;

class URLShortenerService
{
    private const EXPIRATION_TIME = 60 * 60; // 1 HORA
    private const MIN_LENGHT = 5;
    private const MAX_LENGHT = 10;

    public function __construct(private readonly URLShortenerRepository $repository = new URLShortenerRepository()) {}

    private function create(URLShortenerDTO $dto): array
    {
        $data = $dto->toArray();
        $data['url'] = cleanWww($data['url']);

        $url = $this->repository->findOne('url', $data['url']);

        if (!$url) {
            do {
                $code = $this->generateRandomCode();
            } while ($this->repository->exists('shortened_url_code', $code));

            $data['shortened_url_code'] = $code;
            $data['created_at'] = DateHelper::now();

            $url = $this->repository->insert($data);
        }
        return $url;
    }

    public function shorten(URLShortenerDTO $dto): array
    {
        $url = $this->create($dto);

        $shortened_url = new URLShortenerDTO($this->getHostUrl() . $url['shortened_url_code'])->toArray();

        return $shortened_url;
    }

    private function generateRandomCode(): string
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomizer = new Randomizer();

        $randomLength = $randomizer->getInt(self::MIN_LENGHT, self::MAX_LENGHT);

        $randomString = $randomizer->getBytesFromString($characters, $randomLength);

        return $randomString;
    }

    private function getHostUrl(): string
    {
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
        $base_url = $protocol . $_SERVER['HTTP_HOST'];
        return  $base_url . "/";
    }

    public function isValid(string $code): bool
    {
        $raw_url = $this->repository->findOne('shortened_url_code', $code);

        if (!$raw_url) {
            return false;
        }

        $created_at = $raw_url['created_at'];

        $now = DateHelper::now();
        $elapsed_time = DateHelper::toSeconds($now) - DateHelper::toSeconds($created_at);

        if ($elapsed_time > self::EXPIRATION_TIME) {
            return false;
        }

        return true;
    }

    public function getOriginalUrl(string $code): string
    {
        $raw_url = $this->repository->findOne('shortened_url_code', $code);

        $original_url = $raw_url['url'];

        if (!$original_url) {
            throw new Exception("URL não encontrada ou expirada.");
        }

        return $original_url;
    }
}
