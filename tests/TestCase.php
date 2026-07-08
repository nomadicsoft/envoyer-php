<?php

namespace Nomadicsoft\Envoyer\Tests;

use Nomadicsoft\Envoyer\EnvoyerServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [EnvoyerServiceProvider::class];
    }
}
