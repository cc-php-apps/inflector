<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

/**
 * Числительные английского языка.
 *
 * Целая часть — по триадам с масштабами (thousand, million, …) и дефисом между
 * десятками и единицами (`twenty-five`). Дробная часть читается поразрядно после
 * «point» (`point five six`). Использует общую триадную логику {@see AbstractNumerals}.
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class EnglishNumerals extends AbstractNumerals
{
    /** Множители масштабов для разбора. */
    private const SCALE_MULTIPLIERS = [
        'thousand' => 1000, 'million' => 1000000, 'billion' => 1000000000, 'trillion' => 1000000000000,
    ];

    /** Слова масштабов (индекс триады → слово). */
    private const SCALE_WORDS = [1 => 'thousand', 2 => 'million', 3 => 'billion', 4 => 'trillion'];

    #[\Override]
    public function negativeWord(): string
    {
        return 'minus';
    }

    #[\Override]
    protected function units(): array
    {
        return [
            1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five',
            6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine',
        ];
    }

    #[\Override]
    protected function teens(): array
    {
        return [
            10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen',
            15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen',
        ];
    }

    #[\Override]
    protected function tensWords(): array
    {
        return [
            2 => 'twenty', 3 => 'thirty', 4 => 'forty', 5 => 'fifty',
            6 => 'sixty', 7 => 'seventy', 8 => 'eighty', 9 => 'ninety',
        ];
    }

    #[\Override]
    protected function hundreds(): array
    {
        return [
            1 => 'one hundred', 2 => 'two hundred', 3 => 'three hundred', 4 => 'four hundred', 5 => 'five hundred',
            6 => 'six hundred', 7 => 'seven hundred', 8 => 'eight hundred', 9 => 'nine hundred',
        ];
    }

    #[\Override]
    protected function zero(): string
    {
        return 'zero';
    }

    #[\Override]
    protected function pointWord(): string
    {
        return 'point';
    }

    #[\Override]
    protected function scaleWord(int $index, int $groupValue): string
    {
        unset($groupValue);

        return self::SCALE_WORDS[$index] ?? '';
    }

    #[\Override]
    protected function scaleMultipliers(): array
    {
        return self::SCALE_MULTIPLIERS;
    }

    #[\Override]
    protected function hundredMarkers(): array
    {
        // «one hundred» пишется как фраза, но при разборе «hundred» — множитель 100.
        return ['hundred' => 100];
    }

    #[\Override]
    protected function negativeWords(): array
    {
        return ['minus', 'negative'];
    }
}
