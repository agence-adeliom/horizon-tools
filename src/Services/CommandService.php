<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Services;

use Adeliom\HorizonTools\Admin\AbstractAdmin;
use Adeliom\HorizonTools\Blocks\AbstractBlock;
use Adeliom\HorizonTools\Hooks\AbstractHook;
use Adeliom\HorizonTools\Labels\Noun;
use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Repositories\AbstractRepository;
use Adeliom\HorizonTools\Repositories\AbstractTaxonomyRepository;
use Adeliom\HorizonTools\Taxonomies\AbstractTaxonomy;
use Adeliom\HorizonTools\Templates\AbstractTemplate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class CommandService
{
    public const POST_CPT = 'Posts';
    public const PAGE_CPT = 'Pages';

    public const POST_TYPE_POST = 'post';
    public const POST_TYPE_PAGE = 'page';

    /**
     * @param string $argument
     * @return array<string, string|array>
     */
    public static function getFolderStructure(string $argument): array
    {
        $folders = explode('/', $argument);
        $className = last($folders);
        array_pop($folders);

        return [
            'class' => $className,
            'folders' => $folders,
            'path' => $argument . '.php',
        ];
    }

    public static function choosePostType(Command $commandInstance, string $question = 'Choose a post-type'): string
    {
        $postTypes = array_merge([self::POST_CPT, self::PAGE_CPT], ClassService::getAllCustomPostTypeClasses());

        $cpt = $commandInstance->choice($question, $postTypes);

        return match ($cpt) {
            self::POST_CPT => self::POST_TYPE_POST,
            self::PAGE_CPT => self::POST_TYPE_PAGE,
            default => $cpt,
        };
    }

    public static function chooseTaxonomy(Command $commandInstance, string $question = 'Choose a taxonomy'): string
    {
        $taxonomies = ClassService::getAllCustomTaxonomyClasses();

        return $commandInstance->choice($question, $taxonomies);
    }

    /**
     * Exemples de noms affichés dans les questions, par langue.
     */
    private const LABEL_EXAMPLES = [
        'fr' => 'Offre',
        'en' => 'Job offer',
        'de' => 'Stellenangebot',
        'es' => 'Oferta',
        'it' => 'Offerta',
        'ru' => 'Событие',
        'ar' => 'مقال',
    ];

    /**
     * Langues du back-office pour lesquelles make:posttype et make:taxonomy demandent les noms : option --languages
     * (« fr,en »), sinon clé « languages » de config/back-office.php, sinon le français.
     *
     * @return array<string>
     */
    public static function labelLanguages(Command $commandInstance): array
    {
        $option = $commandInstance->option('languages');
        $languages = is_string($option) && '' !== trim($option) ? explode(',', $option) : Config::get('back-office.languages', ['fr']);
        $languages = array_values(
            array_unique(array_map(static fn($language): string => strtolower(trim((string) $language)), (array) $languages))
        );
        $unsupported = array_diff($languages, Noun::LANGUAGES);

        if ($unsupported) {
            $commandInstance->warn(sprintf('Ignored languages (no label grammar): %s.', implode(', ', $unsupported)));
        }

        return array_values(array_intersect($languages, Noun::LANGUAGES)) ?: ['fr'];
    }

    /**
     * Pose, pour chaque langue du back-office, les questions des libellés : singulier, pluriel, genre (sauf en
     * anglais) et, devant un h en français ou en italien, l'élision. Les options --singular, --plural et --gender
     * y répondent d'avance, une valeur par langue dans l'ordre des langues ; --h-aspire supprime l'élision.
     *
     * @return array<array{language: string, singular: string, plural: string, gender: string|null, elision: bool|null}>
     */
    public static function askObjectLabels(Command $commandInstance, string $className): array
    {
        $interactive = !$commandInstance->option('no-interaction');
        $singulars = (array) $commandInstance->option('singular');
        $plurals = (array) $commandInstance->option('plural');
        $genders = (array) $commandInstance->option('gender');
        $nouns = [];

        foreach (self::labelLanguages($commandInstance) as $index => $language) {
            $prefix = sprintf('[%s] ', $language);
            $singular = trim((string) ($singulars[$index] ?? ''));

            while ('' === $singular) {
                if (!$interactive) {
                    throw new \InvalidArgumentException(sprintf('Missing --singular value for the "%s" language.', $language));
                }

                $singular = trim(
                    (string) $commandInstance->ask(
                        $prefix . sprintf('Singular name displayed in the back-office? (e.g. %s)', self::LABEL_EXAMPLES[$language]),
                        0 === $index ? Str::headline($className) : null
                    )
                );
            }

            $plural = trim((string) ($plurals[$index] ?? ''));

            if ('' === $plural) {
                $plural = trim(
                    (string) $commandInstance->ask($prefix . 'Plural name?', ObjectLabelService::suggestPlural($singular, $language))
                );
            }

            $gender = null;

            if ('en' !== $language) {
                $choices = ['f' => 'feminine', 'm' => 'masculine'] + (in_array($language, ['de', 'ru'], true) ? ['n' => 'neuter'] : []);
                $gender = $genders[$index] ?? null;

                if (!isset($choices[$gender])) {
                    $gender = $commandInstance->choice($prefix . 'Grammatical gender of the name?', $choices, 'm');
                    $gender = array_search($gender, $choices, true) ?: $gender;
                }
            }

            $elision = null;

            if (in_array($language, ['fr', 'it'], true) && ObjectLabelService::startsWithH($singular)) {
                $question =
                    'fr' === $language
                        ? 'Is the initial h aspirated? (yes for « le héros », no for « l’hôtel »)'
                        : 'Keep the article without elision before the h? (yes for « lo hamburger », no for « l’hotel »)';
                $noElision = $commandInstance->option('h-aspire') || $commandInstance->confirm($prefix . $question, default: false);
                $elision = $noElision ? false : null;
            }

            $nouns[] = ['language' => $language, 'singular' => $singular, 'plural' => $plural, 'gender' => $gender, 'elision' => $elision];
        }

        return $nouns;
    }

    /**
     * Code PHP de l'appel à ObjectLabelService, à insérer dans un stub (qui importe ObjectLabelService, Noun et
     * Gender), indenté pour la clé « labels » de getConfig().
     *
     * @param 'postType'|'taxonomy' $method
     * @param array<array{language: string, singular: string, plural: string, gender: string|null, elision: bool|null}> $nouns
     */
    public static function objectLabelsCode(string $method, array $nouns): string
    {
        $genders = ['f' => 'Gender::Feminine', 'm' => 'Gender::Masculine', 'n' => 'Gender::Neuter'];
        $calls = array_map(static function (array $noun) use ($genders): string {
            $arguments = [var_export($noun['singular'], true), var_export($noun['plural'], true)];

            if (null !== $noun['gender']) {
                $arguments[] = $genders[$noun['gender']];
            }

            if (false === $noun['elision']) {
                $arguments[] = 'elision: false';
            }

            return sprintf('Noun::%s(%s)', $noun['language'], implode(', ', $arguments));
        }, $nouns);

        if (1 === count($calls)) {
            return sprintf('ObjectLabelService::%s(%s)', $method, $calls[0]);
        }

        $indent = str_repeat(' ', 16);

        return sprintf("ObjectLabelService::%s(\n%s%s,\n%s)", $method, $indent, implode(",\n" . $indent, $calls), str_repeat(' ', 12));
    }

    public static function handleClassCreation(
        string $type,
        string $filepath,
        string $path,
        array $folders,
        string $className,
        string $template,
        ?string $slug = null,
        ?string $parentClass = null,
        ?string $parentPath = null,
        ?string $postTypes = null,
        bool $taxonomyVisibleInQuickEdit = true,
        bool $taxonomyVisibleInPost = true,
        array $postTypeSupports = [],
        ?int $perPage = null,
        ?string $labelsCode = null
    ): string {
        $supportsString = '';

        if ($postTypeSupports) {
            $isFirst = true;
            $supportsString .= '[';

            foreach ($postTypeSupports as $postTypeSupport) {
                if (!$isFirst) {
                    $supportsString .= ', ';
                }
                $supportsString .= "'$postTypeSupport'";

                if ($isFirst) {
                    $isFirst = false;
                }
            }

            $supportsString .= ']';
        }

        if (file_exists($filepath)) {
            return 'already_exists';
        }

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        foreach ($folders as $folder) {
            $path .= $folder . '/';
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        }

        if (null === $slug) {
            $slug = ClassService::slugifyClassName($className);

            if (str_ends_with($slug, '-block')) {
                $slug = substr($slug, 0, -6);
            }
        }

        $namespaceEnd = implode('\\', $folders);

        $folder = match ($type) {
            AbstractBlock::class => 'Blocks',
            AbstractTaxonomy::class => 'Taxonomies',
            AbstractPostType::class => 'PostTypes',
            AbstractTemplate::class => 'Templates',
            AbstractAdmin::class => 'Admin',
            AbstractHook::class => 'Hooks',
            AbstractRepository::class => 'Repositories',
            AbstractTaxonomyRepository::class => 'Repositories\Taxonomies',
        };

        $parentSlug = null;

        if ($parentClass) {
            $parentSlug = sprintf('\%s::%s', $parentClass, '$slug');
        } elseif ($parentPath) {
            $parentSlug = sprintf("'%s'", $parentPath);
        }

        // Create empty file
        file_put_contents(
            $filepath,
            str_replace(
                [
                    '%%NAMESPACE%%',
                    '%%CLASS%%',
                    '%%PARENT_NAMESPACE%%',
                    '%%PARENT%%',
                    '%%SLUG%%',
                    '%%TAXONOMY_NAME%%',
                    '%%CPT_NAME%%',
                    '%%BLOCK_NAME%%',
                    '%%ADMIN_NAME%%',
                    '%%ADMIN_SLUG%%',
                    '%%PARENT_SLUG_STATIC%%',
                    '%%POST_TYPES%%',
                    '%%SHOW_IN_QUICK_EDIT%%',
                    '%%SHOW_IN_POST%%',
                    '%%POST_TYPE_SUPPORTS%%',
                    '%%POST_TYPE_SUPPORTS_REST%%',
                    '%%PER_PAGE%%',
                    '%%LABELS%%',
                ],
                [
                    'App\\' . $folder . ($namespaceEnd ? '\\' . $namespaceEnd : ''),
                    $className,
                    $type,
                    ClassService::getClassNameFromFullName($type),
                    $slug,
                    $className,
                    $className,
                    $className,
                    $className,
                    sanitize_title($className),
                    $parentSlug ?? 'null',
                    $postTypes,
                    $taxonomyVisibleInQuickEdit ? 'true' : 'false',
                    $taxonomyVisibleInPost ? 'true' : 'false',
                    $supportsString,
                    'true',
                    $perPage ?? 10,
                    $labelsCode ?? '[]',
                ],
                $template
            )
        );

        return 'success';
    }
}
