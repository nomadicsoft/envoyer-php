<?php

namespace Nomadicsoft\Envoyer\Tests\Resources;

use Illuminate\Support\Facades\Http;
use Nomadicsoft\Envoyer\Envoyer;
use Nomadicsoft\Envoyer\Exceptions\EnvoyerException;
use Nomadicsoft\Envoyer\Tests\TestCase;

class ProjectsTest extends TestCase
{
    public function test_lists_projects(): void
    {
        Http::fake([
            'https://envoyer.io/api/projects' => Http::response(['projects' => [['id' => 1, 'name' => 'Laravel']]]),
        ]);

        $response = Envoyer::make('token')->projects()->all();

        $this->assertSame('Laravel', $response['projects'][0]['name']);
        Http::assertSent(function ($request) {
            return $request->url() === 'https://envoyer.io/api/projects'
                && $request->hasHeader('Authorization', 'Bearer token');
        });
    }

    public function test_throws_on_api_error(): void
    {
        Http::fake([
            'https://envoyer.io/api/projects' => Http::response(['message' => 'Unauthorized'], 401),
        ]);

        $this->expectException(EnvoyerException::class);
        $this->expectExceptionMessage('Unauthorized');

        Envoyer::make('bad-token')->projects()->all();
    }
}
