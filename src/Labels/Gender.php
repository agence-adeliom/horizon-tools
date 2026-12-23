<?php

declare(strict_types=1);

namespace Adeliom\HorizonTools\Labels;

/**
 * Genre grammatical d'un nom (pas celui d'une personne) : « offre » est féminin, « article » masculin.
 * Le neutre n'existe qu'en allemand et en russe.
 */
enum Gender: string
{
    case Feminine = 'f';
    case Masculine = 'm';
    case Neuter = 'n';
}
