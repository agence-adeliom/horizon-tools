<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Noun;

/**
 * L'article italien dépend du genre et de l'initiale : « il prodotto », « lo sconto », « l'articolo »,
 * « la pagina », « l'offerta ». Les prépositions articulées (del, nello, all'…) en découlent.
 */
final class ItalianGrammar extends AbstractGrammar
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
            'add_new' => 'Aggiungi',
            'add_new_item' => "Aggiungi {$w['new']} $one",
            'new_item' => ucfirst($w['new']) . " $one",
            'edit_item' => "Modifica $one",
            'view_item' => "Visualizza $one",
            'view_items' => "Visualizza $many",
            'all_items' => "{$w['all']} {$w['thePlural']} $many",
            'search_items' => "Cerca $many",
            'not_found' => "{$w['none']}$one trovat$o",
            'not_found_in_trash' => "{$w['none']}$one trovat$o nel cestino",
            'archives' => "Archivio {$w['ofPlural']} $many",
            'attributes' => "Attributi {$w['of']}$one",
            'insert_into_item' => "Inserisci {$w['in']}$one",
            'uploaded_to_this_item' => "Caricat$o in {$w['this']} $one",
            'filter_items_list' => "Filtra l'elenco {$w['ofPlural']} $many",
            'items_list_navigation' => "Navigazione dell'elenco {$w['ofPlural']} $many",
            'items_list' => "Elenco {$w['ofPlural']} $many",
            'item_published' => "$singular pubblicat$o.",
            'item_published_privately' => "$singular pubblicat$o privatamente.",
            'item_reverted_to_draft' => "$singular riportat$o in bozza.",
            'item_trashed' => "$singular spostat$o nel cestino.",
            'item_scheduled' => "$singular programmat$o.",
            'item_updated' => "$singular aggiornat$o.",
            'item_link' => "Link {$w['to']}$one",
            'item_link_description' => "Un link a {$w['a']}$one.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        $w = $this->words($noun);
        ['one' => $one, 'many' => $many, 'o' => $o] = $w;
        $plural = $noun->plural;
        $i = $noun->isFeminine() ? 'e' : 'i';

        return [
            'name' => $plural,
            'singular_name' => $noun->singular,
            'menu_name' => $plural,
            'all_items' => "{$w['all']} {$w['thePlural']} $many",
            'edit_item' => "Modifica $one",
            'view_item' => "Visualizza $one",
            'update_item' => "Aggiorna $one",
            'add_new_item' => "Aggiungi {$w['new']} $one",
            // « nuovo » et « nuova » commencent par une consonne : « del nuovo », « della nuova ».
            'new_item_name' => 'Nome ' . ($noun->isFeminine() ? 'della' : 'del') . " {$w['new']} $one",
            'search_items' => "Cerca $many",
            'popular_items' => "$plural più utilizzat$i",
            'separate_items_with_commas' => "Separa {$w['thePlural']} $many con le virgole",
            'add_or_remove_items' => "Aggiungi o rimuovi $many",
            'choose_from_most_used' => "Scegli tra {$w['thePlural']} $many più utilizzat$i",
            'not_found' => "{$w['none']}$one trovat$o.",
            'no_terms' => "{$w['none']}$one",
            'filter_by_item' => "Filtra per $one",
            'items_list_navigation' => "Navigazione dell'elenco {$w['ofPlural']} $many",
            'items_list' => "Elenco {$w['ofPlural']} $many",
            'back_to_items' => "← Torna {$w['toPlural']} $many",
            'item_link' => "Link {$w['to']}$one",
            'item_link_description' => "Un link a {$w['a']}$one.",
        ];
    }

    public function suggestPlural(string $singular): string
    {
        return match (true) {
            (bool) preg_match('/o$/u', $singular) => mb_substr($singular, 0, -1) . 'i',
            (bool) preg_match('/a$/u', $singular) => mb_substr($singular, 0, -1) . 'e',
            (bool) preg_match('/e$/u', $singular) => mb_substr($singular, 0, -1) . 'i',
            default => $singular,
        };
    }

    /**
     * Les articles se collent au nom : ils portent leur espace (« il ») ou leur apostrophe (« l' »).
     *
     * @return array<string, string>
     */
    private function words(Noun $noun): array
    {
        $one = $this->inSentence($noun->singular);
        $feminine = $noun->isFeminine();
        $vowel = $noun->elision ?? $this->startsWithVowelOrH($one);
        // « lo » devant s + consonne, z, gn, ps, pn, x, y et i + voyelle : « lo sconto », « lo zaino ».
        $impure = !$vowel && preg_match('/^(s[^aeiouàèéìòù]|z|gn|ps|pn|x|y|i[aeiou])/iu', $one);

        if ($feminine) {
            $base = $vowel ? "l'" : 'la ';
            $plural = 'le';
        } else {
            $base = $vowel ? "l'" : ($impure ? 'lo ' : 'il ');
            $plural = $vowel || $impure ? 'gli' : 'i';
        }

        // Prépositions articulées : di + il = del, in + lo = nello, a + l' = all'.
        $articulated = static fn(string $prefix): string => match ($base) {
            'il ' => $prefix . 'l ',
            'lo ' => $prefix . 'llo ',
            "l'" => $prefix . "ll'",
            default => $prefix . 'lla ',
        };
        $articulatedPlural = static fn(string $prefix): string => match ($plural) {
            'i' => $prefix . 'i',
            'gli' => $prefix . 'gli',
            default => $prefix . 'lle',
        };

        return [
            'one' => $one,
            'many' => $this->inSentence($noun->plural),
            'thePlural' => $plural,
            'of' => $articulated('de'),
            'ofPlural' => $articulatedPlural('de'),
            'in' => $articulated('ne'),
            'to' => $articulated('a'),
            'toPlural' => $articulatedPlural('a'),
            'a' => $feminine ? ($vowel ? "un'" : 'una ') : ($impure ? 'uno ' : 'un '),
            'this' => $feminine ? 'questa' : 'questo',
            'new' => $feminine ? 'nuova' : 'nuovo',
            'all' => $feminine ? 'Tutte' : 'Tutti',
            'none' => $feminine ? ($vowel ? "Nessun'" : 'Nessuna ') : ($impure ? 'Nessuno ' : 'Nessun '),
            'o' => $feminine ? 'a' : 'o',
        ];
    }
}
