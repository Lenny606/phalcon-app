<?php

namespace App\Modules\Api\Controllers\V1;

use Phalcon\Mvc\Controller;

class HealthController extends Controller
{
    public function indexAction(): void
    {
        $payload = [
            'status' => 'ok',
            'time' => gmdate('c'),
            'app' => 'phalcon-skeleton',
            'version' => '1.0.0'
        ];

        $this->response->setJsonContent($payload)->send();
    }
}
