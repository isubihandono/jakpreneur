<?php

return [
    'oracle' => [
        'driver'         => 'oracle',
        'tns'            => env('DB_TNS', ''),
        'host'           => env('DB_HOST', ''),
        'port'           => env('DB_PORT', '1521'),
        'database'       => env('DB_DATABASE', ''),
        'service_name'   => env('DB_SERVICE_NAME', ''),
        'username'       => env('DB_USERNAME', ''),
        'password'       => env('DB_PASSWORD', ''),
        'charset'        => env('DB_CHARSET', 'AL32UTF8'),
        'prefix'         => env('DB_PREFIX', ''),
        'prefix_schema'  => env('DB_SCHEMA_PREFIX', ''),
        'edition'        => env('DB_EDITION', 'ora$base'),
        'server_version' => env('DB_SERVER_VERSION', '11g'),
    ],
    'oracle_replica' => [
        'driver'         => 'oracle',
        'tns'            => env('DB_TNS_REPLICA', ''),
        'host'           => env('DB_HOST_REPLICA', ''),
        'port'           => env('DB_PORT_REPLICA', '1521'),
        'database'       => env('DB_DATABASE_REPLICA', ''),
        'service_name'   => env('DB_SERVICE_NAME_REPLICA', ''),
        'username'       => env('DB_USERNAME_REPLICA', ''),
        'password'       => env('DB_PASSWORD_REPLICA', ''),
        'charset'        => env('DB_CHARSET_REPLICA', 'AL32UTF8'),
        'prefix'         => env('DB_PREFIX_REPLICA', ''),
        'prefix_schema'  => env('DB_SCHEMA_PREFIX_REPLICA', ''),
        'edition'        => env('DB_EDITION_REPLICA', 'ora$base'),
        'server_version' => env('DB_SERVER_VERSION_REPLICA', '11g'),
    ],
];
