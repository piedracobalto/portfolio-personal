<?php

$pgsql = static fn (string $database): array => [
    'driver' => 'pgsql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '5432'),
    'database' => $database,
    'username' => env('DB_USERNAME', 'sail'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => env('DB_CHARSET', 'utf8'),
    'prefix' => '',
    'prefix_indexes' => true,
    'search_path' => 'public',
    'sslmode' => env('DB_SSLMODE', 'prefer'),
];

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection
    |--------------------------------------------------------------------------
    | `core` guarda solo lo transversal (auth, sistema, settings, contacto).
    | Cada negocio (music, dev, politics) tiene su propia base PostgreSQL.
    */

    'default' => env('DB_CONNECTION', 'core'),

    'connections' => [

        'core' => $pgsql(env('DB_CORE_DATABASE', 'portfolio_core')),

        'music' => $pgsql(env('DB_MUSIC_DATABASE', 'portfolio_music')),

        'dev' => $pgsql(env('DB_DEV_DATABASE', 'portfolio_dev')),

        'politics' => $pgsql(env('DB_POLITICS_DATABASE', 'portfolio_politics')),

    ],

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

];
