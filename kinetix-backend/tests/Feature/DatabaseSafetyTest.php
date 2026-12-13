<?php

use App\Providers\AppServiceProvider;
use Illuminate\Database\Console\Migrations\FreshCommand;
use Illuminate\Database\Console\WipeCommand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Read the static "prohibited" flag that DB::prohibitDestructiveCommands() sets, without running the command.
 */
function isCommandProhibited(string $command): bool
{
    return (bool) (new ReflectionProperty($command, 'prohibitedFromRunning'))->getValue();
}

function bootAppServiceProviderIn(string $environment): void
{
    app()['env'] = $environment;

    (new AppServiceProvider(app()))->boot();
}

afterEach(function (): void {
    Model::shouldBeStrict();
    DB::prohibitDestructiveCommands(false);
});

it('makes Eloquent strict outside production', function (): void {
    expect(Model::preventsLazyLoading())->toBeTrue()
        ->and(Model::preventsSilentlyDiscardingAttributes())->toBeTrue()
        ->and(Model::preventsAccessingMissingAttributes())->toBeTrue();
});

it('allows destructive database commands outside production', function (): void {
    expect(isCommandProhibited(FreshCommand::class))->toBeFalse()
        ->and(isCommandProhibited(WipeCommand::class))->toBeFalse();
});

it('relaxes Eloquent strictness and blocks destructive commands in production', function (): void {
    bootAppServiceProviderIn('production');

    expect(Model::preventsLazyLoading())->toBeFalse()
        ->and(isCommandProhibited(FreshCommand::class))->toBeTrue()
        ->and(isCommandProhibited(WipeCommand::class))->toBeTrue();
});
