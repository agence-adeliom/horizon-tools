<?php

declare(strict_types=1);

/*
 * Lance les tests unitaires (tests/unit/*.php) sans WordPress ni dépendances Composer : seules les classes
 * autonomes de src/ y sont testées (libellés des post-types, par exemple). Les contrôles qui ont besoin de
 * WordPress, d'ACF ou d'Acorn restent dans tests/integration, lancés depuis un projet Horizon.
 *
 * Usage : php tests/run.php
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'Adeliom\\HorizonTools\\';

    if (str_starts_with($class, $prefix)) {
        $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

        if (is_file($file)) {
            require $file;
        }
    }
});

require __DIR__ . '/integration/bootstrap.php';

foreach (glob(__DIR__ . '/unit/*.php') ?: [] as $file) {
    echo PHP_EOL . basename($file) . PHP_EOL;
    require $file;
}

hz_done();
