<?php

// Pas de declare(strict_types=1) : WP-CLI eval-file le refuse (« must be the very first statement »).

use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Services\CommandService;
use Adeliom\HorizonTools\Taxonomies\AbstractTaxonomy;

require __DIR__ . '/bootstrap.php';

/*
 * Code produit par make:posttype et make:taxonomy : rendu complet des stubs dans un dossier temporaire (rien
 * n'est écrit dans le thème). Les libellés eux-mêmes sont testés sans WordPress dans tests/unit/object-labels.php.
 */

$fr = ['language' => 'fr', 'singular' => "Fiche d'aide", 'plural' => "Fiches d'aide", 'gender' => 'f', 'elision' => null];
$en = ['language' => 'en', 'singular' => 'Help sheet', 'plural' => 'Help sheets', 'gender' => null, 'elision' => null];

// Rendu complet des stubs, comme le font make:posttype et make:taxonomy.
$dir = sys_get_temp_dir() . '/hz-object-labels-' . uniqid();
$stubs = dirname(__DIR__, 2) . '/src/Console/stubs/';

foreach (
    [
        ['PostTypes', AbstractPostType::class, 'posttype.stub', 'HzLabelsOffer', 'postType', [$fr]],
        ['Taxonomies', AbstractTaxonomy::class, 'taxonomy.stub', 'HzLabelsCategory', 'taxonomy', [$fr, $en]],
    ]
    as [$folder, $type, $stub, $class, $method, $labels]
) {
    $filepath = "$dir/$folder/$class.php";
    $result = CommandService::handleClassCreation(
        type: $type,
        filepath: $filepath,
        path: "$dir/$folder/",
        folders: [],
        className: $class,
        template: file_get_contents($stubs . $stub),
        postTypes: '[]',
        postTypeSupports: ['title', 'editor'],
        labelsCode: CommandService::objectLabelsCode($method, $labels)
    );
    $generated = (string) @file_get_contents($filepath);
    $lint = [];
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($filepath) . ' 2>&1', $lint, $lintCode);

    hz_check($result === 'success', "$stub : fichier créé");
    hz_check($lintCode === 0, "$stub : PHP valide" . ($lintCode === 0 ? '' : ' (' . implode(' ', $lint) . ')'));
    hz_check(
        str_contains($generated, 'use Adeliom\HorizonTools\Labels\Noun;') &&
            str_contains($generated, 'use Adeliom\HorizonTools\Services\ObjectLabelService;'),
        "$stub : classes importées"
    );
    hz_check(str_contains($generated, "'labels' => ObjectLabelService::$method("), "$stub : appel inséré");
    hz_check(!str_contains($generated, '%%') && !str_contains($generated, "'label' =>"), "$stub : aucun placeholder ni « label » restant");
}

array_map('unlink', glob("$dir/*/*.php") ?: []);
array_map('rmdir', glob("$dir/*", GLOB_ONLYDIR) ?: []);
@rmdir($dir);

hz_done();
