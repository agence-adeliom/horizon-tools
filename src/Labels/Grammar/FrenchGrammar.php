<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Noun;

final class FrenchGrammar extends AbstractGrammar
{
    public function postType(Noun $noun): array
    {
        [
            'one' => $one,
            'many' => $many,
            'the' => $the,
            'of' => $of,
            'demonstrative' => $demonstrative,
            'a' => $a,
            'new' => $new,
            'all' => $all,
            'none' => $none,
            'e' => $e,
        ] = $this->words($noun);
        $singular = $noun->singular;

        return [
            'name' => $noun->plural,
            'singular_name' => $singular,
            'menu_name' => $noun->plural,
            'name_admin_bar' => $singular,
            'add_new' => 'Ajouter',
            'add_new_item' => "Ajouter $a $one",
            'new_item' => "$new $one",
            'edit_item' => "Modifier $the$one",
            'view_item' => "Voir $the$one",
            'view_items' => "Voir les $many",
            'all_items' => "$all les $many",
            'search_items' => "Rechercher des $many",
            'not_found' => "$none $one trouvé$e",
            'not_found_in_trash' => "$none $one trouvé$e dans la corbeille",
            'archives' => "Archives des $many",
            'attributes' => "Attributs $of$one",
            'insert_into_item' => "Insérer dans $the$one",
            'uploaded_to_this_item' => "Téléversé sur $demonstrative $one",
            'filter_items_list' => "Filtrer la liste des $many",
            'items_list_navigation' => "Navigation de la liste des $many",
            'items_list' => "Liste des $many",
            'item_published' => "$singular publié$e.",
            'item_published_privately' => "$singular publié$e en privé.",
            'item_reverted_to_draft' => "$singular repassé$e en brouillon.",
            'item_trashed' => "$singular mis$e à la corbeille.",
            'item_scheduled' => "$singular planifié$e.",
            'item_updated' => "$singular mis$e à jour.",
            'item_link' => "Lien vers $the$one",
            'item_link_description' => "Un lien vers $a $one.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        [
            'one' => $one,
            'many' => $many,
            'the' => $the,
            'a' => $a,
            'new' => $new,
            'all' => $all,
            'none' => $none,
            'e' => $e,
        ] = $this->words($noun);
        $plural = $noun->plural;

        // « nouvelle » est ici un adjectif au milieu de la phrase : « Ajouter une nouvelle catégorie ».
        $new = lcfirst($new);

        return [
            'name' => $plural,
            'singular_name' => $noun->singular,
            'menu_name' => $plural,
            'all_items' => "$all les $many",
            'edit_item' => "Modifier $the$one",
            'view_item' => "Voir $the$one",
            'update_item' => "Mettre à jour $the$one",
            'add_new_item' => "Ajouter $a $new $one",
            'new_item_name' => 'Nom ' . ($noun->isFeminine() ? 'de la' : 'du') . " $new $one",
            'search_items' => "Rechercher des $many",
            'popular_items' => "$plural les plus utilisé{$e}s",
            'separate_items_with_commas' => "Séparez les $many par des virgules",
            'add_or_remove_items' => "Ajouter ou supprimer des $many",
            'choose_from_most_used' => "Choisir parmi les $many les plus utilisé{$e}s",
            'not_found' => "$none $one trouvé$e.",
            'no_terms' => "$none $one",
            'filter_by_item' => "Filtrer par $one",
            'items_list_navigation' => "Navigation de la liste des $many",
            'items_list' => "Liste des $many",
            'back_to_items' => "← Retour aux $many",
            'item_link' => "Lien vers $the$one",
            'item_link_description' => "Un lien vers $a $one.",
        ];
    }

    public function suggestPlural(string $singular): string
    {
        return preg_match('/[sxz]$/iu', $singular) ? $singular : $singular . 's';
    }

    /**
     * Mots qui varient selon le genre et l'initiale du nom.
     *
     * @return array<string, string>
     */
    private function words(Noun $noun): array
    {
        $one = $this->inSentence($noun->singular);
        $feminine = $noun->isFeminine();

        // Élision (l', cet, nouvel) devant une voyelle ou un h muet.
        $vowel = $noun->elision ?? $this->startsWithVowelOrH($one);

        return [
            'one' => $one,
            'many' => $this->inSentence($noun->plural),
            'the' => $vowel ? "l'" : ($feminine ? 'la ' : 'le '),
            // Contraction « de le » -> « du ».
            'of' => $vowel ? "de l'" : ($feminine ? 'de la ' : 'du '),
            'demonstrative' => $feminine ? 'cette' : ($vowel ? 'cet' : 'ce'),
            'a' => $feminine ? 'une' : 'un',
            'new' => $feminine ? 'Nouvelle' : ($vowel ? 'Nouvel' : 'Nouveau'),
            'all' => $feminine ? 'Toutes' : 'Tous',
            'none' => $feminine ? 'Aucune' : 'Aucun',
            'e' => $feminine ? 'e' : '',
        ];
    }
}
