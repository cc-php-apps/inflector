<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\PluralRules;

/**
 * Числительные французского языка.
 *
 * Вигезимальная система: 70–79 — «soixante-dix…», 80 — «quatre-vingts», 90–99 —
 * «quatre-vingt-dix…». Единицы после десятков на «1» соединяются союзом «et»
 * («vingt et un»). Сотни — «cent»/«deux cents», тысяча — «mille» (без «un»,
 * неизменяемо). Дробь читается поразрядно после «virgule».
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class FrenchNumerals extends AbstractNumerals
{
    /** Крупные масштабы (с индексом триады): million, milliard. */
    private const BIG_SCALES = [2 => 'million', 3 => 'milliard'];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function negativeWord(): string
    {
        return 'moins';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function units(): array
    {
        return [
            1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq',
            6 => 'six', 7 => 'sept', 8 => 'huit', 9 => 'neuf',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function teens(): array
    {
        return [
            10 => 'dix', 11 => 'onze', 12 => 'douze', 13 => 'treize',
            14 => 'quatorze', 15 => 'quinze', 16 => 'seize',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function tensWords(): array
    {
        return [
            2 => 'vingt', 3 => 'trente', 4 => 'quarante', 5 => 'cinquante', 6 => 'soixante',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function hundreds(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function zero(): string
    {
        return 'zéro';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pointWord(): string
    {
        return 'virgule';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function group(int $value): string
    {
        $parts = [];
        $hundreds = intdiv($value, 100);
        $remainder = $value % 100;

        if ($hundreds === 1) {
            $parts[] = 'cent';
        } elseif ($hundreds !== 0) {
            $parts[] = ($this->units()[$hundreds] ?? '') . ' cent' . ($remainder === 0 ? 's' : '');
        }

        $tail = $this->belowHundred($remainder);

        if ($tail !== '') {
            $parts[] = $tail;
        }

        return implode(' ', $parts);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function belowHundred(int $value): string
    {
        if ($value <= 16) {
            // 0–16 не вигезимальны — базовая триадная логика (isset-проверка teens
            // и раздельные десятки/единицы) даёт верный результат, включая пустую
            // строку для нуля, без слияния карт через `??` (перестановка операндов
            // которого была бы эквивалентна).
            return parent::belowHundred($value);
        }

        if ($value <= 19) {
            return 'dix-' . $this->units()[$value - 10];
        }

        if ($value < 70) {
            return $this->tensUnits($value);
        }

        if ($value <= 79) {
            return $value === 71 ? 'soixante et onze' : 'soixante-' . $this->belowHundred($value - 60);
        }

        return $value === 80 ? 'quatre-vingts' : 'quatre-vingt-' . $this->belowHundred($value - 80);
    }

    /**
     * Записать словами 20–69: десятки, единицы через дефис, «et» для единицы 1.
     *
     * @param int $value значение 20–69
     *
     * @return string слова
     */
    private function tensUnits(int $value): string
    {
        $tens = $this->tensWords()[intdiv($value, 10)] ?? '';
        $units = $value % 10;

        if ($units === 0) {
            return $tens;
        }

        if ($units === 1) {
            return $tens . ' et ' . ($this->units()[1] ?? '');
        }

        return $tens . '-' . ($this->units()[$units] ?? '');
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function groupBeforeScale(int $group, int $index): string
    {
        if ($group === 1 && $index === 1) {
            return '';
        }

        // Для миллиона/миллиарда единица звучит «un» — совпадает с group(1),
        // поэтому отдельная ветка не нужна.
        return $this->group($group);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleWord(int $index, int $groupValue): string
    {
        if ($index === 1) {
            return 'mille';
        }

        $word = self::BIG_SCALES[$index] ?? '';

        return $word === '' ? '' : $word . (PluralRules::index('fr', $groupValue) === 0 ? '' : 's');
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleMultipliers(): array
    {
        return [
            'mille' => 1000,
            'million' => 1000000, 'millions' => 1000000,
            'milliard' => 1000000000, 'milliards' => 1000000000,
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function parseInteger(array $tokens): int
    {
        $values = $this->valueMap();
        $scales = $this->scaleMultipliers();
        $total = 0;
        $current = 0;
        $count = \count($tokens);

        for ($i = 0; $i < $count; ++$i) {
            $token = $tokens[$i];

            if ($token === 'quatre' && \in_array($tokens[$i + 1] ?? '', ['vingt', 'vingts'], true)) {
                $current += 80;
                ++$i;
            } elseif ($token === 'vingt' || $token === 'vingts') {
                $current += 20;
            } elseif ($token === 'cent' || $token === 'cents') {
                $current = ($current === 0 ? 1 : $current) * 100;
            } elseif (isset($scales[$token])) {
                $current = $current === 0 ? 1 : $current;
                $total += $current * $scales[$token];
                $current = 0;
            } elseif (isset($values[$token])) {
                $current += $values[$token];
            }
        }

        return $total + $current;
    }
}
