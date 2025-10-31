<?php

namespace App\Tests\Api;

use Codeception\Util\HttpCode;

class HealthCest
{
    public function healthcheckWorks(\ApiTester $I): void
    {
        $I->sendGet('/api/v1/health');
        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson(['status' => 'ok']);
    }
}
