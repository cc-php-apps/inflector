<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\PluralRules;

/**
 * Числительные румынского языка.
 *
 * Десятки и единицы соединяются союзом «și» («douăzeci și unu»). Масштабы имеют
 * форму единственного/множественного (mie/mii, milion/milioane); перед ними
 * единица выражается артиклем «o» (o mie) или «un» (un milion), а двойка — «două».
 * Дробь читается поразрядно после «virgulă».
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class RomanianNumerals extends AbstractNumerals
{
    /** Формы масштабов one/other по номеру триады. */
    private const SCALE_FORMS = [
        1 => ['mie', 'mii'],
        2 => ['milion', 'milioane'],
        3 => ['miliard', 'miliarde'],
        4 => ['trilion', 'trilioane'],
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
            1 => 'unu', 2 => 'doi', 3 => 'trei', 4 => 'patru', 5 => 'cinci',
            6 => 'șase', 7 => 'șapte', 8 => 'opt', 9 => 'nouă',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function teens(): array
    {
        return [
            10 => 'zece', 11 => 'unsprezece', 12 => 'doisprezece', 13 => 'treisprezece',
            14 => 'paisprezece', 15 => 'cincisprezece', 16 => 'șaisprezece',
            17 => 'șaptesprezece', 18 => 'optsprezece', 19 => 'nouăsprezece',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function tensWords(): array
    {
        return [
            2 => 'douăzeci', 3 => 'treizeci', 4 => 'patruzeci', 5 => 'cincizeci',
            6 => 'șaizeci', 7 => 'șaptezeci', 8 => 'optzeci', 9 => 'nouăzeci',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function hundreds(): array
    {
        return [
            1 => 'o sută', 2 => 'două sute', 3 => 'trei sute', 4 => 'patru sute', 5 => 'cinci sute',
            6 => 'șase sute', 7 => 'șapte sute', 8 => 'opt sute', 9 => 'nouă sute',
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
        return 'virgulă';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function joinTensUnits(string $tens, string $units): string
    {
        return $tens . ' și ' . $units;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function groupBeforeScale(int $group, int $index): string
    {
        if ($group === 1 && $index >= 1) {
            return $index === 1 ? 'o' : 'un';
        }

        if ($group === 2 && $index >= 1) {
            return 'două';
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

        return $forms === null ? '' : $forms[PluralRules::index('ro', $groupValue) === 0 ? 0 : 1];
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

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function valueMap(): array
    {
        return parent::valueMap() + ['două' => 2];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function hundredMarkers(): array
    {
        // Сотни — двусловные («o sută», «două sute»): при разборе «sută»/«sute»
        // умножают текущую группу на сто.
        return ['sută' => 100, 'sute' => 100];
    }
}
