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
        $words = preg_split('/[^a-z]+/i', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY);
        $words = $words === false ? [] : $words;

        /** @var array<string, int> $votes */
        $votes = [];

        foreach ($words as $word) {
            if (isset(self::STOP_WORDS[$word])) {
                $language = self::STOP_WORDS[$word]->value;
                $votes[$language] = ($votes[$language] ?? 0) + 1;
            }
        }

        if ($votes === []) {
            return Language::English;
        }

        arsort($votes);

        return Language::from(array_key_first($votes));
    }
}
