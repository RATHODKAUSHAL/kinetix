<?php

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\RefreshDatabaseAsOwner;

uses(RefreshDatabaseAsOwner::class);

it('runs the application as the restricted kinetix_app role', function (): void {
    $role = DB::selectOne(
        'select current_user as name, rolsuper, rolbypassrls from pg_roles where rolname = current_user'
    );

    expect($role->name)->toBe('kinetix_app')
        ->and($role->rolsuper)->toBeFalse()
        ->and($role->rolbypassrls)->toBeFalse();
});

it('lets the application role read and write tables built by the owner role', function (): void {
    $user = User::factory()->create();

    expect(User::query()->find($user->id))->not->toBeNull();
});

it('does not let the application role change the schema', function (): void {
    DB::statement('create table should_not_exist (id int)');
})->throws(QueryException::class, 'permission denied for schema public');

it('runs migrations as the owner role', function (): void {
    expect(DB::connection('pgsql_migrations')->selectOne('select current_user as name')->name)
        ->toBe('kinetix_owner');
});
