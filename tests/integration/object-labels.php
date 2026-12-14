<?php

// Pas de declare(strict_types=1) : WP-CLI eval-file le refuse (« must be the very first statement »).

use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;
use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Services\CommandService;
use Adeliom\HorizonTools\Services\ObjectLabelService;
use Adeliom\HorizonTools\Taxonomies\AbstractTaxonomy;

require __DIR__ . '/bootstrap.php';

/*
 * Libellés générés par ObjectLabelService dans les 5 langues, choix de la langue, et code produit par
 * make:posttype et make:taxonomy (rendu des stubs dans un dossier temporaire : rien n'est écrit dans le thème).
 */

$post = static fn (Noun $noun): array => ObjectLabelService::postType($noun);
$tax = static fn (Noun $noun): array => ObjectLabelService::taxonomy($noun);

// Français.
$l = $post(Noun::fr('Offre', 'Offres', Gender::Feminine));
hz_check($l['edit_item'] === "Modifier l'offre" && $l['new_item'] === 'Nouvelle offre', 'fr : « Modifier l’offre », « Nouvelle offre »');
hz_check($l['not_found'] === 'Aucune offre trouvée' && $l['item_updated'] === 'Offre mise à jour.', 'fr : accords au féminin');
hz_check($l['uploaded_to_this_item'] === 'Téléversé sur cette offre', 'fr : démonstratif « cette »');
hz_check(count($l) === 29, 'Post-type : 29 libellés');
$l = $post(Noun::fr('Article', 'Articles', Gender::Masculine));
hz_check($l['new_item'] === 'Nouvel article' && $l['uploaded_to_this_item'] === 'Téléversé sur cet article', 'fr : « Nouvel article », « cet article »');
$l = $post(Noun::fr('Portrait', 'Portraits', Gender::Masculine));
hz_check($l['edit_item'] === 'Modifier le portrait' && $l['uploaded_to_this_item'] === 'Téléversé sur ce portrait', 'fr : « le portrait », « ce portrait »');
hz_check($post(Noun::fr('Hôtel', 'Hôtels', Gender::Masculine))['edit_item'] === "Modifier l'hôtel", 'fr : h muet par défaut');
$l = $post(Noun::fr('Héros', 'Héros', Gender::Masculine, elision: false));
hz_check($l['edit_item'] === 'Modifier le héros' && $l['new_item'] === 'Nouveau héros', 'fr : h aspiré avec elision: false');
hz_check($post(Noun::fr('Landing page', 'Landing pages', Gender::Feminine))['all_items'] === 'Toutes les landing pages', 'fr : seule la 1re lettre en minuscule');
hz_check($post(Noun::fr('FAQ', 'FAQ', Gender::Feminine))['edit_item'] === 'Modifier la FAQ', 'fr : un sigle garde ses majuscules');
$l = $tax(Noun::fr('Catégorie', 'Catégories', Gender::Feminine));
hz_check($l['add_new_item'] === 'Ajouter une nouvelle catégorie' && $l['new_item_name'] === 'Nom de la nouvelle catégorie', 'fr : taxonomie, « nouvelle » en minuscule');
hz_check($l['popular_items'] === 'Catégories les plus utilisées', 'fr : taxonomie, participe au pluriel');
hz_check(count($l) === 22, 'Taxonomie : 22 libellés');

// Anglais.
$l = $post(Noun::en('Job offer', 'Job offers'));
hz_check($l['edit_item'] === 'Edit job offer' && $l['not_found'] === 'No job offers found', 'en : « Edit job offer », « No job offers found »');
hz_check($l['item_link_description'] === 'A link to a job offer.', 'en : « a job offer »');
hz_check($post(Noun::en('Article', 'Articles'))['item_link_description'] === 'A link to an article.', 'en : « an article »');
hz_check($post(Noun::en('Hour', 'Hours', an: true))['item_link_description'] === 'A link to an hour.', 'en : « an » forcé');
hz_check($tax(Noun::en('Category', 'Categories'))['popular_items'] === 'Popular categories', 'en : taxonomie');

// Allemand : 3 genres, noms en majuscule.
$l = $post(Noun::de('Stellenangebot', 'Stellenangebote', Gender::Neuter));
hz_check($l['new_item'] === 'Neues Stellenangebot' && $l['add_new_item'] === 'Neues Stellenangebot hinzufügen', 'de : neutre, « Neues »');
hz_check($l['uploaded_to_this_item'] === 'Zu diesem Stellenangebot hochgeladen', 'de : neutre, « diesem »');
$l = $post(Noun::de('Seite', 'Seiten', Gender::Feminine));
hz_check($l['new_item'] === 'Neue Seite' && $l['item_link_description'] === 'Ein Link zu einer Seite.', 'de : féminin, « Neue », « einer »');
$l = $post(Noun::de('Eintrag', 'Einträge', Gender::Masculine));
hz_check($l['new_item'] === 'Neuer Eintrag' && $l['add_new_item'] === 'Neuen Eintrag hinzufügen', 'de : masculin, « Neuer » / « Neuen »');
hz_check($l['not_found'] === 'Keine Einträge gefunden', 'de : pluriel sans genre');
hz_check($tax(Noun::de('Kategorie', 'Kategorien', Gender::Feminine))['new_item_name'] === 'Name für eine neue Kategorie', 'de : taxonomie');

// Espagnol : contractions del / al.
$l = $post(Noun::es('Oferta', 'Ofertas', Gender::Feminine));
hz_check($l['new_item'] === 'Nueva oferta' && $l['all_items'] === 'Todas las ofertas', 'es : féminin, « Nueva », « Todas las »');
hz_check($l['attributes'] === 'Atributos de la oferta' && $l['item_published'] === 'Oferta publicada.', 'es : « de la », accord en -a');
$l = $post(Noun::es('Artículo', 'Artículos', Gender::Masculine));
hz_check($l['attributes'] === 'Atributos del artículo' && $l['item_link'] === 'Enlace al artículo', 'es : contractions « del », « al »');
hz_check($l['item_published'] === 'Artículo publicado.', 'es : accord en -o');
$l = $tax(Noun::es('Etiqueta', 'Etiquetas', Gender::Feminine));
hz_check($l['popular_items'] === 'Etiquetas más usadas' && $l['new_item_name'] === 'Nombre de la nueva etiqueta', 'es : taxonomie');

// Italien : articles selon l'initiale.
$l = $post(Noun::it('Offerta', 'Offerte', Gender::Feminine));
hz_check($l['all_items'] === 'Tutte le offerte' && $l['not_found'] === "Nessun'offerta trovata", 'it : « Tutte le », « Nessun’offerta »');
hz_check($l['insert_into_item'] === "Inserisci nell'offerta" && $l['item_link_description'] === "Un link a un'offerta.", 'it : « nell’ », « un’ »');
hz_check($post(Noun::it('Pagina', 'Pagine', Gender::Feminine))['attributes'] === 'Attributi della pagina', 'it : « della pagina »');
$l = $post(Noun::it('Prodotto', 'Prodotti', Gender::Masculine));
hz_check($l['all_items'] === 'Tutti i prodotti' && $l['item_link'] === 'Link al prodotto', 'it : « i prodotti », « al prodotto »');
hz_check($l['archives'] === 'Archivio dei prodotti' && $l['not_found'] === 'Nessun prodotto trovato', 'it : « dei », « Nessun »');
$l = $post(Noun::it('Sconto', 'Sconti', Gender::Masculine));
hz_check($l['all_items'] === 'Tutti gli sconti' && $l['item_link'] === 'Link allo sconto', 'it : « gli sconti », « allo sconto »');
hz_check($l['not_found'] === 'Nessuno sconto trovato' && $l['item_link_description'] === 'Un link a uno sconto.', 'it : « Nessuno », « uno »');
hz_check($post(Noun::it('Articolo', 'Articoli', Gender::Masculine))['all_items'] === 'Tutti gli articoli', 'it : « gli articoli »');
$l = $tax(Noun::it('Tag', 'Tag', Gender::Masculine));
hz_check($l['back_to_items'] === '← Torna ai tag' && $l['popular_items'] === 'Tag più utilizzati', 'it : taxonomie au masculin');
hz_check($tax(Noun::it('Categoria', 'Categorie', Gender::Feminine))['new_item_name'] === 'Nome della nuova categoria', 'it : taxonomie au féminin');

// Choix de la langue.
$nouns = [Noun::fr('Offre', 'Offres', Gender::Feminine), Noun::en('Job offer', 'Job offers')];
hz_check(ObjectLabelService::nounForLocale($nouns, 'en_GB')->language === 'en', 'Langue : en_GB -> nom anglais');
hz_check(ObjectLabelService::nounForLocale($nouns, 'fr_BE')->language === 'fr', 'Langue : fr_BE -> nom français');
hz_check(ObjectLabelService::nounForLocale($nouns, 'de_DE_formal')->language === 'fr', 'Langue absente -> 1er nom fourni');

// Validation.
try {
    Noun::fr('Offre', 'Offres', Gender::Neuter);
    hz_check(false, 'Le neutre est refusé hors allemand');
} catch (InvalidArgumentException) {
    hz_check(true, 'Le neutre est refusé hors allemand');
}

// Pluriels proposés.
hz_check(ObjectLabelService::suggestPlural('Offre') === 'Offres' && ObjectLabelService::suggestPlural('Prix') === 'Prix', 'Pluriel fr');
hz_check(ObjectLabelService::suggestPlural('Category', 'en') === 'Categories' && ObjectLabelService::suggestPlural('Box', 'en') === 'Boxes', 'Pluriel en');
hz_check(ObjectLabelService::suggestPlural('Autor', 'es') === 'Autores' && ObjectLabelService::suggestPlural('Oferta', 'es') === 'Ofertas', 'Pluriel es');
hz_check(ObjectLabelService::suggestPlural('Prodotto', 'it') === 'Prodotti' && ObjectLabelService::suggestPlural('Pagina', 'it') === 'Pagine', 'Pluriel it');

// Code inséré dans les stubs.
$fr = ['language' => 'fr', 'singular' => "Fiche d'aide", 'plural' => "Fiches d'aide", 'gender' => 'f', 'elision' => null];
$en = ['language' => 'en', 'singular' => 'Help sheet', 'plural' => 'Help sheets', 'gender' => null, 'elision' => null];
$code = CommandService::objectLabelsCode('postType', [$fr]);
hz_check($code === "ObjectLabelService::postType(Noun::fr('Fiche d\\'aide', 'Fiches d\\'aide', Gender::Feminine))", 'Code généré : 1 langue, apostrophe échappée');
$code = CommandService::objectLabelsCode('taxonomy', [['language' => 'fr', 'singular' => 'Hall', 'plural' => 'Halls', 'gender' => 'm', 'elision' => false], $en]);
hz_check(
    str_contains($code, "Noun::fr('Hall', 'Halls', Gender::Masculine, elision: false),") && str_contains($code, "Noun::en('Help sheet', 'Help sheets'),"),
    'Code généré : plusieurs langues, elision: false, anglais sans genre'
);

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
        str_contains($generated, 'use Adeliom\HorizonTools\Labels\Noun;') && str_contains($generated, 'use Adeliom\HorizonTools\Services\ObjectLabelService;'),
        "$stub : classes importées"
    );
    hz_check(str_contains($generated, "'labels' => ObjectLabelService::$method("), "$stub : appel inséré");
    hz_check(!str_contains($generated, '%%') && !str_contains($generated, "'label' =>"), "$stub : aucun placeholder ni « label » restant");
}

array_map('unlink', glob("$dir/*/*.php") ?: []);
array_map('rmdir', glob("$dir/*", GLOB_ONLYDIR) ?: []);
@rmdir($dir);

hz_done();
