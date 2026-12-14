<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Services;

use Adeliom\HorizonTools\Admin\AbstractAdmin;
use Adeliom\HorizonTools\Blocks\AbstractBlock;
use Adeliom\HorizonTools\Hooks\AbstractHook;
use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Repositories\AbstractRepository;
use Adeliom\HorizonTools\Repositories\AbstractTaxonomyRepository;
use Adeliom\HorizonTools\Taxonomies\AbstractTaxonomy;
use Adeliom\HorizonTools\Templates\AbstractTemplate;
use Illuminate\Console\Command;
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
     * Pose les questions des libellés du back-office : singulier, pluriel, genre et, si le nom commence par un h,
     * s'il est aspiré. Les options --singular, --plural, --gender et --h-aspire de la commande y répondent d'avance.
     *
     * @return array{singular: string, plural: string, feminine: bool, elision: bool|null}
     */
    public static function askObjectLabels(Command $commandInstance, string $className): array
    {
        $singular = $commandInstance->option('singular');

        while (!is_string($singular) || '' === trim($singular)) {
            $singular = $commandInstance->ask('Singular name displayed in the back-office? (e.g. Offre)', Str::headline($className));
        }

        $singular = trim($singular);
        $plural = $commandInstance->option('plural');

        if (!is_string($plural) || '' === trim($plural)) {
            $plural = $commandInstance->ask('Plural name?', ObjectLabelService::suggestPlural($singular));
        }

        $gender = $commandInstance->option('gender');

        if (!in_array($gender, ['f', 'm'], true)) {
            $gender = $commandInstance->choice('Grammatical gender of the name?', ['f' => 'feminine', 'm' => 'masculine'], 'm');
            $gender = match ($gender) {
                'feminine' => 'f',
                'masculine' => 'm',
                default => $gender,
            };
        }

        $elision = null;

        if (ObjectLabelService::startsWithH($singular)) {
            $aspirated =
                $commandInstance->option('h-aspire') ||
                $commandInstance->confirm('Is the initial h aspirated? (yes for « le héros », no for « l’hôtel »)', default: false);
            $elision = $aspirated ? false : null;
        }

        return [
            'singular' => $singular,
            'plural' => trim((string) $plural),
            'feminine' => 'f' === $gender,
            'elision' => $elision,
        ];
    }

    /**
     * Code PHP de l'appel à ObjectLabelService, à insérer dans un stub (qui importe la classe).
     *
     * @param 'postType'|'taxonomy' $method
     * @param array{singular: string, plural: string, feminine: bool, elision: bool|null} $labels
     */
    public static function objectLabelsCode(string $method, array $labels): string
    {
        return sprintf(
            'ObjectLabelService::%s(%s, %s, %s%s)',
            $method,
            var_export($labels['singular'], true),
            var_export($labels['plural'], true),
            $labels['feminine'] ? 'true' : 'false',
            false === $labels['elision'] ? ', elision: false' : ''
        );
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
        ?string $labelsCode = null,
        ?string $label = null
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
                    '%%LABEL%%',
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
                    var_export($label ?? $className, true),
                ],
                $template
            )
        );

        return 'success';
    }
}
