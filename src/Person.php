<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

/**
 * Грамматическое лицо глагола.
 */
enum Person: int
{
    /** Первое лицо: я / мы (I / we, ich / wir, je / nous, yo / nosotros). */
    case First = 1;

    /** Второе лицо: ты / вы (you, du / ihr, tu / vous, tú / vosotros). */
    case Second = 2;

    /** Третье лицо: он, она, оно / они (he, she, it / they, er / sie, il / ils, él / ellos). */
    case Third = 3;
}
