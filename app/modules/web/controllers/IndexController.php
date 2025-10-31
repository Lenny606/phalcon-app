<?php

namespace App\Modules\Web\Controllers;

use Phalcon\Mvc\Controller;

class IndexController extends Controller
{
    public function indexAction(): void
    {
        $this->view->setVar('title', 'Phalcon Skeleton');
        $this->view->setVar('content', 'Your Phalcon 6 app is running!');
    }
}
