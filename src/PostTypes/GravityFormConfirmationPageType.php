<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\PostTypes;

use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;
use Adeliom\HorizonTools\Services\ObjectLabelService;
use Adeliom\HorizonTools\Services\PostService;
use Extended\ACF\Fields\Group;
use Extended\ACF\Fields\PostObject;

if (!class_exists('Adeliom\HorizonTools\PostTypes\GravityFormConfirmationPageType')) {
    class GravityFormConfirmationPageType extends AbstractPostType
    {
        public static ?string $slug = 'gf-confirmation-page';

        public const FIELD_CONFIGURATION = 'configuration';
        public const FIELD_PARENT = 'parentPage';

        public function getConfig(array $config = []): array
        {
            $config['args'] = [
                'label' => __('P. de confirmation', 'horizon-tools'),
                'labels' => array_merge(
                    ObjectLabelService::postType(
                        Noun::fr('Page de confirmation', 'Pages de confirmation', Gender::Feminine),
                        Noun::en('Confirmation page', 'Confirmation pages'),
                        Noun::de('Bestätigungsseite', 'Bestätigungsseiten', Gender::Feminine),
                        Noun::es('Página de confirmación', 'Páginas de confirmación', Gender::Feminine),
                        Noun::it('Pagina di conferma', 'Pagine di conferma', Gender::Feminine)
                    ),
                    ['menu_name' => __('Confirmations', 'horizon-tools')]
                ),
                'rewrite' => false,
                'hierarchical' => false,
                'public' => true,
                'publicly_queryable' => false,
                'menu_icon' => 'dashicons-yes-alt',
            ];

            return parent::getConfig($config);
        }

        public function getPosition(): string
        {
            return 'side';
        }

        public function getFields(): ?iterable
        {
            yield Group::make(__('Configuration de la page', 'horizon-tools'), self::FIELD_CONFIGURATION)->fields([
                PostObject::make(__('Page parent', 'horizon-tools'), self::FIELD_PARENT)
                    ->postTypes(PostService::getAllPostTypeSlugs())
                    ->nullable(),
            ]);
        }
    }
}
