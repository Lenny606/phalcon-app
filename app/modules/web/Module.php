<?php

namespace App\Modules\Web;

use Phalcon\Di\DiInterface;
use Phalcon\Loader;
use Phalcon\Mvc\ModuleDefinitionInterface;
use Phalcon\Mvc\View;

class Module implements ModuleDefinitionInterface
{
    public function registerAutoloaders(DiInterface $di = null): void
    {
        // No extra autoloaders; using Composer PSR-4
    }

    public function registerServices(DiInterface $di): void
    {
        /** @var View $view */
        $view = $di->getShared('view');
        $view->setViewsDir(\APP_PATH . '/modules/web/views/');
    }
}
