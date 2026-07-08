<?php

namespace Nomadicsoft\Envoyer\Tests\Resources;

use Illuminate\Support\Facades\Http;
use Nomadicsoft\Envoyer\Envoyer;
use Nomadicsoft\Envoyer\Tests\TestCase;

class HeartbeatsTest extends TestCase
{
    public function test_lists_heartbeats(): void
    {
        Http::fake([
            'https://envoyer.io/api/projects/2/heartbeats' => Http::response([
                'heartbeats' => [['id' => 4, 'name' => 'Cron']],
            ]),
        ]);

        $response = Envoyer::make('token')->heartbeats()->on(2)->all();

        $this->assertSame('Cron', $response['heartbeats'][0]['name']);
    }
}
