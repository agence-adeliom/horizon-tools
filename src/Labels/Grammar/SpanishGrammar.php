<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Noun;

final class SpanishGrammar extends AbstractGrammar
{
    public function postType(Noun $noun): array
    {
        $w = $this->words($noun);
        ['one' => $one, 'many' => $many, 'o' => $o] = $w;
        $singular = $noun->singular;

        return [
            'name' => $noun->plural,
            'singular_name' => $singular,
            'menu_name' => $noun->plural,
            'name_admin_bar' => $singular,
            'add_new' => 'Añadir',
            'add_new_item' => "Añadir {$w['new']} $one",
            'new_item' => ucfirst($w['new']) . " $one",
            'edit_item' => "Editar $one",
            'view_item' => "Ver $one",
            'view_items' => "Ver $many",
            'all_items' => "{$w['all']} $many",
            'search_items' => "Buscar $many",
            'not_found' => "No se han encontrado $many",
            'not_found_in_trash' => "No se han encontrado $many en la papelera",
            'archives' => "Archivo de $many",
            'attributes' => "Atributos {$w['of']} $one",
            'insert_into_item' => "Insertar en {$w['the']} $one",
            'uploaded_to_this_item' => "Subido a {$w['this']} $one",
            'filter_items_list' => "Filtrar la lista de $many",
            'items_list_navigation' => "Navegación de la lista de $many",
            'items_list' => "Lista de $many",
            'item_published' => "$singular publicad$o.",
            'item_published_privately' => "$singular publicad$o de forma privada.",
            'item_reverted_to_draft' => "$singular devuelt$o a borrador.",
            'item_trashed' => "$singular movid$o a la papelera.",
            'item_scheduled' => "$singular programad$o.",
            'item_updated' => "$singular actualizad$o.",
            'item_link' => "Enlace {$w['to']} $one",
            'item_link_description' => "Un enlace a {$w['a']} $one.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        $w = $this->words($noun);
        ['one' => $one, 'many' => $many, 'o' => $o] = $w;
        $plural = $noun->plural;

        return [
            'name' => $plural,
            'singular_name' => $noun->singular,
            'menu_name' => $plural,
            'all_items' => "{$w['all']} $many",
            'edit_item' => "Editar $one",
            'view_item' => "Ver $one",
            'update_item' => "Actualizar $one",
            'add_new_item' => "Añadir {$w['new']} $one",
            'new_item_name' => "Nombre {$w['of']} {$w['new']} $one",
            'search_items' => "Buscar $many",
            'popular_items' => "$plural más usad{$o}s",
            'separate_items_with_commas' => "Separa {$w['thePlural']} $many con comas",
            'add_or_remove_items' => "Añadir o eliminar $many",
            'choose_from_most_used' => "Elegir entre {$w['thePlural']} $many más usad{$o}s",
            'not_found' => "No se han encontrado $many.",
            'no_terms' => "No hay $many",
            'filter_by_item' => "Filtrar por $one",
            'items_list_navigation' => "Navegación de la lista de $many",
            'items_list' => "Lista de $many",
            'back_to_items' => "← Volver a {$w['thePlural']} $many",
            'item_link' => "Enlace {$w['to']} $one",
            'item_link_description' => "Un enlace a {$w['a']} $one.",
        ];
    }

    public function suggestPlural(string $singular): string
    {
        if (preg_match('/[aeiouáéó]$/iu', $singular)) {
            return $singular . 's';
        }

        return preg_match('/[sx]$/iu', $singular) ? $singular : $singular . 'es';
    }

    /**
     * @return array<string, string>
     */
    private function words(Noun $noun): array
    {
        $feminine = $noun->isFeminine();

        return [
            'one' => $this->inSentence($noun->singular),
            'many' => $this->inSentence($noun->plural),
            'the' => $feminine ? 'la' : 'el',
            'thePlural' => $feminine ? 'las' : 'los',
            'of' => $feminine ? 'de la' : 'del',
            'to' => $feminine ? 'a la' : 'al',
            'a' => $feminine ? 'una' : 'un',
            'this' => $feminine ? 'esta' : 'este',
            'new' => $feminine ? 'nueva' : 'nuevo',
            'all' => $feminine ? 'Todas las' : 'Todos los',
            'o' => $feminine ? 'a' : 'o',
        ];
    }
}
