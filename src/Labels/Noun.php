<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels;

use InvalidArgumentException;

/**
 * Nom d'un post-type ou d'une taxonomie dans une langue : singulier, pluriel et ce que la grammaire de cette
 * langue doit savoir (genre, élision, forme complément). Se crée avec Noun::fr(), Noun::en(), Noun::de(), Noun::es(),
 * Noun::it(), Noun::ru() ou Noun::ar().
 */
final class Noun
{
    public const LANGUAGES = ['fr', 'en', 'de', 'es', 'it', 'ru', 'ar'];

    /**
     * @param bool|null $elision Français et italien : élision devant le nom (« l'offre », « l'hotel »), déduite de
     *                           l'initiale par défaut ; false pour un h aspiré (« le héros »). Anglais : « an »
     *                           plutôt que « a », déduit de l'initiale par défaut.
     * @param string|null $objectSingular Singulier quand le nom est complément : accusatif russe, forme définie arabe.
     *                                    Déduit par la grammaire par défaut.
     * @param string|null $objectPlural   La même forme au pluriel.
     */
    private function __construct(
        public readonly string $language,
        public readonly string $singular,
        public readonly string $plural,
        public readonly ?Gender $gender = null,
        public readonly ?bool $elision = null,
        public readonly ?string $objectSingular = null,
        public readonly ?string $objectPlural = null
    ) {
        if ('' === trim($singular) || '' === trim($plural)) {
            throw new InvalidArgumentException('A noun needs a singular and a plural.');
        }

        if (Gender::Neuter === $gender && !in_array($language, ['de', 'ru'], true)) {
            throw new InvalidArgumentException(sprintf('The neuter gender does not exist in "%s".', $language));
        }
    }

    public static function fr(string $singular, string $plural, Gender $gender, ?bool $elision = null): self
    {
        return new self('fr', $singular, $plural, $gender, $elision);
    }

    public static function en(string $singular, string $plural, ?bool $an = null): self
    {
        return new self('en', $singular, $plural, null, $an);
    }

    public static function de(string $singular, string $plural, Gender $gender): self
    {
        return new self('de', $singular, $plural, $gender);
    }

    public static function es(string $singular, string $plural, Gender $gender): self
    {
        return new self('es', $singular, $plural, $gender);
    }

    public static function it(string $singular, string $plural, Gender $gender, ?bool $elision = null): self
    {
        return new self('it', $singular, $plural, $gender, $elision);
    }

    /**
     * @param string|null $accusative       À fournir pour un nom de personne (« автора ») ou un féminin irrégulier.
     * @param string|null $accusativePlural À fournir pour un nom de personne (« авторов »).
     */
    public static function ru(
        string $singular,
        string $plural,
        Gender $gender,
        ?string $accusative = null,
        ?string $accusativePlural = null
    ): self {
        return new self('ru', $singular, $plural, $gender, null, $accusative, $accusativePlural);
    }

    /**
     * Le singulier et le pluriel s'écrivent sans article : « مقال », « مقالات ».
     *
     * @param string|null $definite       À fournir pour un nom suivi d'un adjectif (« الصفحة الرئيسية »).
     * @param string|null $definitePlural Idem, et pour un pluriel en « ون », au cas indirect (« المؤلفين »).
     */
    public static function ar(
        string $singular,
        string $plural,
        Gender $gender,
        ?string $definite = null,
        ?string $definitePlural = null
    ): self {
        return new self('ar', $singular, $plural, $gender, null, $definite, $definitePlural);
    }

    public function isFeminine(): bool
    {
        return Gender::Feminine === $this->gender;
    }
}
