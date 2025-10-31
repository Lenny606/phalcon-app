<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use Phalcon\Di\FactoryDefault;
use Phalcon\Di\Di as DefaultDi;
use Phalcon\Mvc\Application;

// Load environment
$root = dirname(__DIR__);
if (file_exists($root . '/.env')) {
    $dotenv = Dotenv::createImmutable($root);
    $dotenv->safeLoad();
}

// Define constants
!defined('APP_PATH') && define('APP_PATH', $root . '/app');
!defined('BASE_PATH') && define('BASE_PATH', $root);

// Create DI
$di = new FactoryDefault();
\Phalcon\Di\Di::setDefault($di);

// Register services
require APP_PATH . '/config/services.php';

// Create Application and register modules
$app = new Application($di);
$app->registerModules([
    'web' => [
        'className' => App\Modules\Web\Module::class,
        'path'      => APP_PATH . '/modules/web/Module.php',
    ],
    'api' => [
        'className' => App\Modules\Api\Module::class,
        'path'      => APP_PATH . '/modules/api/Module.php',
    ],
]);

return $app;
