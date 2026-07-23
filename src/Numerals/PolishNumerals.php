<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\PluralRules;

/**
 * Числительные польского языка.
 *
 * Триады соединяются пробелом без союза; слова масштабов согласуются по числу
 * (tysiąc/tysiące/tysięcy) через {@see PluralRules}; перед масштабом единица
 * опускается («tysiąc», «milion»). Дробь читается поразрядно после «przecinek».
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class PolishNumerals extends AbstractNumerals
{
    /** Формы масштабов one/few/many по номеру триады. */
    private const SCALE_FORMS = [
        1 => ['tysiąc', 'tysiące', 'tysięcy'],
        2 => ['milion', 'miliony', 'milionów'],
        3 => ['miliard', 'miliardy', 'miliardów'],
        4 => ['bilion', 'biliony', 'bilionów'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function negativeWord(): string
    {
        return 'minus';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function units(): array
    {
        return [
            1 => 'jeden', 2 => 'dwa', 3 => 'trzy', 4 => 'cztery', 5 => 'pięć',
            6 => 'sześć', 7 => 'siedem', 8 => 'osiem', 9 => 'dziewięć',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function teens(): array
    {
        return [
            10 => 'dziesięć', 11 => 'jedenaście', 12 => 'dwanaście', 13 => 'trzynaście',
            14 => 'czternaście', 15 => 'piętnaście', 16 => 'szesnaście',
            17 => 'siedemnaście', 18 => 'osiemnaście', 19 => 'dziewiętnaście',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function tensWords(): array
    {
        return [
            2 => 'dwadzieścia', 3 => 'trzydzieści', 4 => 'czterdzieści', 5 => 'pięćdziesiąt',
            6 => 'sześćdziesiąt', 7 => 'siedemdziesiąt', 8 => 'osiemdziesiąt', 9 => 'dziewięćdziesiąt',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function hundreds(): array
    {
        return [
            1 => 'sto', 2 => 'dwieście', 3 => 'trzysta', 4 => 'czterysta', 5 => 'pięćset',
            6 => 'sześćset', 7 => 'siedemset', 8 => 'osiemset', 9 => 'dziewięćset',
        ];
    }


    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function zero(): string
    {
        return 'zero';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pointWord(): string
    {
        return 'przecinek';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function joinTensUnits(string $tens, string $units): string
    {
        return $tens . ' ' . $units;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function groupBeforeScale(int $group, int $index): string
    {
        // Перед масштабом единица не произносится: «tysiąc», «milion».
        if ($group === 1 && $index >= 1) {
            return '';
        }

        return $this->group($group);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleWord(int $index, int $groupValue): string
    {
        $forms = self::SCALE_FORMS[$index] ?? null;

        return $forms === null ? '' : $forms[PluralRules::index('pl', $groupValue)];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleMultipliers(): array
    {
        $map = [];

        foreach (self::SCALE_FORMS as $index => $forms) {
            foreach ($forms as $form) {
                $map[$form] = 1000 ** $index;
            }
        }

        return $map;
    }
}
