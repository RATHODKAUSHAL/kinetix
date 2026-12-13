<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Throwable;

/**
 * Readiness probe: reports whether the app can reach everything it needs to serve traffic.
 *
 * `GET /up` (Laravel's built-in route) is the liveness probe and checks nothing external.
 * This endpoint returns 200 only when every dependency is reachable, otherwise 503,
 * so a load balancer can take the instance out of rotation.
 */
final class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->check(static fn () => DB::connection()->select('select 1')),
            'redis' => $this->check(static fn () => Redis::connection()->ping()),
            'queue' => $this->check(static fn () => Queue::connection()->size()),
        ];

        $healthy = collect($checks)->every(static fn (array $check): bool => $check['status'] === 'ok');

        return response()->json([
            'success' => $healthy,
            'data' => [
                'status' => $healthy ? 'ok' : 'degraded',
                'checks' => $checks,
            ],
            'meta' => [
                'checked_at' => now()->utc()->toIso8601ZuluString(),
            ],
            'error' => $healthy ? null : [
                'code' => 'SERVICE_UNAVAILABLE',
                'message' => 'One or more dependencies are unavailable.',
            ],
        ], $healthy ? 200 : 503);
    }

    /**
     * Run one dependency check and time it.
     *
     * @param  callable(): mixed  $probe
     * @return array{status: 'ok'|'fail', latency_ms: float, error?: string}
     */
    private function check(callable $probe): array
    {
        $start = hrtime(true);

        try {
            $probe();
            $result = ['status' => 'ok'];
        } catch (Throwable $e) {
            report($e);

            $result = [
                'status' => 'fail',
                // Never expose connection details (hosts, users) outside local debugging.
                'error' => config('app.debug') ? $e->getMessage() : 'unavailable',
            ];
        }

        return $result + ['latency_ms' => round((hrtime(true) - $start) / 1e6, 2)];
    }
}
