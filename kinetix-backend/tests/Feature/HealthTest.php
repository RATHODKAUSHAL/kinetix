<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

it('reports ok when every dependency is reachable', function (): void {
    $this->getJson('/api/health')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.status', 'ok')
        ->assertJsonPath('data.checks.database.status', 'ok')
        ->assertJsonPath('data.checks.redis.status', 'ok')
        ->assertJsonPath('data.checks.queue.status', 'ok')
        ->assertJsonPath('error', null)
        ->assertJsonStructure(['meta' => ['checked_at']]);
});

it('returns 503 when the database is unreachable', function (): void {
    config(['database.connections.pgsql.port' => 1]);
    DB::purge('pgsql');

    $this->getJson('/api/health')
        ->assertStatus(503)
        ->assertJsonPath('success', false)
        ->assertJsonPath('data.status', 'degraded')
        ->assertJsonPath('data.checks.database.status', 'fail')
        ->assertJsonPath('data.checks.redis.status', 'ok')
        ->assertJsonPath('error.code', 'SERVICE_UNAVAILABLE');
});

it('returns 503 when redis is unreachable', function (): void {
    Redis::shouldReceive('connection->ping')->andThrow(new RuntimeException('Connection refused'));

    $this->getJson('/api/health')
        ->assertStatus(503)
        ->assertJsonPath('data.checks.redis.status', 'fail')
        ->assertJsonPath('data.checks.database.status', 'ok');
});

it('hides error details when debug is off', function (): void {
    config(['app.debug' => false]);
    Redis::shouldReceive('connection->ping')->andThrow(new RuntimeException('secret-host:6379 refused'));

    $this->getJson('/api/health')
        ->assertStatus(503)
        ->assertJsonPath('data.checks.redis.error', 'unavailable');
});
