<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $database = $app['config']->get('database.connections.sqlite');
        if ($app['config']->get('database.default') !== 'sqlite'
            || ($database['database'] ?? null) !== ':memory:'
            || ! in_array($database['url'] ?? null, [null, ''], true)) {
            throw new \RuntimeException('Tests require an isolated in-memory SQLite database.');
        }

        return $app;
    }
}
