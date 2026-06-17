<?php

declare(strict_types=1);

return [
    // Troque para "sqlite" com DB_CONNECTION=sqlite quando quiser usar arquivo .sqlite.
    'default' => env('DB_CONNECTION', 'json'),

    'connections' => [
        'json' => [
            'path' => path_from_base((string) env('DB_JSON_PATH', 'storage/database.json')),
        ],

        'sqlite' => [
            'path' => path_from_base((string) env('DB_SQLITE_PATH', 'storage/database.sqlite')),
        ],
    ],
];
