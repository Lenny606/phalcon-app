<?php

use Phalcon\Di\DiInterface;
use Phalcon\Mvc\Application;

require dirname(__DIR__) . '/../vendor/autoload.php';

/** @var Application $app */
$app = require dirname(__DIR__) . '/bootstrap.php';

try {
    $response = $app->handle($_SERVER['REQUEST_URI'] ?? '/');
    $response->send();
} catch (Throwable $e) {
    $di = $app->getDI();
    $isDev = ($_ENV['APP_ENV'] ?? 'local') !== 'production';
    $message = $isDev ? ($e->getMessage() . "\n" . $e->getTraceAsString()) : 'Internal Server Error';

    $response = $di->getShared('response');
    $response->setStatusCode(500, 'Internal Server Error')
             ->setContent($message)
             ->send();
}
