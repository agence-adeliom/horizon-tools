<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;

/**
 * Les noms allemands gardent leur majuscule. Les tournures évitent les déclinaisons du nom lui-même
 * (génitif en -s, datif pluriel en -n) : seuls l'adjectif et l'article varient selon le genre.
 */
final class GermanGrammar extends AbstractGrammar
{
    public function postType(Noun $noun): array
    {
        $singular = $noun->singular;
        $plural = $noun->plural;
        $words = $this->words($noun->gender);

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'name_admin_bar' => $singular,
            'add_new' => 'Hinzufügen',
            'add_new_item' => "{$words['newAccusative']} $singular hinzufügen",
            'new_item' => "{$words['newNominative']} $singular",
            'edit_item' => "$singular bearbeiten",
            'view_item' => "$singular ansehen",
            'view_items' => "$plural ansehen",
            'all_items' => "Alle $plural",
            'search_items' => "$plural durchsuchen",
            'not_found' => "Keine $plural gefunden",
            'not_found_in_trash' => "Keine $plural im Papierkorb gefunden",
            'archives' => "Archiv der $plural",
            'attributes' => "$singular-Attribute",
            'insert_into_item' => "In $singular einfügen",
            'uploaded_to_this_item' => "Zu {$words['thisDative']} $singular hochgeladen",
            'filter_items_list' => "$plural-Liste filtern",
            'items_list_navigation' => "$plural-Listennavigation",
            'items_list' => "$plural-Liste",
            'item_published' => "$singular veröffentlicht.",
            'item_published_privately' => "$singular privat veröffentlicht.",
            'item_reverted_to_draft' => "$singular auf Entwurf zurückgesetzt.",
            'item_trashed' => "$singular in den Papierkorb verschoben.",
            'item_scheduled' => "$singular geplant.",
            'item_updated' => "$singular aktualisiert.",
            'item_link' => "$singular-Link",
            'item_link_description' => "Ein Link zu {$words['aDative']} $singular.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        $singular = $noun->singular;
        $plural = $noun->plural;
        $words = $this->words($noun->gender);

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'all_items' => "Alle $plural",
            'edit_item' => "$singular bearbeiten",
            'view_item' => "$singular ansehen",
            'update_item' => "$singular aktualisieren",
            'add_new_item' => "{$words['newAccusative']} $singular hinzufügen",
            'new_item_name' => "Name für {$words['aNewAccusative']} $singular",
            'search_items' => "$plural durchsuchen",
            'popular_items' => "Beliebte $plural",
            'separate_items_with_commas' => "$plural durch Kommas trennen",
            'add_or_remove_items' => "$plural hinzufügen oder entfernen",
            'choose_from_most_used' => "Häufig genutzte $plural wählen",
            'not_found' => "Keine $plural gefunden.",
            'no_terms' => "Keine $plural",
            'filter_by_item' => "Nach $singular filtern",
            'items_list_navigation' => "$plural-Listennavigation",
            'items_list' => "$plural-Liste",
            'back_to_items' => "← Alle $plural",
            'item_link' => "$singular-Link",
            'item_link_description' => "Ein Link zu {$words['aDative']} $singular.",
        ];
    }

    /**
     * Le pluriel allemand n'a pas de règle simple : le singulier est proposé, à corriger.
     */
    public function suggestPlural(string $singular): string
    {
        return $singular;
    }

    /**
     * @return array<string, string>
     */
    private function words(?Gender $gender): array
    {
        return match ($gender) {
            Gender::Feminine => [
                'newNominative' => 'Neue',
                'newAccusative' => 'Neue',
                'aNewAccusative' => 'eine neue',
                'thisDative' => 'dieser',
                'aDative' => 'einer',
            ],
            Gender::Neuter => [
                'newNominative' => 'Neues',
                'newAccusative' => 'Neues',
                'aNewAccusative' => 'ein neues',
                'thisDative' => 'diesem',
                'aDative' => 'einem',
            ],
            default => [
                'newNominative' => 'Neuer',
                'newAccusative' => 'Neuen',
                'aNewAccusative' => 'einen neuen',
                'thisDative' => 'diesem',
                'aDative' => 'einem',
            ],
        };
    }
}
