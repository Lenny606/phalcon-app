<?php

use Phalcon\Mvc\Router;
use Phalcon\Mvc\Router\Group as RouterGroup;
use Phalcon\Di\Di as DefaultDi;

$di = DefaultDi::getDefault();

$di->setShared('router', function () {
    $router = new Router(false);
    $router->setDefaultModule('web');
    $router->removeExtraSlashes(true);
    $router->setUriSource(Router::URI_SOURCE_SERVER_REQUEST_URI);

    // Web routes
    $router->add('/', [
        'module'     => 'web',
        'controller' => 'index',
        'action'     => 'index',
    ])->setName('home');

    // API v1 routes
    $apiV1 = new RouterGroup([
        'module'     => 'api',
        'namespace'  => 'App\\Modules\\Api\\Controllers\\V1',
    ]);
    $apiV1->setPrefix('/api/v1');

    $apiV1->addGet('/health', [
        'controller' => 'health',
        'action'     => 'index',
    ])->setName('api.v1.health');

    $router->mount($apiV1);

    return $router;
});
