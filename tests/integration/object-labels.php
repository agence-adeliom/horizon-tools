<?php

// Pas de declare(strict_types=1) : WP-CLI eval-file le refuse (« must be the very first statement »).

use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Services\CommandService;
use Adeliom\HorizonTools\Services\ObjectLabelService;
use Adeliom\HorizonTools\Taxonomies\AbstractTaxonomy;

require __DIR__ . '/bootstrap.php';

/*
 * Libellés français générés par ObjectLabelService, et code produit par make:posttype et make:taxonomy
 * (rendu des stubs dans un dossier temporaire : rien n'est écrit dans le thème).
 */

// Accords selon le genre et l'initiale.
$offer = ObjectLabelService::postType('Offre', 'Offres', true);
hz_check($offer['edit_item'] === "Modifier l'offre", 'Féminin, voyelle : « Modifier l’offre »');
hz_check($offer['new_item'] === 'Nouvelle offre', 'Féminin : « Nouvelle offre »');
hz_check($offer['not_found'] === 'Aucune offre trouvée', 'Féminin : accord du participe');
hz_check($offer['uploaded_to_this_item'] === 'Téléversé sur cette offre', 'Féminin : démonstratif « cette »');
hz_check($offer['item_updated'] === 'Offre mise à jour.', 'Féminin : « mise à jour »');
hz_check(count($offer) === 29, 'Post-type : 29 libellés');

$portrait = ObjectLabelService::postType('Portrait', 'Portraits', false);
hz_check($portrait['edit_item'] === 'Modifier le portrait', 'Masculin, consonne : « le portrait »');
hz_check($portrait['uploaded_to_this_item'] === 'Téléversé sur ce portrait', 'Masculin, consonne : « ce »');

$article = ObjectLabelService::postType('Article', 'Articles', false);
hz_check($article['new_item'] === 'Nouvel article', 'Masculin, voyelle : « Nouvel article »');
hz_check($article['uploaded_to_this_item'] === 'Téléversé sur cet article', 'Masculin, voyelle : « cet »');

$hotel = ObjectLabelService::postType('Hôtel', 'Hôtels', false);
$hero = ObjectLabelService::postType('Héros', 'Héros', false, elision: false);
hz_check($hotel['edit_item'] === "Modifier l'hôtel", 'h muet par défaut : « l’hôtel »');
hz_check($hero['edit_item'] === 'Modifier le héros' && $hero['new_item'] === 'Nouveau héros', 'h aspiré (elision: false) : « le héros »');

$landing = ObjectLabelService::postType('Landing page', 'Landing pages', true);
hz_check($landing['all_items'] === 'Toutes les landing pages', 'Seule la première lettre passe en minuscule');

$category = ObjectLabelService::taxonomy('Catégorie', 'Catégories', true);
hz_check($category['add_new_item'] === 'Ajouter une nouvelle catégorie', 'Taxonomie : « nouvelle » en minuscule');
hz_check($category['new_item_name'] === 'Nom de la nouvelle catégorie', 'Taxonomie : « Nom de la »');
hz_check($category['popular_items'] === 'Catégories les plus utilisées', 'Taxonomie : participe au pluriel');
hz_check(count($category) === 22, 'Taxonomie : 22 libellés');

hz_check(ObjectLabelService::suggestPlural('Offre') === 'Offres', 'Pluriel proposé : « Offres »');
hz_check(ObjectLabelService::suggestPlural('Prix') === 'Prix', 'Pluriel proposé : rien après x');
hz_check(ObjectLabelService::startsWithH('Héros') && !ObjectLabelService::startsWithH('Offre'), 'Détection du h initial');

// Code inséré dans les stubs.
$code = CommandService::objectLabelsCode('postType', ['singular' => "Fiche d'aide", 'plural' => "Fiches d'aide", 'feminine' => true, 'elision' => null]);
hz_check($code === "ObjectLabelService::postType('Fiche d\\'aide', 'Fiches d\\'aide', true)", 'Code généré : apostrophe échappée');
$code = CommandService::objectLabelsCode('taxonomy', ['singular' => 'Hall', 'plural' => 'Halls', 'feminine' => false, 'elision' => false]);
hz_check($code === "ObjectLabelService::taxonomy('Hall', 'Halls', false, elision: false)", 'Code généré : elision: false pour un h aspiré');

// Rendu complet des stubs, comme le font make:posttype et make:taxonomy.
$dir = sys_get_temp_dir() . '/hz-object-labels-' . uniqid();
$stubs = dirname(__DIR__, 2) . '/src/Console/stubs/';

foreach (
    [
        ['PostTypes', AbstractPostType::class, 'posttype.stub', 'HzLabelsOffer', 'postType', 'Offre', 'Offres', true],
        ['Taxonomies', AbstractTaxonomy::class, 'taxonomy.stub', 'HzLabelsCategory', 'taxonomy', 'Catégorie', 'Catégories', true],
    ]
    as [$folder, $type, $stub, $class, $method, $singular, $plural, $feminine]
) {
    $labels = ['singular' => $singular, 'plural' => $plural, 'feminine' => $feminine, 'elision' => null];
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
        labelsCode: CommandService::objectLabelsCode($method, $labels),
        label: $plural
    );
    $generated = (string) @file_get_contents($filepath);
    $lint = [];
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($filepath) . ' 2>&1', $lint, $lintCode);

    hz_check($result === 'success', "$stub : fichier créé");
    hz_check($lintCode === 0, "$stub : PHP valide" . ($lintCode === 0 ? '' : ' (' . implode(' ', $lint) . ')'));
    hz_check(str_contains($generated, 'use Adeliom\HorizonTools\Services\ObjectLabelService;'), "$stub : classe importée");
    hz_check(str_contains($generated, "'labels' => ObjectLabelService::$method('$singular', '$plural', true),"), "$stub : appel inséré");
    hz_check(str_contains($generated, "'label' => '$plural',"), "$stub : label au pluriel");
    hz_check(!str_contains($generated, '%%'), "$stub : aucun placeholder restant");
}

array_map('unlink', glob("$dir/*/*.php") ?: []);
array_map('rmdir', glob("$dir/*", GLOB_ONLYDIR) ?: []);
@rmdir($dir);

hz_done();
