<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Services;

/**
 * Libellés français complets d'un post-type ou d'une taxonomie (les « object labels » de WordPress).
 *
 * Sans eux, WordPress complète avec ses libellés d'articles ou de tags (« Article publié. », « Edit Tag »).
 * Seuls le nom (singulier, pluriel) et le genre varient : l'article, le démonstratif et les accords en sont déduits.
 *
 * Exemple : 'labels' => ObjectLabelService::postType('Offre', 'Offres', true)
 */
final class ObjectLabelService
{
    /**
     * Les 29 libellés d'un post-type (register_post_type).
     *
     * @param string $singular Nom au singulier, avec majuscule initiale (ex : « Offre »).
     * @param string $plural Nom au pluriel, avec majuscule initiale (ex : « Offres »).
     * @param bool $feminine Genre du nom.
     * @param bool|null $elision Élision devant le nom (« l' », « cet »). Déduite de l'initiale par défaut
     *                           (voyelle ou h) ; false pour un h aspiré (« le héros »).
     * @return array<string, string>
     */
    public static function postType(string $singular, string $plural, bool $feminine, ?bool $elision = null): array
    {
        [
            'one' => $one,
            'many' => $many,
            'the' => $the,
            'demonstrative' => $demonstrative,
            'a' => $a,
            'new' => $new,
            'all' => $all,
            'none' => $none,
            'e' => $e,
        ] = self::words($singular, $plural, $feminine, $elision);

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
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
            'attributes' => "Attributs de $the$one",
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

    /**
     * Les 22 libellés d'une taxonomie (register_taxonomy).
     *
     * @param string $singular Nom au singulier, avec majuscule initiale (ex : « Catégorie »).
     * @param string $plural Nom au pluriel, avec majuscule initiale (ex : « Catégories »).
     * @param bool $feminine Genre du nom.
     * @param bool|null $elision Voir postType().
     * @return array<string, string>
     */
    public static function taxonomy(string $singular, string $plural, bool $feminine, ?bool $elision = null): array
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
        ] = self::words($singular, $plural, $feminine, $elision);

        // « nouvelle » est ici un adjectif au milieu de la phrase : « Ajouter une nouvelle catégorie ».
        $new = lcfirst($new);

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'all_items' => "$all les $many",
            'edit_item' => "Modifier $the$one",
            'view_item' => "Voir $the$one",
            'update_item' => "Mettre à jour $the$one",
            'add_new_item' => "Ajouter $a $new $one",
            'new_item_name' => 'Nom ' . ($feminine ? 'de la' : 'du') . " $new $one",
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

    /**
     * Pluriel proposé par défaut : un « s » final, sauf après s, x ou z. Une simple suggestion, à corriger
     * pour « Journal », « Bijou » ou un nom composé (« Chef de projet »).
     */
    public static function suggestPlural(string $singular): string
    {
        $singular = trim($singular);

        return preg_match('/[sxz]$/iu', $singular) ? $singular : $singular . 's';
    }

    /**
     * Vrai si le nom commence par un h : il faut alors savoir s'il est aspiré.
     */
    public static function startsWithH(string $singular): bool
    {
        return (bool) preg_match('/^h/iu', trim($singular));
    }

    /**
     * Mots qui varient selon le genre et l'initiale du nom.
     *
     * @return array<string, string>
     */
    private static function words(string $singular, string $plural, bool $feminine, ?bool $elision): array
    {
        $one = self::lower($singular);

        // Élision (l', cet, nouvel) devant une voyelle ou un h muet.
        $vowel = $elision ?? (bool) preg_match('/^[aeiouyhàâéèêëîïôöùûü]/iu', $one);

        return [
            'one' => $one,
            'many' => self::lower($plural),
            'the' => $vowel ? "l'" : ($feminine ? 'la ' : 'le '),
            'demonstrative' => $feminine ? 'cette' : ($vowel ? 'cet' : 'ce'),
            'a' => $feminine ? 'une' : 'un',
            'new' => $feminine ? 'Nouvelle' : ($vowel ? 'Nouvel' : 'Nouveau'),
            'all' => $feminine ? 'Toutes' : 'Tous',
            'none' => $feminine ? 'Aucune' : 'Aucun',
            'e' => $feminine ? 'e' : '',
        ];
    }

    /**
     * Met en minuscule la seule première lettre, pour garder un sigle ou « Landing page » intact.
     */
    private static function lower(string $value): string
    {
        return mb_strtolower(mb_substr($value, 0, 1)) . mb_substr($value, 1);
    }
}
