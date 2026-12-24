<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

// "@auto" picks the PHP migration level from composer.json ("php": ">=8.5.0").
return new Config()
    ->setRiskyAllowed(true)
    ->setRules([
        '@auto'                => true,
        '@auto:risky'          => true,
        // Not deprecation-related; turns implicit scalar coercion into runtime TypeErrors in this untested codebase.
        'declare_strict_types' => false,
    ])
    ->setFinder(new Finder()->in(__DIR__ . '/src'));
