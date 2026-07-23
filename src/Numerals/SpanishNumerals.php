<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\PluralRules;

/**
 * Числительные испанского языка.
 *
 * Числа 21–29 — слитные («veintiuno»), 31–99 соединяются союзом «y» («treinta y
 * uno»). Сотня отдельно — «cien», в составе — «ciento». Тысяча — «mil» (без «uno»),
 * миллион — «un millón»/«dos millones». Дробь читается поразрядно после «coma».
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class SpanishNumerals extends AbstractNumerals
{
    /** Слитные числа 20–29. */
    private const TWENTIES = [
        20 => 'veinte', 21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés',
        24 => 'veinticuatro', 25 => 'veinticinco', 26 => 'veintiséis',
        27 => 'veintisiete', 28 => 'veintiocho', 29 => 'veintinueve',
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function negativeWord(): string
    {
        return 'menos';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function units(): array
    {
        return [
            1 => 'uno', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco',
            6 => 'seis', 7 => 'siete', 8 => 'ocho', 9 => 'nueve',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function teens(): array
    {
        return [
            10 => 'diez', 11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce',
            15 => 'quince', 16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function tensWords(): array
    {
        // 20–29 образуются слитно через self::TWENTIES, поэтому десяток «veinte»
        // здесь не нужен (иначе он был бы недостижимым при образовании и дублировал
        // бы разбор из twentiesMap).
        return [
            3 => 'treinta', 4 => 'cuarenta', 5 => 'cincuenta',
            6 => 'sesenta', 7 => 'setenta', 8 => 'ochenta', 9 => 'noventa',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function hundreds(): array
    {
        return [
            1 => 'ciento', 2 => 'doscientos', 3 => 'trescientos', 4 => 'cuatrocientos', 5 => 'quinientos',
            6 => 'seiscientos', 7 => 'setecientos', 8 => 'ochocientos', 9 => 'novecientos',
        ];
    }


    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function zero(): string
    {
        return 'cero';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pointWord(): string
    {
        return 'coma';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function group(int $value): string
    {
        // Ровно сто — «cien»; в составе — «ciento» (ciento uno).
        if ($value === 100) {
            return 'cien';
        }

        return parent::group($value);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function belowHundred(int $value): string
    {
        if (isset($this->teens()[$value])) {
            return $this->teens()[$value];
        }

        if (isset(self::TWENTIES[$value])) {
            return self::TWENTIES[$value];
        }

        $tens = $this->tensWords()[intdiv($value, 10)] ?? '';
        $units = $this->units()[$value % 10] ?? '';

        if ($tens !== '' && $units !== '') {
            return $tens . ' y ' . $units;
        }

        return $tens !== '' ? $tens : $units;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function groupBeforeScale(int $group, int $index): string
    {
        // «mil» без «uno»; «un millón» с «un».
        if ($group === 1 && $index === 1) {
            return '';
        }

        if ($group === 1 && $index === 2) {
            return 'un';
        }

        return $this->group($group);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleWord(int $index, int $groupValue): string
    {
        if ($index === 1) {
            return 'mil';
        }

        if ($index === 2) {
            return PluralRules::index('es', $groupValue) === 0 ? 'millón' : 'millones';
        }

        return '';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleMultipliers(): array
    {
        return ['mil' => 1000, 'millón' => 1000000, 'millones' => 1000000];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function valueMap(): array
    {
        return parent::valueMap() + $this->twentiesMap() + ['cien' => 100];
    }

    /**
     * Карта слитных двадцатых для разбора.
     *
     * @return array<string, int> слово → значение
     */
    private function twentiesMap(): array
    {
        return array_flip(self::TWENTIES);
    }
}
