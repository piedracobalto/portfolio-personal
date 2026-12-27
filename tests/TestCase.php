<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    /**
     * @var list<string>
     */
    protected array $connectionsToTransact = ['core', 'music', 'dev', 'politics'];

    protected static bool $databasesMigrated = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (! static::$databasesMigrated) {
            $this->migrateTestDatabases();
            static::$databasesMigrated = true;
        }

        foreach ($this->connectionsToTransact as $connection) {
            DB::connection($connection)->beginTransaction();
        }

        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        foreach ($this->connectionsToTransact as $connection) {
            $db = DB::connection($connection);

            while ($db->transactionLevel() > 0) {
                $db->rollBack();
            }
        }

        parent::tearDown();
    }

    protected function migrateTestDatabases(): void
    {
        $this->artisan('migrate:fresh', [
            '--database' => 'core',
            '--path' => 'database/migrations/core',
            '--force' => true,
        ])->assertSuccessful();

        foreach (['music', 'dev', 'politics'] as $connection) {
            $this->artisan('migrate:fresh', [
                '--database' => $connection,
                '--path' => 'database/migrations/business',
                '--force' => true,
            ])->assertSuccessful();
        }

        $this->artisan('migrate', [
            '--database' => 'politics',
            '--path' => 'database/migrations/politics',
            '--force' => true,
        ])->assertSuccessful();
    }
}
