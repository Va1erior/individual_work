<?php
/** Настройки PostgreSQL (секреты можно указать в config.local.php). */
return array_replace([
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '5432',
    'dbname' => getenv('DB_NAME') ?: 'autodrive',
    'user' => getenv('DB_USER') ?: 'postgres',
    'password' => getenv('DB_PASSWORD') ?: '',
], is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : []);
