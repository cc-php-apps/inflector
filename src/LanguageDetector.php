<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

/**
 * Автоматическое определение языка текста.
 *
 * Каскад признаков: кириллица однозначно указывает на русский; уникальная
 * диакритика — на немецкий (ß, ä, ö, ü), испанский (ñ, ¿, ¡, á/í/ó/ú) или
 * французский (ç, œ, à/è/ê и другие циркумфлексы); для чистой латиницы без
 * диакритики используются частотные служебные слова. По умолчанию — английский.
 */
final class LanguageDetector
{
    /**
     * Частотные служебные слова: слово → язык.
     */
    private const STOP_WORDS = [
        'the' => Language::English, 'and' => Language::English, 'is' => Language::English,
        'of' => Language::English, 'with' => Language::English,
        'der' => Language::German, 'die' => Language::German, 'das' => Language::German,
        'und' => Language::German, 'ist' => Language::German, 'nicht' => Language::German,
        'le' => Language::French, 'les' => Language::French, 'des' => Language::French,
        'et' => Language::French, 'est' => Language::French, 'dans' => Language::French,
        'los' => Language::Spanish, 'las' => Language::Spanish, 'una' => Language::Spanish,
        'que' => Language::Spanish, 'para' => Language::Spanish, 'pero' => Language::Spanish,
    ];

    /**
     * Определить язык текста.
     *
     * @param string $text слово или фраза
     *
     * @return Language распознанный язык (по умолчанию — английский)
     */
    public function detect(string $text): Language
    {
        if (preg_match('/[а-яё]/iu', $text) === 1) {
            return Language::Russian;
        }

        if (preg_match('/[ßäöü]/iu', $text) === 1) {
            return Language::German;
        }

        if (preg_match('/[ñ¿¡]|[áíóú]/iu', $text) === 1) {
            return Language::Spanish;
        }

        if (preg_match('/[çœàâêîôûèùëï]/iu', $text) === 1) {
            return Language::French;
        }

        return $this->detectByStopWords($text);
    }

    /**
     * Определить язык по частотным служебным словам (для текста без диакритики).
     */
    private function detectByStopWords(string $text): Language
    {
        // Служебные слова — ASCII, поэтому байтового strtolower достаточно.
        $words = preg_split('/[^a-z]+/i', strtolower($text), -1, PREG_SPLIT_NO_EMPTY);

        $matched = [];

        foreach (\is_array($words) ? $words : [] as $word) {
            if (isset(self::STOP_WORDS[$word])) {
                $matched[] = self::STOP_WORDS[$word]->value;
            }
        }

        if ($matched === []) {
            return Language::English;
        }

        $votes = array_count_values($matched);
        arsort($votes);

        return Language::from(array_key_first($votes));
    }
}
