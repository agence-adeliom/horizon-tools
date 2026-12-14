<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels\Grammar;

use Adeliom\HorizonTools\Labels\Noun;

/**
 * Libellés d'un post-type (register_post_type) et d'une taxonomie (register_taxonomy) dans une langue.
 */
abstract class AbstractGrammar
{
    /**
     * @return array<string, string>
     */
    abstract public function postType(Noun $noun): array;

    /**
     * @return array<string, string>
     */
    abstract public function taxonomy(Noun $noun): array;

    /**
     * Pluriel proposé par défaut dans make:posttype et make:taxonomy : une simple suggestion, à corriger.
     */
    abstract public function suggestPlural(string $singular): string;

    /**
     * Forme du nom au milieu d'une phrase : première lettre en minuscule, sauf pour un sigle (« FAQ »).
     */
    protected function inSentence(string $value): string
    {
        if (preg_match('/^\p{Lu}\p{Lu}/u', $value)) {
            return $value;
        }

        return mb_strtolower(mb_substr($value, 0, 1)) . mb_substr($value, 1);
    }

    /**
     * Vrai si le nom commence par une voyelle ou un h, une fois en minuscule.
     */
    protected function startsWithVowelOrH(string $value): bool
    {
        return (bool) preg_match('/^[aeiouyhàâäéèêëîïìôöòùûü]/iu', $value);
    }
}
