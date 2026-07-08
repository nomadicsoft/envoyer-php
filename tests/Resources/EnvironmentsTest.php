<?php

namespace Nomadicsoft\Envoyer\Tests\Resources;

use Illuminate\Support\Facades\Http;
use Nomadicsoft\Envoyer\Envoyer;
use Nomadicsoft\Envoyer\Tests\TestCase;

class EnvironmentsTest extends TestCase
{
    public function test_gets_environment_with_key_in_body(): void
    {
        Http::fake([
            'https://envoyer.io/api/projects/5/environment' => Http::response([
                'environment' => "APP_NAME=Laravel\nAPP_DEBUG=true\n",
            ]),
        ]);

        $response = Envoyer::make('token')->environments()->on(5)->get('secret-key');

        $this->assertStringContainsString('APP_NAME=Laravel', $response['environment']);
    }

    public function test_updates_environment(): void
    {
        Http::fake([
            'https://envoyer.io/api/projects/5/environment' => Http::response(['environment' => 'ok']),
        ]);

        Envoyer::make('token')->environments()->on(5)->update('secret-key', "APP_DEBUG=false\n", [4, 7]);

        Http::assertSent(function ($request) {
            return $request->method() === 'PUT'
                && $request->url() === 'https://envoyer.io/api/projects/5/environment'
                && $request['key'] === 'secret-key'
                && $request['contents'] === "APP_DEBUG=false\n"
                && $request['servers'] === [4, 7];
        });
    }
}
