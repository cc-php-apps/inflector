<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

use CloudCastle\Inflector\Contract\NumeralsInterface;
use CloudCastle\Inflector\Numerals\BulgarianNumerals;
use CloudCastle\Inflector\Numerals\EnglishNumerals;
use CloudCastle\Inflector\Numerals\FrenchNumerals;
use CloudCastle\Inflector\Numerals\GermanNumerals;
use CloudCastle\Inflector\Numerals\PolishNumerals;
use CloudCastle\Inflector\Numerals\RomanianNumerals;
use CloudCastle\Inflector\Numerals\RussianNumerals;
use CloudCastle\Inflector\Numerals\SpanishNumerals;

/**
 * Перевод чисел в слова и обратно по правилам языка.
 *
 * Поддерживает целые числа со знаком и десятичные дроби: `125` → «сто двадцать
 * пять», `378.56` → «триста семьдесят восемь целых пятьдесят шесть сотых» и
 * обратный разбор. Дробные значения принимаются строкой, чтобы избежать потери
 * точности при работе с `float`.
 *
 * @api
 */
final class NumberConverter
{
    private readonly NumeralsInterface $numerals;

    /**
     * @param Language $language язык числительных
     */
    public function __construct(Language $language)
    {
        // Исчерпывающий match без default: добавление языка в enum Language
        // потребует реализации числительных здесь (проверяется анализатором).
        $this->numerals = match ($language) {
            Language::Russian => new RussianNumerals(),
            Language::English => new EnglishNumerals(),
            Language::German => new GermanNumerals(),
            Language::Polish => new PolishNumerals(),
            Language::Bulgarian => new BulgarianNumerals(),
            Language::Romanian => new RomanianNumerals(),
            Language::Spanish => new SpanishNumerals(),
            Language::French => new FrenchNumerals(),
        };
    }

    /**
     * Записать число словами.
     *
     * @param int|float|string $number число (дроби лучше строкой для точности)
     *
     * @return string число словами
     */
    public function toWords(int|float|string $number): string
    {
        $text = $this->normalize($number);
        $negative = str_starts_with($text, '-');
        $text = ltrim($text, '-');

        [$integer, $fraction] = $this->split($text);

        $words = $fraction === null
            ? $this->numerals->integer($integer)
            : $this->numerals->fraction($integer, $fraction);

        return $negative ? $this->numerals->negativeWord() . ' ' . $words : $words;
    }

    /**
     * Разобрать число, записанное словами, в числовое значение.
     *
     * @param string $words число словами
     *
     * @return int|float целое или дробное значение
     */
    public function toNumber(string $words): int|float
    {
        $canonical = $this->numerals->parse($words);

        return str_contains($canonical, '.') ? (float) $canonical : (int) $canonical;
    }

    /**
     * Привести число к канонической строке цифр (со знаком и точкой).
     *
     * @param int|float|string $number исходное число
     *
     * @return string нормализованная строка
     */
    private function normalize(int|float|string $number): string
    {
        if (\is_int($number)) {
            return (string) $number;
        }

        if (\is_float($number)) {
            // Незначащие нули и завершающую точку отбрасывает split().
            return sprintf('%.10F', $number);
        }

        return trim($number);
    }

    /**
     * Разделить строку на целую и дробную части (незначащие нули отброшены).
     *
     * @param string $text строка вида `378.56`
     *
     * @return array{string, string|null} целая часть и дробная (или null)
     */
    private function split(string $text): array
    {
        $dot = strpos($text, '.');

        if ($dot === false) {
            return [$text, null];
        }

        $integer = substr($text, 0, $dot);
        $fraction = rtrim(substr($text, $dot + 1), '0');

        return [$integer === '' ? '0' : $integer, $fraction === '' ? null : $fraction];
    }
}
