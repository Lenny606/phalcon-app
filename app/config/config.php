<?php

use Phalcon\Config\Config;

return new Config([
    'app' => [
        'env'      => $_ENV['APP_ENV'] ?? 'local',
        'debug'    => ($_ENV['APP_DEBUG'] ?? 'true') === 'true',
        'url'      => $_ENV['APP_URL'] ?? 'http://localhost:8080',
        'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',
        'baseUri'  => '/',
    ],
    'database' => [
        'adapter'  => 'mysql',
        'host'     => $_ENV['DB_HOST'] ?? 'mysql',
        'username' => $_ENV['DB_USER'] ?? 'app',
        'password' => $_ENV['DB_PASSWORD'] ?? 'secret',
        'dbname'   => $_ENV['DB_NAME'] ?? 'app',
        'port'     => (int)($_ENV['DB_PORT'] ?? 3306),
        'options'  => [
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
        ],
    ],
    'redis' => [
        'host' => $_ENV['REDIS_HOST'] ?? 'redis',
        'port' => (int)($_ENV['REDIS_PORT'] ?? 6379),
        'db'   => (int)($_ENV['REDIS_DB'] ?? 0),
    ],
    'paths' => [
        'storage' => BASE_PATH . '/storage',
        'logs'    => BASE_PATH . '/storage/logs',
        'cache'   => BASE_PATH . '/storage/cache',
        'views'   => APP_PATH . '/modules/web/views/',
    ],
]);
