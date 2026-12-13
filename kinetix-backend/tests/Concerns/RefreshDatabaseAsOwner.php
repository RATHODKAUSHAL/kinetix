<?php

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Use this instead of RefreshDatabase in every test that touches the database.
 *
 * The schema is built as the owner role (`pgsql_migrations` → `kinetix_owner`), while the test itself runs
 * on the default `pgsql` connection as `kinetix_app`, exactly like production, so grants and Row-Level
 * Security are exercised. Plain RefreshDatabase would try to migrate as `kinetix_app` and fail with
 * "permission denied for schema public".
 */
trait RefreshDatabaseAsOwner
{
    use RefreshDatabase {
        migrateFreshUsing as laravelMigrateFreshUsing;
    }

    /**
     * @return array<string, mixed>
     */
    protected function migrateFreshUsing(): array
    {
        return [
            ...$this->laravelMigrateFreshUsing(),
            '--database' => 'pgsql_migrations',
        ];
    }
}
