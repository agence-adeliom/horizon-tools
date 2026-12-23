<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Noun;

/**
 * Les noms sont fournis sans article (« مقال », « مقالات »). Les tournures en « تم » + nom d'action évitent l'accord
 * du verbe : seul l'adjectif « جديد » varie selon le genre. Le pluriel défini est toujours au cas indirect
 * (« المؤلفين » et non « المؤلفون »), une forme à fournir pour les pluriels en « ون ».
 */
final class ArabicGrammar extends AbstractGrammar
{
    public function postType(Noun $noun): array
    {
        $one = $noun->singular;
        $many = $noun->plural;
        $new = $noun->isFeminine() ? 'جديدة' : 'جديد';
        [$theOne, $theMany] = $this->definiteForms($noun);

        return [
            'name' => $many,
            'singular_name' => $one,
            'menu_name' => $many,
            'name_admin_bar' => $one,
            'add_new' => 'إضافة',
            'add_new_item' => "إضافة $one $new",
            'new_item' => "$one $new",
            'edit_item' => "تحرير $theOne",
            'view_item' => "عرض $theOne",
            'view_items' => "عرض $theMany",
            'all_items' => "جميع $theMany",
            'search_items' => "البحث في $theMany",
            'not_found' => "لم يتم العثور على أي $one",
            'not_found_in_trash' => "لم يتم العثور على أي $one في سلة المهملات",
            'archives' => "أرشيف $theMany",
            'attributes' => "خصائص $theOne",
            'insert_into_item' => "إدراج في $theOne",
            'uploaded_to_this_item' => "تم الرفع إلى $theOne",
            'filter_items_list' => "تصفية قائمة $theMany",
            'items_list_navigation' => "التنقل في قائمة $theMany",
            'items_list' => "قائمة $theMany",
            'item_published' => "تم نشر $theOne.",
            'item_published_privately' => "تم نشر $theOne بشكل خاص.",
            'item_reverted_to_draft' => "تمت إعادة $theOne إلى المسودات.",
            'item_trashed' => "تم نقل $theOne إلى سلة المهملات.",
            'item_scheduled' => "تمت جدولة $theOne.",
            'item_updated' => "تم تحديث $theOne.",
            'item_link' => "رابط $theOne",
            'item_link_description' => "رابط إلى $theOne.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        $one = $noun->singular;
        $many = $noun->plural;
        $feminine = $noun->isFeminine();
        [$theOne, $theMany] = $this->definiteForms($noun);

        return [
            'name' => $many,
            'singular_name' => $one,
            'menu_name' => $many,
            'all_items' => "جميع $theMany",
            'edit_item' => "تحرير $theOne",
            'view_item' => "عرض $theOne",
            'update_item' => "تحديث $theOne",
            'add_new_item' => "إضافة $one " . ($feminine ? 'جديدة' : 'جديد'),
            'new_item_name' => "اسم $theOne " . ($feminine ? 'الجديدة' : 'الجديد'),
            'search_items' => "البحث في $theMany",
            'popular_items' => "الأكثر استخدامًا من $theMany",
            'separate_items_with_commas' => "افصل بين $theMany بفواصل",
            'add_or_remove_items' => "إضافة أو إزالة $theMany",
            'choose_from_most_used' => "الاختيار من بين $theMany الأكثر استخدامًا",
            'not_found' => "لم يتم العثور على أي $one.",
            'no_terms' => "لا يوجد أي $one",
            'filter_by_item' => "التصفية حسب $theOne",
            'items_list_navigation' => "التنقل في قائمة $theMany",
            'items_list' => "قائمة $theMany",
            // Lecture de droite à gauche : le retour pointe vers la droite.
            'back_to_items' => "→ العودة إلى $theMany",
            'item_link' => "رابط $theOne",
            'item_link_description' => "رابط إلى $theOne.",
        ];
    }

    /**
     * Beaucoup de pluriels arabes sont irréguliers : le singulier est proposé, à corriger.
     */
    public function suggestPlural(string $singular): string
    {
        return $singular;
    }

    /**
     * @return array{string, string}
     */
    private function definiteForms(Noun $noun): array
    {
        return [$noun->objectSingular ?? $this->definite($noun->singular), $noun->objectPlural ?? $this->definite($noun->plural)];
    }

    /**
     * Forme définie : l'article se place sur le dernier mot, seul (« المقال ») ou dans une annexion
     * (« فئة مقال » -> « فئة المقال »). Un nom suivi d'un adjectif doit fournir sa forme définie.
     */
    private function definite(string $value): string
    {
        $words = explode(' ', $value);
        $words[] = 'ال' . array_pop($words);

        return implode(' ', $words);
    }
}
