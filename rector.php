<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector;
use RectorLaravel\Set\LaravelSetList;

/*
 * Rector handles structural upgrades and refactors; Pint owns formatting.
 * Run Rector first and Pint second (`composer lint` does both), and keep
 * Rector's codingStyle set and name importing off, since those overlap
 * with Pint and the two would undo each other's changes.
 */
return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap/app.php',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    // PHP version upgrades, matching composer.json's "php" constraint.
    ->withPhpSets()
    // Laravel and Pest upgrade rules for the installed versions.
    ->withComposerBased(laravel: true, pest: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
    )
    ->withSets([
        LaravelSetList::LARAVEL_CODE_QUALITY,
    ])
    ->withSkip([
        // Laravel's framework, skeleton and stubs don't declare strict types.
        SafeDeclareStrictTypesRector::class,
    ]);
