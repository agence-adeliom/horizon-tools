<?php

declare(strict_types=1);

use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;
use Adeliom\HorizonTools\Services\CommandService;
use Adeliom\HorizonTools\Services\ObjectLabelService;

/*
 * Libellés générés par ObjectLabelService dans les 7 langues, choix de la langue et code inséré dans les stubs.
 * Lancé par tests/run.php, sans WordPress.
 */

$post = static fn(Noun $noun): array => ObjectLabelService::postType($noun);
$tax = static fn(Noun $noun): array => ObjectLabelService::taxonomy($noun);

// Français.
$l = $post(Noun::fr('Offre', 'Offres', Gender::Feminine));
hz_check($l['edit_item'] === "Modifier l'offre" && $l['new_item'] === 'Nouvelle offre', 'fr : « Modifier l’offre », « Nouvelle offre »');
hz_check($l['not_found'] === 'Aucune offre trouvée' && $l['item_updated'] === 'Offre mise à jour.', 'fr : accords au féminin');
hz_check($l['uploaded_to_this_item'] === 'Téléversé sur cette offre', 'fr : démonstratif « cette »');
hz_check(count($l) === 29, 'Post-type : 29 libellés');
$l = $post(Noun::fr('Article', 'Articles', Gender::Masculine));
hz_check(
    $l['new_item'] === 'Nouvel article' && $l['uploaded_to_this_item'] === 'Téléversé sur cet article',
    'fr : « Nouvel article », « cet article »'
);
$l = $post(Noun::fr('Portrait', 'Portraits', Gender::Masculine));
hz_check(
    $l['edit_item'] === 'Modifier le portrait' && $l['uploaded_to_this_item'] === 'Téléversé sur ce portrait',
    'fr : « le portrait », « ce portrait »'
);
hz_check($l['attributes'] === 'Attributs du portrait', 'fr : contraction « du portrait »');
hz_check($post(Noun::fr('Article', 'Articles', Gender::Masculine))['attributes'] === "Attributs de l'article", 'fr : « de l’article »');
hz_check($post(Noun::fr('Page', 'Pages', Gender::Feminine))['attributes'] === 'Attributs de la page', 'fr : « de la page »');
hz_check($post(Noun::fr('Hôtel', 'Hôtels', Gender::Masculine))['edit_item'] === "Modifier l'hôtel", 'fr : h muet par défaut');
$l = $post(Noun::fr('Héros', 'Héros', Gender::Masculine, elision: false));
hz_check($l['edit_item'] === 'Modifier le héros' && $l['new_item'] === 'Nouveau héros', 'fr : h aspiré avec elision: false');
hz_check(
    $post(Noun::fr('Landing page', 'Landing pages', Gender::Feminine))['all_items'] === 'Toutes les landing pages',
    'fr : seule la 1re lettre en minuscule'
);
hz_check($post(Noun::fr('FAQ', 'FAQ', Gender::Feminine))['edit_item'] === 'Modifier la FAQ', 'fr : un sigle garde ses majuscules');
$l = $tax(Noun::fr('Catégorie', 'Catégories', Gender::Feminine));
hz_check(
    $l['add_new_item'] === 'Ajouter une nouvelle catégorie' && $l['new_item_name'] === 'Nom de la nouvelle catégorie',
    'fr : taxonomie, « nouvelle » en minuscule'
);
hz_check($l['popular_items'] === 'Catégories les plus utilisées', 'fr : taxonomie, participe au pluriel');
hz_check(count($l) === 22, 'Taxonomie : 22 libellés');

// Anglais.
$l = $post(Noun::en('Job offer', 'Job offers'));
hz_check(
    $l['edit_item'] === 'Edit job offer' && $l['not_found'] === 'No job offers found',
    'en : « Edit job offer », « No job offers found »'
);
hz_check($l['item_link_description'] === 'A link to a job offer.', 'en : « a job offer »');
hz_check($post(Noun::en('Article', 'Articles'))['item_link_description'] === 'A link to an article.', 'en : « an article »');
hz_check($post(Noun::en('Hour', 'Hours', an: true))['item_link_description'] === 'A link to an hour.', 'en : « an » forcé');
hz_check($tax(Noun::en('Category', 'Categories'))['popular_items'] === 'Popular categories', 'en : taxonomie');

// Allemand : 3 genres, noms en majuscule.
$l = $post(Noun::de('Stellenangebot', 'Stellenangebote', Gender::Neuter));
hz_check($l['new_item'] === 'Neues Stellenangebot' && $l['add_new_item'] === 'Neues Stellenangebot hinzufügen', 'de : neutre, « Neues »');
hz_check($l['uploaded_to_this_item'] === 'Zu diesem Stellenangebot hochgeladen', 'de : neutre, « diesem »');
$l = $post(Noun::de('Seite', 'Seiten', Gender::Feminine));
hz_check(
    $l['new_item'] === 'Neue Seite' && $l['item_link_description'] === 'Ein Link zu einer Seite.',
    'de : féminin, « Neue », « einer »'
);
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
hz_check(
    $l['insert_into_item'] === "Inserisci nell'offerta" && $l['item_link_description'] === "Un link a un'offerta.",
    'it : « nell’ », « un’ »'
);
hz_check($post(Noun::it('Pagina', 'Pagine', Gender::Feminine))['attributes'] === 'Attributi della pagina', 'it : « della pagina »');
$l = $post(Noun::it('Prodotto', 'Prodotti', Gender::Masculine));
hz_check($l['all_items'] === 'Tutti i prodotti' && $l['item_link'] === 'Link al prodotto', 'it : « i prodotti », « al prodotto »');
hz_check($l['archives'] === 'Archivio dei prodotti' && $l['not_found'] === 'Nessun prodotto trovato', 'it : « dei », « Nessun »');
$l = $post(Noun::it('Sconto', 'Sconti', Gender::Masculine));
hz_check($l['all_items'] === 'Tutti gli sconti' && $l['item_link'] === 'Link allo sconto', 'it : « gli sconti », « allo sconto »');
hz_check(
    $l['not_found'] === 'Nessuno sconto trovato' && $l['item_link_description'] === 'Un link a uno sconto.',
    'it : « Nessuno », « uno »'
);
hz_check($post(Noun::it('Articolo', 'Articoli', Gender::Masculine))['all_items'] === 'Tutti gli articoli', 'it : « gli articoli »');
$l = $tax(Noun::it('Tag', 'Tag', Gender::Masculine));
hz_check($l['back_to_items'] === '← Torna ai tag' && $l['popular_items'] === 'Tag più utilizzati', 'it : taxonomie au masculin');
hz_check(
    $tax(Noun::it('Categoria', 'Categorie', Gender::Feminine))['new_item_name'] === 'Nome della nuova categoria',
    'it : taxonomie au féminin'
);

// Russe : 3 genres, accusatif déduit ou fourni.
$l = $post(Noun::ru('Событие', 'События', Gender::Neuter));
hz_check($l['new_item'] === 'Новое событие' && $l['item_updated'] === 'Событие обновлено.', 'ru : accords au neutre');
hz_check($l['edit_item'] === 'Редактировать событие' && $l['not_found'] === 'События не найдены', 'ru : neutre, accusatif identique');
hz_check(count($l) === 29, 'ru : 29 libellés');
$l = $post(Noun::ru('Статья', 'Статьи', Gender::Feminine));
hz_check($l['edit_item'] === 'Редактировать статью' && $l['new_item'] === 'Новая статья', 'ru : féminin, accusatif en -ю');
hz_check($l['item_trashed'] === 'Статья перемещена в корзину.', 'ru : participe au féminin');
$l = $post(Noun::ru('Целевая страница', 'Целевые страницы', Gender::Feminine));
hz_check($l['edit_item'] === 'Редактировать целевую страницу', 'ru : adjectif et nom à l’accusatif');
$l = $post(Noun::ru('Автор', 'Авторы', Gender::Masculine, accusative: 'автора', accusativePlural: 'авторов'));
hz_check($l['edit_item'] === 'Редактировать автора' && $l['view_items'] === 'Просмотреть авторов', 'ru : accusatif fourni');
hz_check($l['all_items'] === 'Все авторы' && $l['item_published'] === 'Автор опубликован.', 'ru : nominatif conservé');
$l = $tax(Noun::ru('Категория статьи', 'Категории статей', Gender::Feminine));
hz_check($l['update_item'] === 'Обновить категорию статьи', 'ru : complément du nom invariable');
hz_check(count($l) === 22, 'ru : 22 libellés');

// Arabe : article défini, adjectif accordé.
$l = $post(Noun::ar('مقال', 'مقالات', Gender::Masculine));
hz_check($l['edit_item'] === 'تحرير المقال' && $l['all_items'] === 'جميع المقالات', 'ar : article défini');
hz_check($l['add_new_item'] === 'إضافة مقال جديد' && $l['name'] === 'مقالات', 'ar : adjectif au masculin, nom sans article');
hz_check(count($l) === 29, 'ar : 29 libellés');
$l = $tax(Noun::ar('فئة مقال', 'فئات مقالات', Gender::Feminine));
hz_check($l['edit_item'] === 'تحرير فئة المقال' && $l['all_items'] === 'جميع فئات المقالات', 'ar : annexion, article sur le dernier mot');
hz_check($l['new_item_name'] === 'اسم فئة المقال الجديدة', 'ar : adjectif défini au féminin');
hz_check(count($l) === 22, 'ar : 22 libellés');
$l = $post(Noun::ar('مؤلف', 'مؤلفون', Gender::Masculine, definitePlural: 'المؤلفين'));
hz_check($l['view_items'] === 'عرض المؤلفين' && $l['view_item'] === 'عرض المؤلف', 'ar : pluriel défini fourni');

// Mêmes clés dans toutes les langues.
foreach (['postType', 'taxonomy'] as $method) {
    $keys = array_keys(ObjectLabelService::$method(Noun::en('Event', 'Events')));
    $same = array_filter(
        [Noun::ru('Событие', 'События', Gender::Neuter), Noun::ar('حدث', 'أحداث', Gender::Masculine)],
        static fn(Noun $noun): bool => array_keys(ObjectLabelService::$method($noun)) === $keys
    );
    hz_check(count($same) === 2, "$method : ru et ar ont les mêmes clés que l’anglais");
}

// Choix de la langue.
$locales = [Noun::en('Event', 'Events'), Noun::ru('Событие', 'События', Gender::Neuter), Noun::ar('حدث', 'أحداث', Gender::Masculine)];
hz_check(ObjectLabelService::nounForLocale($locales, 'ru_RU')->language === 'ru', 'Langue : ru_RU -> nom russe');
hz_check(ObjectLabelService::nounForLocale($locales, 'ar')->language === 'ar', 'Langue : ar -> nom arabe');
$nouns = [Noun::fr('Offre', 'Offres', Gender::Feminine), Noun::en('Job offer', 'Job offers')];
hz_check(ObjectLabelService::nounForLocale($nouns, 'en_GB')->language === 'en', 'Langue : en_GB -> nom anglais');
hz_check(ObjectLabelService::nounForLocale($nouns, 'fr_BE')->language === 'fr', 'Langue : fr_BE -> nom français');
hz_check(ObjectLabelService::nounForLocale($nouns, 'de_DE_formal')->language === 'fr', 'Langue absente -> 1er nom fourni');

// Validation.
try {
    Noun::fr('Offre', 'Offres', Gender::Neuter);
    hz_check(false, 'Le neutre est refusé hors allemand et russe');
} catch (InvalidArgumentException) {
    hz_check(true, 'Le neutre est refusé hors allemand et russe');
}

// Pluriels proposés.
hz_check(ObjectLabelService::suggestPlural('Offre') === 'Offres' && ObjectLabelService::suggestPlural('Prix') === 'Prix', 'Pluriel fr');
hz_check(
    ObjectLabelService::suggestPlural('Category', 'en') === 'Categories' && ObjectLabelService::suggestPlural('Box', 'en') === 'Boxes',
    'Pluriel en'
);
hz_check(
    ObjectLabelService::suggestPlural('Autor', 'es') === 'Autores' && ObjectLabelService::suggestPlural('Oferta', 'es') === 'Ofertas',
    'Pluriel es'
);
hz_check(
    ObjectLabelService::suggestPlural('Prodotto', 'it') === 'Prodotti' && ObjectLabelService::suggestPlural('Pagina', 'it') === 'Pagine',
    'Pluriel it'
);

hz_check(
    ObjectLabelService::suggestPlural('Событие', 'ru') === 'События' &&
        ObjectLabelService::suggestPlural('Книга', 'ru') === 'Книги' &&
        ObjectLabelService::suggestPlural('Документ', 'ru') === 'Документы',
    'Pluriel ru'
);
hz_check(ObjectLabelService::suggestPlural('مقال', 'ar') === 'مقال', 'Pluriel ar : singulier proposé');

// Code inséré dans les stubs.
$fr = ['language' => 'fr', 'singular' => "Fiche d'aide", 'plural' => "Fiches d'aide", 'gender' => 'f', 'elision' => null];
$en = ['language' => 'en', 'singular' => 'Help sheet', 'plural' => 'Help sheets', 'gender' => null, 'elision' => null];
$code = CommandService::objectLabelsCode('postType', [$fr]);
hz_check(
    $code === "ObjectLabelService::postType(Noun::fr('Fiche d\\'aide', 'Fiches d\\'aide', Gender::Feminine))",
    'Code généré : 1 langue, apostrophe échappée'
);
$code = CommandService::objectLabelsCode('taxonomy', [
    ['language' => 'fr', 'singular' => 'Hall', 'plural' => 'Halls', 'gender' => 'm', 'elision' => false],
    $en,
]);
hz_check(
    str_contains($code, "Noun::fr('Hall', 'Halls', Gender::Masculine, elision: false),") &&
        str_contains($code, "Noun::en('Help sheet', 'Help sheets'),"),
    'Code généré : plusieurs langues, elision: false, anglais sans genre'
);
