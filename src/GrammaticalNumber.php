<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

/**
 * Грамматическое число.
 */
enum GrammaticalNumber: string
{
    /** Единственное число. */
    case Singular = 'singular';

    /** Множественное число. */
    case Plural = 'plural';
}
