<?php

namespace Nomadicsoft\Envoyer\Tests\Resources;

use Illuminate\Support\Facades\Http;
use Nomadicsoft\Envoyer\Envoyer;
use Nomadicsoft\Envoyer\Tests\TestCase;

class DeploymentsTest extends TestCase
{
    public function test_deploys_from_branch(): void
    {
        Http::fake([
            'https://envoyer.io/api/projects/3/deployments' => Http::response(['deployment' => ['id' => 99]]),
        ]);

        $response = Envoyer::make('token')->deployments()->on(3)->deploy([
            'from' => 'branch',
            'branch' => 'main',
        ]);

        $this->assertSame(99, $response['deployment']['id']);
    }
}
