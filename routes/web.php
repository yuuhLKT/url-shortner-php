<?php

declare(strict_types=1);

use App\Controllers\URLShortenerController;
use App\Core\Response;
use App\Core\Router;

$router = new Router();

$router->get('/health', fn() => Response::json(['status' => 'ok']));
$router->post('/shorten-url', [URLShortenerController::class, 'create']);
$router->get('/{id}', [URLShortenerController::class, 'redirect']);

return $router;
