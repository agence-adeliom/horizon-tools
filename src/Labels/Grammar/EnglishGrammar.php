<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Noun;

final class EnglishGrammar extends AbstractGrammar
{
    public function postType(Noun $noun): array
    {
        [$one, $many, $a] = $this->words($noun);
        $singular = $noun->singular;
        $plural = $noun->plural;

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'name_admin_bar' => $singular,
            'add_new' => 'Add new',
            'add_new_item' => "Add new $one",
            'new_item' => "New $one",
            'edit_item' => "Edit $one",
            'view_item' => "View $one",
            'view_items' => "View $many",
            'all_items' => "All $many",
            'search_items' => "Search $many",
            'not_found' => "No $many found",
            'not_found_in_trash' => "No $many found in Trash",
            'archives' => "$singular archives",
            'attributes' => "$singular attributes",
            'insert_into_item' => "Insert into $one",
            'uploaded_to_this_item' => "Uploaded to this $one",
            'filter_items_list' => "Filter $many list",
            'items_list_navigation' => "$plural list navigation",
            'items_list' => "$plural list",
            'item_published' => "$singular published.",
            'item_published_privately' => "$singular published privately.",
            'item_reverted_to_draft' => "$singular reverted to draft.",
            'item_trashed' => "$singular moved to the Trash.",
            'item_scheduled' => "$singular scheduled.",
            'item_updated' => "$singular updated.",
            'item_link' => "$singular link",
            'item_link_description' => "A link to $a $one.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        [$one, $many, $a] = $this->words($noun);
        $singular = $noun->singular;
        $plural = $noun->plural;

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'all_items' => "All $many",
            'edit_item' => "Edit $one",
            'view_item' => "View $one",
            'update_item' => "Update $one",
            'add_new_item' => "Add new $one",
            'new_item_name' => "New $one name",
            'search_items' => "Search $many",
            'popular_items' => "Popular $many",
            'separate_items_with_commas' => "Separate $many with commas",
            'add_or_remove_items' => "Add or remove $many",
            'choose_from_most_used' => "Choose from the most used $many",
            'not_found' => "No $many found.",
            'no_terms' => "No $many",
            'filter_by_item' => "Filter by $one",
            'items_list_navigation' => "$plural list navigation",
            'items_list' => "$plural list",
            'back_to_items' => "← Go to $many",
            'item_link' => "$singular link",
            'item_link_description' => "A link to $a $one.",
        ];
    }

    public function suggestPlural(string $singular): string
    {
        if (preg_match('/(s|x|z|ch|sh)$/iu', $singular)) {
            return $singular . 'es';
        }

        if (preg_match('/[^aeiou]y$/iu', $singular)) {
            return mb_substr($singular, 0, -1) . 'ies';
        }

        return $singular . 's';
    }

    /**
     * @return array{string, string, string}
     */
    private function words(Noun $noun): array
    {
        $one = $this->inSentence($noun->singular);
        $an = $noun->elision ?? (bool) preg_match('/^[aeiou]/iu', $one);

        return [$one, $this->inSentence($noun->plural), $an ? 'an' : 'a'];
    }
}
