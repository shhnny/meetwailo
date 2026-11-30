<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',
        'https://wailo.vercel.app',
        'https://localhost',
    ],

    'allowed_origins_patterns' => [
        '#^https://wailo-[a-z0-9-]+-shhnny\.vercel\.app$#',
    ],
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
