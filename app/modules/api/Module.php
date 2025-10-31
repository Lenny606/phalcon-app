<?php

namespace App\Modules\Api;

use Phalcon\Di\DiInterface;
use Phalcon\Mvc\ModuleDefinitionInterface;

class Module implements ModuleDefinitionInterface
{
    public function registerAutoloaders(DiInterface $di = null): void
    {
        // Using Composer PSR-4 autoloading
    }

    public function registerServices(DiInterface $di): void
    {
        // API-specific services can be registered here
    }
}
