<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;

/**
 * Les tournures n'utilisent que le nominatif et l'accusatif, pour ne pas demander toutes les déclinaisons du nom.
 * L'accusatif est déduit pour les noms inanimés ; un nom de personne (« Автор ») doit le fournir.
 */
final class RussianGrammar extends AbstractGrammar
{
    public function postType(Noun $noun): array
    {
        ['one' => $one, 'many' => $many, 'object' => $object, 'objects' => $objects] = $this->words($noun);
        $singular = $noun->singular;
        $plural = $noun->plural;

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'name_admin_bar' => $singular,
            'add_new' => 'Добавить',
            'add_new_item' => "Добавить $object",
            'new_item' => $this->agree($noun, 'Новый', 'Новая', 'Новое') . " $one",
            'edit_item' => "Редактировать $object",
            'view_item' => "Просмотреть $object",
            'view_items' => "Просмотреть $objects",
            'all_items' => "Все $many",
            'search_items' => "Найти $objects",
            'not_found' => "$plural не найдены",
            'not_found_in_trash' => "$plural в корзине не найдены",
            'archives' => "Архив: $many",
            'attributes' => "Атрибуты: $one",
            'insert_into_item' => "Вставить в $object",
            'uploaded_to_this_item' => "Загружено в $object",
            'filter_items_list' => "Фильтровать $objects",
            'items_list_navigation' => "Навигация по списку: $many",
            'items_list' => "Список: $many",
            'item_published' => "$singular " . $this->agree($noun, 'опубликован', 'опубликована', 'опубликовано') . '.',
            'item_published_privately' =>
                "$singular " . $this->agree($noun, 'опубликован как личный', 'опубликована как личная', 'опубликовано как личное') . '.',
            'item_reverted_to_draft' => "$singular " . $this->agree($noun, 'возвращён', 'возвращена', 'возвращено') . ' в черновики.',
            'item_trashed' => "$singular " . $this->agree($noun, 'перемещён', 'перемещена', 'перемещено') . ' в корзину.',
            'item_scheduled' => "$singular " . $this->agree($noun, 'запланирован', 'запланирована', 'запланировано') . '.',
            'item_updated' => "$singular " . $this->agree($noun, 'обновлён', 'обновлена', 'обновлено') . '.',
            'item_link' => "Ссылка на $object",
            'item_link_description' => "Ссылка на $object.",
        ];
    }

    public function taxonomy(Noun $noun): array
    {
        ['one' => $one, 'many' => $many, 'object' => $object, 'objects' => $objects] = $this->words($noun);
        $singular = $noun->singular;
        $plural = $noun->plural;

        return [
            'name' => $plural,
            'singular_name' => $singular,
            'menu_name' => $plural,
            'all_items' => "Все $many",
            'edit_item' => "Редактировать $object",
            'view_item' => "Просмотреть $object",
            'update_item' => "Обновить $object",
            'add_new_item' => "Добавить $object",
            'new_item_name' => $this->agree($noun, 'Новый', 'Новая', 'Новое') . " $one: название",
            'search_items' => "Найти $objects",
            'popular_items' => "Популярные $many",
            'separate_items_with_commas' => "Разделяйте $objects запятыми",
            'add_or_remove_items' => "Добавить или удалить $objects",
            'choose_from_most_used' => "Выбрать из часто используемых: $many",
            'not_found' => "$plural не найдены.",
            'no_terms' => "$plural отсутствуют",
            'filter_by_item' => "Фильтр: $one",
            'items_list_navigation' => "Навигация по списку: $many",
            'items_list' => "Список: $many",
            'back_to_items' => "← Назад к списку: $many",
            'item_link' => "Ссылка на $object",
            'item_link_description' => "Ссылка на $object.",
        ];
    }

    /**
     * Pluriel régulier d'un nom d'un seul mot ; sinon le singulier est proposé, à corriger.
     */
    public function suggestPlural(string $singular): string
    {
        $stem = mb_substr($singular, 0, -1);

        return match (true) {
            (bool) preg_match('/[\s-]/u', $singular) => $singular,
            (bool) preg_match('/[гкхжчшщ]а$/iu', $singular), (bool) preg_match('/[йья]$/iu', $singular) => $stem . 'и',
            (bool) preg_match('/а$/iu', $singular) => $stem . 'ы',
            (bool) preg_match('/о$/iu', $singular) => $stem . 'а',
            (bool) preg_match('/е$/iu', $singular) => $stem . 'я',
            (bool) preg_match('/[гкхжчшщ]$/iu', $singular) => $singular . 'и',
            (bool) preg_match('/[бвдзлмнпрстфц]$/iu', $singular) => $singular . 'ы',
            default => $singular,
        };
    }

    /**
     * @return array<string, string>
     */
    private function words(Noun $noun): array
    {
        $one = $this->inSentence($noun->singular);
        $many = $this->inSentence($noun->plural);

        return [
            'one' => $one,
            'many' => $many,
            'object' => null !== $noun->objectSingular ? $this->inSentence($noun->objectSingular) : $this->accusative($one, $noun),
            'objects' => null !== $noun->objectPlural ? $this->inSentence($noun->objectPlural) : $many,
        ];
    }

    /**
     * Accusatif singulier d'un nom inanimé : seul le féminin change (« категория статьи » -> « категорию статьи »,
     * « целевая страница » -> « целевую страницу »). Les compléments qui suivent le nom restent invariables.
     */
    private function accusative(string $one, Noun $noun): string
    {
        if (!$noun->isFeminine()) {
            return $one;
        }

        $words = explode(' ', $one);

        foreach ($words as $index => $word) {
            $isAdjective = isset($words[$index + 1]) && preg_match('/(ая|яя)$/u', $word);
            $words[$index] = preg_replace(
                $isAdjective ? ['/ая$/u', '/яя$/u'] : ['/а$/u', '/я$/u'],
                $isAdjective ? ['ую', 'юю'] : ['у', 'ю'],
                $word
            );

            if (!$isAdjective) {
                break;
            }
        }

        return implode(' ', $words);
    }

    private function agree(Noun $noun, string $masculine, string $feminine, string $neuter): string
    {
        return match ($noun->gender) {
            Gender::Feminine => $feminine,
            Gender::Neuter => $neuter,
            default => $masculine,
        };
    }
}
