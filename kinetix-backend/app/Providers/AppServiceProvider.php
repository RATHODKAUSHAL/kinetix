<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDatabaseSafety();
    }

    /**
     * Fail loudly on risky Eloquent and database usage.
     *
     * Outside production, Eloquent throws on lazy loading (N+1 queries), on assigning attributes that are not
     * fillable, and on reading attributes that were not selected. In production, commands such as
     * `migrate:fresh`, `migrate:reset` and `db:wipe` refuse to run.
     */
    private function configureDatabaseSafety(): void
    {
        $isProduction = $this->app->isProduction();

        Model::shouldBeStrict(! $isProduction);

        DB::prohibitDestructiveCommands($isProduction);
    }
}
