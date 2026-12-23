<?php

declare(strict_types=1);

use Adeliom\HorizonTools\Services\SearchEngineService;

/*
 * Chaque réglage mis en cache par SearchEngineService doit être vidé à l’enregistrement des réglages.
 */

$source = (string) file_get_contents(dirname(__DIR__, 2) . '/src/Services/SearchEngineService.php');
preg_match_all("/getCacheKey\('(\w+)'\)/", $source, $used);
$cleared = (new ReflectionClass(SearchEngineService::class))->getConstant('CACHE_KEYS');

hz_check($used[1] !== [] && array_diff($used[1], $cleared) === [], 'Moteur de recherche : toutes les clés de cache sont vidées');
