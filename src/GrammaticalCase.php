<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

/**
 * Грамматические падежи.
 *
 * Русский использует все шесть; немецкий — первые четыре (Nominativ, Genitiv,
 * Dativ, Akkusativ). Английский, французский и испанский существительные
 * по падежам не изменяются — для них склонение возвращает исходную форму.
 */
enum GrammaticalCase: string
{
    /** Именительный: кто? что? (Nominativ) */
    case Nominative = 'nominative';

    /** Родительный: кого? чего? (Genitiv) */
    case Genitive = 'genitive';

    /** Дательный: кому? чему? (Dativ) */
    case Dative = 'dative';

    /** Винительный: кого? что? (Akkusativ) */
    case Accusative = 'accusative';

    /** Творительный: кем? чем? (только русский) */
    case Instrumental = 'instrumental';

    /** Предложный: о ком? о чём? (только русский) */
    case Prepositional = 'prepositional';
}
