<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/logo/horizon-tools-horizontal-negatif.svg">
    <img src="docs/logo/horizon-tools-horizontal-couleur.svg" alt="Horizon Tools" width="420">
  </picture>
</p>

# Introducing WordPress Horizon Tools 🚀

Unleash the power of WordPress with WordPress Horizon Tools, your ultimate toolkit for elevating your development experience!
## Easy Installation

Get started with WordPress Horizon Tools in just a few simple steps:

1. **Add Repository**: Incorporate our package into your project by adding our repository to your `composer.json`.
```json  
{
  "type": "vcs",
  "url": "git@github.com:agence-adeliom/horizon-tools.git"
}  
```  

2. **Run Composer**: Execute the following command in your terminal to install WordPress Horizon Tools:

```bash  
composer require agence-adeliom/horizon-tools  
```  

3. **Voilà!** 🎉 WordPress Horizon Tools is now seamlessly integrated into your project, ready to supercharge your development process.

## Unleash All Features

Unlock the full potential of WordPress Horizon Tools by ensuring your project meets these requirements:

- WordPress BedRock
- Sage theme
- Acorn installed

Once you've met these prerequisites, head to your template folder's `composer.json` file. Confirm that the `extra` section includes the Horizon Tools provider :

```json  
{  
  "extra": {  
    "acorn": {  
      "providers": [  
        ...  
        "Adeliom\\HorizonTools\\Providers\\HorizonToolsServiceProvider"  
      ]
    }  
  }  
}  
  
```  

Experience the magic of WordPress Horizon Tools and revolutionize your WordPress development workflow today! 🌟

## Activate Features Individually

While unlocking the full potential of WordPress Horizon Tools is fantastic, sometimes you may want to enable specific features tailored to your project's needs. Fear not, as Horizon Tools offers the flexibility to activate features on a case-by-case basis using the following providers:

- **AdminServiceProvider:** Facilitates the creation of custom administration pages within WordPress, integrating Advanced Custom Fields (ACF) to streamline the process of building and managing custom admin interfaces.
- **BlockServiceProvider:** Unleashes the power of Gutenberg blocks within your Sage theme, allowing you to create rich and dynamic content layouts effortlessly.
- **CommentsServiceProvider:** Provides the functionality to disable the WordPress commenting system entirely, allowing you to manage comments externally or implement alternative commenting solutions.
- **PostTypeServiceProvider:** Facilitates the management and customization of custom post types, enabling you to create and manage various content types seamlessly.
- **HooksServiceProvider:** Auto-discovers and registers hook classes from the `app/Hooks` directory.
- **SearchEngineServiceProvider:** Registers the search engine admin page and configuration.
- **ShareServiceProvider:** Registers the share options admin page (config-gated via `share.enable`).
- **SeoServiceProvider:** Registers SEO-related hooks (RankMath breadcrumbs, link obfuscation).
- **FormsServiceProvider:** Adds Gravity Forms confirmation pages support.
- **MiddlewareServiceProvider:** Registers the trailing slash middleware.
- **LivewireServiceProvider:** Optional Livewire integration.

To activate specific features, simply include the corresponding provider within your `composer.json` file in the `extra` section, like so:

```json
{
  "extra": {
    "acorn": {
      "providers": [
        ...
        "Adeliom\\HorizonTools\\Providers\\AdminServiceProvider",
        "Adeliom\\HorizonTools\\Providers\\BlockServiceProvider",
        "Adeliom\\HorizonTools\\Providers\\CommentsServiceProvider",
        "Adeliom\\HorizonTools\\Providers\\PostTypeServiceProvider"
      ]
    }
  }
}
```

Experience the versatility of WordPress Horizon Tools as you tailor your development workflow to suit your project's specific requirements! 🚀

## Power-Packed Features Showcase 💥

### PostTypes

- **Easy Declaration**: Define PostTypes effortlessly using classes in the `{{theme}}/app/PostTypes` directory, building upon `AbstractPostType`.
- **Slug Customization**: Personalize slugs effortlessly via the `getSlug` method.
- **Tailored Configuration**: Fine-tune base configurations using an array with the `getConfig` method.
- **Field Flexibility**: Rearrange field positions effortlessly with `getFieldsPosition`.
- **Streamlined Editing**: Add fields directly to the Post edit sidebar using the dynamic `getFields` method (powered by Vinkla).
- **Field Location Control**: Customize or add field locations seamlessly with `getFieldsLocation` for enhanced flexibility.
- **Automatic Registration**: Automatically register classes within the `app/PostTypes` directory.

### Taxonomies

- **Seamless Declaration**: Declare taxonomies seamlessly via classes in the `{{theme}}/app/Taxonomies` directory.
- **Slug Selection**: Choose slugs effortlessly using the versatile `getSlug` method.
- **Dynamic Associations**: Select associated PostTypes with ease using `getPostTypes`.
- **Configurational Control**: Tailor default configurations effortlessly using `getConfig`.
- **Custom Field Mastery**: Personalize the custom field space title with finesse using `getFieldsTitle`.
- **Enhanced Customization**: Add custom ACF fields effortlessly with `getFields`.
- **Flexible Field Positioning**: Modify or append custom field locations with flair using `getFieldsLocation`.
- **Automatic Registration**: Automatically register classes within the `app/Taxonomies` directory.

### Blocks

- **Effortless Declaration**: Declare blocks effortlessly via classes in the `{{theme}}/app/Blocks` directory, building upon the dynamic `AbstractBlock`.
- **Title Transformation**: Transform block titles dynamically with `getBlockTitle`.
- **Name Customization**: Personalize block names seamlessly with `getBlockName`.
- **ACF Integration**: Seamlessly integrate ACF fields into blocks with ease using `getBlockFields`.
- **Category Flexibility**: Customize block categories effortlessly with `getBlockCategory`.
- **Dynamic Rendering**: Execute code dynamically during block rendering using `renderBlockCallback`.
- **Contextual Enhancement**: Elevate blocks with enhanced context dynamics using `addToContext`.
- **Automatic Registration**: Automatically register classes within the `app/Blocks` directory.
- **Categories:** Populate the `category` property with some default categories from `BlockCategoriesEnum` like `BlockCategoriesEnum::OTHERS->value`

### QueryBuilder

- **Interactive Generation**: Generate `WP_Query` instances interactively with the powerful `QueryBuilder`.
- **PostType Addition**: Seamlessly add PostTypes with the intuitive `postType` method.
- **Page Precision**: Set desired pages with pinpoint precision using `setPage`.
- **Pagination Perfection**: Define pagination effortlessly via `setPerPage` for optimal control.
- **ID Constraint Mastery**: Apply ID constraints effortlessly with `whereIdIn`.
- **Exclusion Elegance**: Exclude IDs effortlessly with `whereIdNotIn`.
- **Result Retrieval**: Retrieve meticulously crafted `WP_Query` instances with ease using `getQuery`.
- **Singular or Null**: Obtain singular results or null if none exist effortlessly with `getOneOrNull`.
- **Meta Magic**: Unlock the power of metadata manipulation with the dynamic `addMetaQuery` method, seamlessly accepting instances of the `MetaQuery` class. 🌟
- **Count:** Retrieve the total count of queries posts by using the `getCount` method
- **Order:** Retrieve posts ordered by default or custom meta, string or numeric with the `orderBy` method

### MetaQuery
- **Dynamic Class**: Harness the power of metadata manipulation with the versatile `MetaQuery` class, empowering your QueryBuilder experience.
- **Nested Query Nirvana**: Seamlessly nest MetaQueries using the `add` method within the `MetaQuery` class, for unparalleled query flexibility.
- **Parametric Precision**: Customize your queries effortlessly with the `add` method, featuring parameters such as:
  - `nameOrMetaQuery`: Key of the meta or an instance of `MetaQuery`.
  - `value`: Value to be tested.
  - `comparator`: Comparator for the query.
  - `type`: Value type for comparison.
- **Relation Refinement**: Fine-tune query relations with the `setRelation` method, defining the `AND` or `OR` aspect of the MetaQuery for enhanced query precision.

### TaxQuery
- **Dynamic Class**: Harness the power of taxonomy manipulation with the versatile `TaxQuery` class, empowering your QueryBuilder experience.
- **Nested Query Nirvana**: Seamlessly nest TaxQueries using the `add` method within the `TaxQuery` class, for unparalleled query flexibility.
- **Parametric Precision**: Customize your queries effortlessly with the `add` method, featuring parameters such as:
  - `taxonomyOrTaxQuery`: Taxonomy name or an instance of `TaxQuery`.
  - `field`: Field to query (`term_id`, `name`, `slug`, etc.).
  - `terms`: String, int or array of term param to be tested.
  - `operator`: Operator for the query (`IN`, `NOT IN`, etc.).
- **Relation Refinement**: Fine-tune query relations with the `setRelation` method, defining the `AND` or `OR` aspect of the TaxQuery for enhanced query precision.

### LatLngQuery

- **Geolocation Queries**: Filter posts by geographic proximity using the `LatLngQuery` class with the `addLatLngQuery` method on QueryBuilder.

### Templates

- **Gutenberg Templates**: Define block templates for post types via classes in `{{theme}}/app/Templates/`, extending `AbstractTemplate`.
- **PostType Mapping**: Associate templates to post types with `getPostTypes()`.
- **Block Composition**: Define the block layout with `getBlocks()`.
- **Automatic Registration**: Automatically registered via `PostTypeServiceProvider`.

### Repositories

- **AbstractRepository**: Base repository class with built-in QueryBuilder integration providing `getAll()`, `getOneBySlug()`, and `getOneById()` methods.
- **AbstractTaxonomyRepository**: Specialized repository for taxonomy queries.
- **Easy Scaffolding**: Generate a new repository with the `make:repository` command.

### ViewModels

- **BasePostViewModel**: Post data with custom fields, featured image, excerpt, reading time, and terms.
- **BaseTermViewModel**: Term data with custom fields.
- **MenuViewModel / MenuItemViewModel**: Menu structure with nested items and custom fields.
- **AssetViewModel**: Compiled asset with URL, path, and integrity hash (Bud/Vite support).

### Menus

- **Dynamic Retrieval**: Retrieve dynamic `MenuViewModel` instances effortlessly.
- **Customized Charm**: Experience custom fields retrieval and child items seamlessly with `MenuItemViewModel`.

### Hooks

- **Classy Hook Handling**: Seamlessly manage hooks in separate classes using `AbstractHook`.
- **Init Method**:  Use the `init` method with calls to `add_filter` or `add_action`.
- **Automatic Registration**: Automatically register classes within the `app/Hooks` directory.

### Commanding with Style

- With Acorn, just whip up a class extending `Roots\Acorn\Console\Commands\Command` within the `App\Console\Commands` namespace, and voilà! You're ready to rock it via Acorn's CLI.

#### Create elements with commands

- **Create a PostType**: Generate a new PostType class with the `make:posttype` command.
- **Create a Taxonomy**: Create a new Taxonomy class with the `make:taxonomy` command.
- **Create a Block**: Craft a new Block class with the `make:block` command.
- **Create an Admin**: Develop a new Admin class with the `make:admin` command.
- **Create a Template**: Design a new Template class with the `make:template` command.
- **Create a Hook**: Construct a new Hook class with the `make:hook` command.
- **Create a Repository**: Build a new Repository class with the `make:repository` command.

#### Admin labels for PostTypes and Taxonomies (fr, en, de, es, it, ru, ar)

`make:posttype` and `make:taxonomy` ask, for each back-office language, the name displayed in the back-office: singular, plural (suggested), grammatical gender (not in English) and, for a French or Italian name starting with « h », the elision. The generated class then builds all its admin labels with the articles and agreements of each language:

```php
'labels' => ObjectLabelService::postType(
    Noun::fr('Offre', 'Offres', Gender::Feminine),           // Modifier l'offre, Nouvelle offre, Aucune offre trouvée
    Noun::en('Job offer', 'Job offers'),                     // Edit job offer, No job offers found
    Noun::de('Stellenangebot', 'Stellenangebote', Gender::Neuter), // Neues Stellenangebot
    Noun::es('Oferta', 'Ofertas', Gender::Feminine),         // Nueva oferta, Oferta publicada.
    Noun::it('Offerta', 'Offerte', Gender::Feminine),        // Nuova offerta, Tutte le offerte
    Noun::ru('Вакансия', 'Вакансии', Gender::Feminine),      // Новая вакансия, Редактировать вакансию
    Noun::ar('وظيفة', 'وظائف', Gender::Feminine),            // وظيفة جديدة، تحرير الوظيفة
),
'labels' => ObjectLabelService::taxonomy(Noun::fr('Catégorie', 'Catégories', Gender::Feminine)),
'labels' => ObjectLabelService::postType(Noun::fr('Héros', 'Héros', Gender::Masculine, elision: false)), // h aspiré : le héros
```

- `Adeliom\HorizonTools\Services\ObjectLabelService` returns the 29 labels of a post type and the 22 labels of a taxonomy, in the language of the back-office user (`determine_locale()`). Without a noun in that language, the first noun is used.
- `Noun::fr()`, `Noun::es()` and `Noun::it()` need a masculine or feminine `Gender`, `Noun::de()` and `Noun::ru()` also accept `Gender::Neuter`, `Noun::ar()` needs a masculine or feminine one, `Noun::en()` has no gender. `elision: false` (French, Italian) handles an aspirated h; `an: true` forces « an » in English.
- Russian: the accusative is deduced for things. Give it for people: `Noun::ru('Автор', 'Авторы', Gender::Masculine, accusative: 'автора', accusativePlural: 'авторов')`.
- Arabic: write the nouns without the article, which is added to the last word. Give the definite forms for a noun followed by an adjective, or for a plural in « ون »: `Noun::ar('مؤلف', 'مؤلفون', Gender::Masculine, definitePlural: 'المؤلفين')`.
- The languages asked by the commands come from the `languages` key of `config/back-office.php` (default `['fr']`), or from `--languages=fr,en`.
- Questions can be answered in advance, one value per language in that order: `--singular=Offre --singular="Job offer" --plural=Offres --plural="Job offers" --gender=f`, plus `--h-aspire`.
- `ObjectLabelService` can replace the hand-written `labels` array of an existing class.

#### List elements with commands

- **List PostTypes**: Retrieve a list of all PostTypes with the `list:posttypes` command.
- **List Taxonomies**: Obtain a list of all Taxonomies with the `list:taxonomies` command.
- **List Blocks**: Retrieve a list of all Blocks with the `list:blocks` command.

#### Customize posts

- **Add custom prefix**: Allow to customize posts URL prefix inside `/web/app/{theme}/config/posts.php`

```php
<?php

return [
    'prefix' => 'articles',
];
```

#### Allow new media types

- **Allow and sanitize SVG files**: Allow to enable or disable SVG files on the fly and sanitize them
  - Simply edit the `/web/app/{theme}/config/medias.php` file

```php
<?php

return [
    'allow' => [
        'svg' => false,
    ],
    'sanitize' => [
        'svg' => false,
    ],
];

```

### Custom ACF Fields

Horizon Tools ships with ready-to-use Extended ACF field classes:

- **TextWithTags**: Text input with configurable replacement tags (e.g. `{bold}text{/bold}`). Includes a clickable button toolbar to insert tags. Configured via `config/text.php`.
- **HeadingField**: Heading with tag selection (h2–h6).
- **IconField / FontAwesomeIcon**: Icon pickers.
- **WysiwygField**: WYSIWYG editor with preset toolbars (`default`, `simple`, `minimal`).
- **ImageField / VideoField / MediaField**: Media fields with sensible defaults.
- **ButtonField**: Link/button field.
- **CompositionSelectField**: Select reusable block compositions.
- **FormField**: Select Gravity Forms.
- **PostTypeSelectField / TaxonomySelectField**: Select registered post types or taxonomies.
- **ContentTab / GlobalTab / LayoutTab / MediaTab / SettingsTab**: Pre-configured ACF tab fields.

### Search Engine

A built-in search engine with admin configuration page:

- **Admin Page**: Configure the results page, searchable post types, pagination, header (title, image, breadcrumbs), and SEO meta title via `SearchEngineOptionsAdmin`.
- **Searchable Fields**: PostTypes can expose searchable ACF fields via `getSearchableFields()`.
- **SearchEngineService**: Full-featured search with pagination, filtering by type, excluded posts, and caching.
- **Config**: Registered automatically via `SearchEngineServiceProvider`.

### Share Options

Configurable sharing options with admin page:

- **Admin Page**: Toggle sharing platforms (Copy Link, Email, SMS, WhatsApp, Messenger, ChatGPT, Claude, Perplexity) via `ShareOptionsAdmin`.
- **ShareService**: Retrieve cached share options.
- **Config-gated**: Activate via `config/share.php`. Optionally restrict which services are available with the `services` key:

```php
<?php

return [
    'enable' => true,
    'services' => [
        'copyLink',
        'email',
        'sms',
        'whatsapp',
        'messenger',
        'chatGPT',
        'claude',
        'perplexity',
    ],
];
```

If `services` is omitted or empty, all platforms are available.

### Text Replacement Tags

Configurable tag replacement system for ACF text fields:

- **Custom ACF Field**: `text_with_tags` field type with a clickable tag toolbar.
- **Automatic Replacement**: Tags like `{bold}text{/bold}` are replaced with HTML on output.
- **Config-gated**: Activate via `config/text.php`:

```php
<?php

return [
    'replacements' => [
        'enable' => true,
        'values' => [
            'bold' => [
                'name' => 'Gras',
                'open' => '{bold}',
                'close' => '{/bold}',
                'openReplacement' => '<strong>',
                'closeReplacement' => '</strong>',
            ],
        ],
    ],
];
```

### SEO Automations

- **Multi-plugin Support**: Works with RankMath, Yoast, and SEOPress for title, breadcrumbs, and indexation detection.
- **Auto-add archives in RankMath breadcrumbs**: Automatically add (if able to) archives in RankMath breadcrumbs.
  - To work, you need to add a `pages` Group in your global ACF option fields containing PostObjects where field keys has to be the classname of the PostType.
  - It will then use the retrieved WP_Post instance to compare the rewrite url set in PostType and the WP_Post slug.
  - If they match, it will add the WP_Post to the breadcrumbs.
- **Link Obfuscation**: Obfuscate links in WYSIWYG content with configurable tag, class, and attribute. Includes a TinyMCE toolbar button. Configure via `config/seo.php`:

```php
<?php

return [
    'links' => [
        'obfuscation' => [
            'allow' => true,
            'tag' => 'span',
            'class' => 'obfuscated-link',
        ],
    ],
];
```

### Access restrictions

- **Restrict access with HTTP Basic Auth**: Simply add the following line to the environment configuration file
  - Default ID : `adeliom`
  - Default password : `@deliomYYYY!` _(where `YYYY` is the current year)_

```php
Config::define('ENABLED_HTTP_LOGIN', true);
```

- To change default ID, set the `HTTP_USER` constant
- To change the default password, set the `HTTP_PASSWD` constant

### Back-Office Customization

Customize the WordPress admin appearance via `config/back-office.php`:

- **Login Page Branding**: Custom logo (URL, width, height, border radius, background color), custom URL and title.
- **Main Color**: Automatically extracted from the site icon with brightness adjustment.
- **Footer Text**: Custom admin footer text.
- **User Columns**: Add custom columns to the users list via `config/users.columns`.

### Date Formatting

- **DateService**: French date formatting with Carbon (e.g. "1er janvier 2024").
- **ACF Constants**: Pre-configured display and return format constants for ACF date fields.

### Gravity Forms

- **Confirmation Pages**: Optional post type for Gravity Forms confirmation pages (config-gated).
- **Optional Labels**: Automatically replaces "nécessaire" with "facultatif" on optional fields.
- **FormField**: ACF field to select Gravity Forms in your custom fields.
- **Global Mail Sender**: One sender address and name for every form notification and every WordPress
  mail, set in Forms > Settings > E-mails (config-gated, off by default).

```php
// config/gravityforms.php
return [
    'sender' => [
        // Off by default: enabling it changes the sender of existing notifications.
        'enabled' => true,
        // Set to false to leave non-Gravity-Forms mails (password reset, WordPress alerts) untouched.
        'applyToWordPressMails' => true,
    ],
];
```

The setting is a default, never a constraint: it only fills a notification's From Email that is empty
or still on the `{admin_email}` Gravity Forms puts there, so an address typed into one notification
always wins. Reply-To is filled the same way, with the visitor's email, on notifications sent to a
fixed address — never on the ones sent back to the visitor.

A theme that would rather drive the sender from its own options page can skip the Gravity Forms
screen entirely and answer the `horizon_tools_mail_sender` filter:

```php
add_filter('horizon_tools_mail_sender', fn (array $sender): array => [
    'address' => get_field('sender_address', 'option') ?: $sender['address'],
    'name' => get_field('sender_name', 'option') ?: $sender['name'],
]);
```

### WYSIWYG Customization

- **Custom Toolbars**: Three preset toolbar configurations (`default`, `simple`, `minimal`) available via `WysiwygField`.
- **Heading Restriction**: H1 tag removed from TinyMCE heading options.
- **Link Obfuscation Button**: Adds an obfuscation toggle button to the TinyMCE toolbar.

### Asset Compilation

- **BudService**: Bud.js manifest association, URL and path generation.
- **ViteService**: Vite support with hot reload detection and manifest handling.
- **AssetViewModel**: Unified asset representation with URL, path, and integrity hash.

### Services

Horizon Tools includes ~29 service classes in `src/Services/` for common WordPress tasks:

| Service | Purpose |
|---|---|
| `PostService` | Raw text extraction, reading time, post rendering |
| `BlogPostService` | Summary blocks extraction, hierarchical heading extraction |
| `PaginationService` | Pagination data generation with URLs |
| `ImageService` | Image color extraction via League\ColorExtractor |
| `ColorService` | Brightness adjustment, main color from site icon |
| `MediaLibraryService` | Import media from URL with mime type detection |
| `SocialNetworksService` | Social sharing URLs (Facebook, Twitter, LinkedIn, Email) |
| `CompositionService` | Reusable block compositions rendering and choices |
| `EnvironmentService` | Environment detection (production/staging/development) |
| `NumberService` | Price formatting (French format) |
| `StringService` | String truncation, singular/plural, camelCase |
| `ValidationService` | Regex patterns for phone, email |
| `VersionService` | Package version detection with caching |

## Champ « Texte chiffré »

Pour les clés API, jetons de CRM, clés de licence… La valeur est chiffrée en base avec la clé `APP_KEY` du `.env` (AES-256-CBC, via Acorn) : il faut le code ET la base pour la lire.

```php
use Adeliom\HorizonTools\Fields\Text\EncryptedText;

EncryptedText::make('Clé API Google Maps', 'googleMapsKey')
    ->helperText('Clé navigateur restreinte au domaine');

// Option : écriture seule, la valeur n’est jamais renvoyée au navigateur
EncryptedText::make('Jeton CRM', 'crmToken')
    ->writeOnly();
```

`get_field()` renvoie la valeur en clair.

Par défaut, la valeur enregistrée est préremplie et masquée (saisie de type mot de passe) : le bouton « Afficher » permet de la lire dans l’administration. Vider le champ et enregistrer efface la valeur.

`->writeOnly()` (« écriture seule ») ne renvoie jamais la valeur au navigateur (le bouton « Afficher » ne révèle que la saisie en cours) : le champ reste vide, avec le texte « •••••••• (valeur enregistrée — laisser vide pour la conserver) ». Un champ vide conserve la valeur ; la case « Effacer la valeur enregistrée » sert à la supprimer.

Dans un répéteur ou un contenu flexible (même imbriqué, par exemple dans un groupe d’une ligne), `->writeOnly()` est ignoré : le champ est affichable. « Vide = conserver » relirait la valeur par un nom indexé (`repeteur_0_cle`) qui change de ligne quand les lignes sont réordonnées ou supprimées. Un groupe seul ne change rien : `->writeOnly()` y est respecté.

Dans les deux modes, la valeur n’est jamais envoyée au site public : seul le code du thème la lit, via `get_field()`. Elle n’est pas non plus exposée par l’API REST : pour un groupe de champs avec `show_in_rest`, un champ chiffré vaut toujours `null` (sous-champs compris).

Une valeur illisible (clé changée, base importée d’un autre environnement) est conservée à l’enregistrement tant qu’on ne la remplace pas ; la case « Effacer » reste proposée. Exception : les blocs `use_post_meta` (voir « Limites connues »).

### Blocs

Le champ fonctionne dans n’importe quel bloc ACF existant :

- dans un bloc, `->writeOnly()` est ignoré : la valeur reste toujours affichable ;
- la valeur est chiffrée dans le contenu de la page (attributs du bloc dans `post_content`), révisions comprises. Sont couverts : les blocs classiques, les blocs `use_post_meta` (valeurs en métadonnées) et les widgets « Bloc » (option `widget_block`) ;
- `encryption:status` et `encryption:rotate` couvrent toutes ces valeurs ;
- `encryption:snapshot` et `encryption:restore` couvrent les blocs `use_post_meta`, dont les valeurs sont des métadonnées de post. Ils ne couvrent pas les blocs classiques (`post_content`) ni les widgets « Bloc » : après un `db:pull` avec des clés différentes, ressaisir ces valeurs.

### Prérequis

`APP_KEY` dans le `.env` de chaque environnement (`wp acorn key:generate --show` pour en générer une **sur un projet qui n’a encore aucune valeur chiffrée**). Les projets utilisant Livewire l’ont déjà.

> ⚠️ **`APP_KEY` est une donnée à sauvegarder.** Perdue ou régénérée, toutes les valeurs chiffrées sont irrécupérables. Conserver la clé de chaque environnement dans le gestionnaire de mots de passe de l’équipe. Une valeur illisible s’affiche vide en front, avec un avertissement dans le champ en admin et une ligne dans le journal PHP. `wp acorn key:generate` est refusé tant que des valeurs chiffrées lisibles existent : changer de clé passe par `encryption:rotate`.

### Commandes

| Commande | Rôle |
|---|---|
| `wp acorn encryption:status` | Vérifie la clé, liste les valeurs chiffrées (options, métadonnées, contenu des pages et révisions, widgets « Bloc ») et signale celles qui sont illisibles |
| `wp acorn encryption:rotate` | Rechiffre toutes ces valeurs avec `APP_KEY` après un changement de clé |
| `wp acorn encryption:snapshot` | Sauvegarde les valeurs lisibles des options et des métadonnées, blocs `use_post_meta` compris (pas le contenu des pages ni les widgets), avant un import de base. Sans clé, n’échoue jamais ; avec clé, échoue si l’instantané ne peut pas être écrit |
| `wp acorn encryption:restore` | Remet ces valeurs après l’import (règles ci-dessous), puis supprime l’instantané (`--keep` pour le garder) |

**Changer de clé :** placer l’ancienne clé dans `APP_PREVIOUS_KEYS`, la nouvelle dans `APP_KEY`, lancer `encryption:rotate`, puis retirer `APP_PREVIOUS_KEYS`.

**Clé différente par environnement :** après un `db:pull`, les valeurs de la prod sont illisibles en local. Avec `horizon-deployer-recipe` ≥ 1.7.0 (version à publier), l’automatiser dans `deploy.php` :

```php
set('transfer_before_import', ['acorn encryption:snapshot']);
set('transfer_after_import', ['acorn encryption:restore']);
```

L’instantané est écrit par défaut dans le dossier temporaire du système (`sys_get_temp_dir()`, par exemple `/tmp/horizon-tools-<hash>/encryption-snapshot.json`), hors de la racine web et des dépôts. L’option `--file=<chemin>` permet de choisir un autre emplacement : le même `--file` doit être donné à `snapshot` et à `restore`.

Règles de `encryption:restore` :

- **options** (entrées de `wp_options`) : une valeur absente, vide ou chiffrée illisible est restaurée ;
- **métadonnées** (posts, termes, utilisateurs) : seule une valeur chiffrée illisible est restaurée. Une métadonnée absente ou vide est ignorée, car les identifiants (ID de post, de terme, d’utilisateur) ne sont pas stables d’un environnement à l’autre ;
- une valeur lisible (ou en clair) est conservée telle quelle.

Après la restauration, le fichier est supprimé (`--keep` pour le conserver). Il est conservé si des entrées ont été ignorées ou n’ont pas pu être écrites : la commande l’indique avec son chemin, à supprimer une fois traité. Une écriture en échec est listée et fait échouer la commande (code de sortie non nul). Si la suppression échoue, la commande avertit sans échouer.

`encryption:status` distingue les valeurs illisibles : pour les options et métadonnées, ressaisir ou lancer `encryption:restore` ; pour les jetons des contenus (posts, options « (contenu) »), hors instantané, ressaisir ou remettre l’ancienne clé dans `APP_PREVIOUS_KEYS`. `encryption:rotate` échoue (code de sortie non nul, valeurs listées) si une valeur est illisible ou n’a pas pu être réécrite.

Avec une clé commune à tous les environnements, rien à faire.

## Tests

GitHub Actions runs quick checks on every pull request (`.github/workflows/tests.yml`): PHP syntax on PHP 8.2 to 8.4, unit tests without WordPress (`php tests/run.php`), `composer validate`, Prettier on the changed PHP files and the translation catalogues (`tests/i18n-check.sh`, which needs WP-CLI and gettext). Integration checks that need WordPress, ACF and Acorn live in `tests/integration` and run from a Horizon project with `wp eval-file`.

## Limites connues

- **Widget ACF classique (hors éditeur de blocs)** : non couvert. Seuls les widgets « Bloc » (`widget_block`) sont traités.
- **Personnaliseur** : le brouillon de modifications (changeset) peut contenir la valeur en clair avant publication. Ses brouillons peuvent aussi faire apparaître de faux « illisibles » dans `encryption:status` et faire échouer `encryption:rotate`.
- **REST_Save d’ACF** : les valeurs envoyées sous forme de tableau via l’écriture REST d’ACF ne sont pas couvertes. Préférer les pages d’options ou les blocs. (En lecture, l’API REST renvoie toujours `null` pour un champ chiffré.)
- **`unfiltered_html`** : pour un utilisateur sans la capacité `unfiltered_html`, ACF filtre les données soumises (`wp_kses_post_deep`) avant l’enregistrement : un secret contenant `&` ou `<` peut être altéré dans les formulaires d’administration classiques (pages d’options, écrans d’édition des contenus, termes et utilisateurs). En mode affichable (par défaut), la valeur préremplie est renvoyée à chaque enregistrement : elle est donc altérée même si le champ n’a pas été modifié. Les blocs ne sont pas concernés, le chiffrement s’y applique avant le filtre.
- **Valeur illisible dans un bloc `use_post_meta`** : elle est effacée si le formulaire du bloc est réenregistré. La restaurer d’abord (`encryption:restore`) ou la ressaisir.
- **Répéteur et contenu flexible** : `->writeOnly()` y est ignoré, le champ est affichable (voir plus haut).
