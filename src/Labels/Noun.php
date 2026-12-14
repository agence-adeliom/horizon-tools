<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels;

use InvalidArgumentException;

/**
 * Nom d'un post-type ou d'une taxonomie dans une langue : singulier, pluriel et ce que la grammaire de cette
 * langue doit savoir (genre, élision). Se crée avec Noun::fr(), Noun::en(), Noun::de(), Noun::es() ou Noun::it().
 */
final class Noun
{
    public const LANGUAGES = ['fr', 'en', 'de', 'es', 'it'];

    /**
     * @param bool|null $elision Français et italien : élision devant le nom (« l'offre », « l'hotel »), déduite de
     *                           l'initiale par défaut ; false pour un h aspiré (« le héros »). Anglais : « an »
     *                           plutôt que « a », déduit de l'initiale par défaut.
     */
    private function __construct(
        public readonly string $language,
        public readonly string $singular,
        public readonly string $plural,
        public readonly ?Gender $gender = null,
        public readonly ?bool $elision = null
    ) {
        if ('' === trim($singular) || '' === trim($plural)) {
            throw new InvalidArgumentException('A noun needs a singular and a plural.');
        }

        if (Gender::Neuter === $gender && 'de' !== $language) {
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

    public function isFeminine(): bool
    {
        return Gender::Feminine === $this->gender;
    }
}
