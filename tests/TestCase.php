<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /** Roda antes do RefreshDatabase: com config em cache, os testes usariam o banco do .env. */
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['config']->get('database.default');

        if ($connection !== 'sqlite' || $app['config']->get('database.connections.sqlite.database') !== ':memory:') {
            throw new RuntimeException('Testes só podem rodar em SQLite em memória. Execute "php artisan config:clear".');
        }

        return $app;
    }
}
