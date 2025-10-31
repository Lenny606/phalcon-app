<?php

use Phalcon\Config\Config;
use Phalcon\Di\DiInterface;
use Phalcon\Di\FactoryDefault;
use Phalcon\Http\Response; 
use Phalcon\Logger; 
use Phalcon\Logger\Adapter\Stream as StreamAdapter; 
use Phalcon\Logger\LoggerFactory;
use Phalcon\Mvc\Url as UrlResolver;
use Phalcon\Mvc\View; 
use Phalcon\Mvc\View\Engine\Volt as VoltEngine; 
use Phalcon\Db\Adapter\Pdo\Mysql as DbAdapter; 
use Phalcon\Support\Helper\Str\Random;

/** @var FactoryDefault $di */
$di = $di ?? new FactoryDefault();

$config = require APP_PATH . '/config/config.php';

$di->setShared('config', function () use ($config) {
    return $config;
});

$di->setShared('url', function () use ($config) {
    $url = new UrlResolver();
    $url->setBaseUri($config->path('app.baseUri'));
    return $url;
});

$di->setShared('view', function () use ($config) {
    $view = new View();
    $view->setViewsDir($config->path('paths.views'));

    $view->registerEngines([
        '.volt' => function (View $view) use ($config) {
            $volt = new VoltEngine($view, $this);
            $volt->setOptions([
                'path' => $config->path('paths.cache') . '/volt/',
                'separator' => '_',
                'always' => (bool)$config->path('app.debug'),
            ]);
            return $volt;
        },
    ]);

    return $view;
});

$di->setShared('db', function () use ($config) {
    $params = [
        'host'     => $config->path('database.host'),
        'username' => $config->path('database.username'),
        'password' => $config->path('database.password'),
        'dbname'   => $config->path('database.dbname'),
        'port'     => $config->path('database.port'),
        'options'  => $config->path('database.options')->toArray(),
        'charset'  => 'utf8mb4',
    ];

    return new DbAdapter($params);
});

$di->setShared('logger', function () use ($config) {
    $file = rtrim($config->path('paths.logs'), '/') . '/app.log';
    @mkdir(dirname($file), 0777, true);
    $adapter = new StreamAdapter($file);
    return new Logger('app', ['main' => $adapter]);
});

$di->setShared('response', function () {
    return new Response();
});

// Simple Redis via ext-redis
$di->setShared('redis', function () use ($config) {
    $redis = new Redis();
    $redis->connect($config->path('redis.host'), (int)$config->path('redis.port'));
    $redis->select((int)$config->path('redis.db'));
    return $redis;
});

// Register routes
require APP_PATH . '/config/routes.php';
