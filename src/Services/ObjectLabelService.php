<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Services;

use Adeliom\HorizonTools\Labels\Grammar\AbstractGrammar;
use Adeliom\HorizonTools\Labels\Grammar\ArabicGrammar;
use Adeliom\HorizonTools\Labels\Grammar\EnglishGrammar;
use Adeliom\HorizonTools\Labels\Grammar\FrenchGrammar;
use Adeliom\HorizonTools\Labels\Grammar\GermanGrammar;
use Adeliom\HorizonTools\Labels\Grammar\ItalianGrammar;
use Adeliom\HorizonTools\Labels\Grammar\RussianGrammar;
use Adeliom\HorizonTools\Labels\Grammar\SpanishGrammar;
use Adeliom\HorizonTools\Labels\Noun;
use InvalidArgumentException;

/**
 * Libellés complets d'un post-type ou d'une taxonomie (les « object labels » de WordPress), dans la langue du
 * back-office, avec les articles et les accords de cette langue.
 *
 * 'labels' => ObjectLabelService::postType(
 *     Noun::fr('Offre', 'Offres', Gender::Feminine),
 *     Noun::en('Job offer', 'Job offers'),
 * )
 *
 * La langue suit determine_locale() (langue de l'utilisateur dans le back-office). Sans nom dans cette langue,
 * le premier nom fourni sert de repli.
 */
final class ObjectLabelService
{
    /** @var array<string, class-string<AbstractGrammar>> */
    private const GRAMMARS = [
        'fr' => FrenchGrammar::class,
        'en' => EnglishGrammar::class,
        'de' => GermanGrammar::class,
        'es' => SpanishGrammar::class,
        'it' => ItalianGrammar::class,
        'ru' => RussianGrammar::class,
        'ar' => ArabicGrammar::class,
    ];

    /**
     * Les 29 libellés d'un post-type (register_post_type).
     *
     * @return array<string, string>
     */
    public static function postType(Noun ...$nouns): array
    {
        $noun = self::nounForLocale($nouns);

        return self::grammar($noun->language)->postType($noun);
    }

    /**
     * Les 22 libellés d'une taxonomie (register_taxonomy).
     *
     * @return array<string, string>
     */
    public static function taxonomy(Noun ...$nouns): array
    {
        $noun = self::nounForLocale($nouns);

        return self::grammar($noun->language)->taxonomy($noun);
    }

    /**
     * Pluriel proposé par make:posttype et make:taxonomy, selon la langue.
     */
    public static function suggestPlural(string $singular, string $language = 'fr'): string
    {
        return self::grammar($language)->suggestPlural(trim($singular));
    }

    /**
     * Vrai si le nom commence par un h : en français et en italien, il faut alors savoir s'il est aspiré.
     */
    public static function startsWithH(string $singular): bool
    {
        return (bool) preg_match('/^h/iu', trim($singular));
    }

    /**
     * Le nom dans la langue du back-office, sinon le premier fourni.
     *
     * @param array<Noun> $nouns
     */
    public static function nounForLocale(array $nouns, ?string $locale = null): Noun
    {
        if ([] === $nouns) {
            throw new InvalidArgumentException('ObjectLabelService needs at least one noun.');
        }

        $locale ??= function_exists('determine_locale') ? determine_locale() : 'fr_FR';
        $language = strtolower(substr($locale, 0, 2));

        foreach ($nouns as $noun) {
            if ($noun->language === $language) {
                return $noun;
            }
        }

        return reset($nouns);
    }

    private static function grammar(string $language): AbstractGrammar
    {
        $class = self::GRAMMARS[$language] ?? throw new InvalidArgumentException(sprintf('No label grammar for "%s".', $language));

        return new $class();
    }
}
