<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\DTO\URLShortenerDTO;
use App\Services\URLShortenerService;
use App\Support\HttpStatus;

final class URLShortenerController extends Controller
{

    public function __construct(private readonly URLShortenerService $service = new URLShortenerService()) {}

    public function create(Request $request): Response
    {
        $data = $this->validate($request, [
            'url' => 'required|url'
        ]);

        $dto = URLShortenerDTO::fromArray($data);

        $url = $this->service->shorten($dto);

        return $this->ok($url);
    }

    public function redirect(Request $request, array $params): Response
    {
        if ($this->service->isValid($params['id'])) {
            $original_url = $this->service->getOriginalUrl($params['id']);
            header("Location: " . $original_url, true, 302);
            exit;
        }

        return $this->abort(HttpStatus::NOT_FOUND, 'URL original não encontrada ou expirada.');
    }
}
