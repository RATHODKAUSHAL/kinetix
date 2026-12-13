<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php74\Rector\Closure\ClosureToArrowFunctionRector;

/*
 * Rector: automated refactoring and upgrades.
 *
 *   composer refactor        apply the changes
 *   composer refactor:check  show what would change, fail if anything would (used by `composer check` / CI)
 *
 * Run Pint after Rector (`composer format`): Rector fixes code, Pint fixes style.
 */
return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap/app.php',
        __DIR__.'/bootstrap/providers.php',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withCache(__DIR__.'/storage/framework/cache/rector')
    // Language upgrades up to the PHP version in composer.json ("php": "^8.3").
    ->withPhpSets()
    // Framework upgrade rules matching the installed Laravel version (rector-laravel).
    ->withComposerBased(laravel: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        earlyReturn: true,
        laravelCodeQuality: true,
        laravelCollection: true,
        laravelTypeDeclarations: true,
    )
    ->withImportNames(importShortClasses: false, removeUnusedImports: true)
    ->withSkip([
        // Pest binds `$this` into expect()->extend() callbacks; keep them as regular closures.
        ClosureToArrowFunctionRector::class => [__DIR__.'/tests/Pest.php'],
    ]);
