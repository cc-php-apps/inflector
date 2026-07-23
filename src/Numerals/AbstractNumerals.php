<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\Contract\NumeralsInterface;

/**
 * Базовые числительные: общая триадная логика записи и разбора чисел.
 *
 * Целая часть разбивается на триады (по три цифры) и собирается со словами
 * масштабов (тысяча, миллион…). Дробная часть по умолчанию читается поразрядно
 * после разделителя ({@see pointWord()}), как в английском. Языковые отличия
 * (таблицы слов, порядок «десятки-единицы», словослияние, вигезимальность)
 * задаются переопределяемыми методами.
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
abstract class AbstractNumerals implements NumeralsInterface
{
    use TokenPartitioning;


    /**
     * Единицы 1–9: цифра → слово.
     *
     * @return array<int, string>
     */
    abstract protected function units(): array;

    /**
     * Числа 10–19: значение → слово.
     *
     * @return array<int, string>
     */
    abstract protected function teens(): array;

    /**
     * Десятки: цифра десятков (2–9) → слово.
     *
     * @return array<int, string>
     */
    abstract protected function tensWords(): array;

    /**
     * Сотни: цифра сотен (1–9) → слово/фраза («two hundred», «doscientos»).
     *
     * @return array<int, string>
     */
    abstract protected function hundreds(): array;

    /**
     * Слово масштаба в согласованной форме.
     *
     * @param int $index номер триады (0 — без масштаба)
     * @param int $groupValue значение триады (для форм множественного числа)
     *
     * @return string слово масштаба (пустая строка для единиц)
     */
    abstract protected function scaleWord(int $index, int $groupValue): string;

    /**
     * Множители масштабов для разбора: слово → множитель.
     *
     * @return array<string, int> слово масштаба → множитель
     */
    abstract protected function scaleMultipliers(): array;

    /**
     * Слово «ноль».
     *
     * @return string слово «ноль» на языке стратегии
     */
    abstract protected function zero(): string;

    /**
     * Слово-разделитель дробной части («point», «целых»…).
     *
     * @return string слово-разделитель целой и дробной частей
     */
    abstract protected function pointWord(): string;

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function integer(string $digits): string
    {
        $digits = ltrim($digits, '0');

        if ($digits === '') {
            return $this->zero();
        }

        $words = [];

        foreach (array_reverse($this->splitGroups($digits), true) as $index => $group) {
            if ($group === 0) {
                continue;
            }

            $words[] = $this->groupBeforeScale($group, $index);
            $scale = $this->scaleWord($index, $group);

            if ($scale !== '') {
                $words[] = $scale;
            }
        }

        return $this->finalizeInteger(array_filter($words, static fn (string $w): bool => $w !== ''));
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function fraction(string $integerDigits, string $fractionDigits): string
    {
        $names = [$this->zero(), ...$this->units()];
        $spoken = array_map(
            // intval (а не приведение (int)) — приведение к числовому ключу
            // массива семантически неотличимо от прямого доступа (эквивалентный мутант).
            static fn (string $digit): string => $names[intval($digit)] ?? '',
            str_split($fractionDigits),
        );

        return $this->integer($integerDigits) . ' ' . $this->pointWord() . ' ' . implode(' ', $spoken);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function parse(string $words): string
    {
        $tokens = preg_split('/[\s-]+/', $this->normalize($words), -1, PREG_SPLIT_NO_EMPTY);
        $tokens = \is_array($tokens) ? $tokens : [];

        // Слово-отрицание не входит ни в одну карту значений и игнорируется
        // разбором, поэтому его достаточно отметить флагом, не удаляя из токенов.
        $negative = \in_array($tokens[0] ?? '', $this->negativeWords(), true);

        [$integerTokens, $fractionTokens] = $this->partitionAtToken($tokens, $this->pointWord());

        $canonical = \in_array($this->pointWord(), $tokens, true)
            ? $this->parseFraction($integerTokens, $fractionTokens)
            : (string) $this->parseInteger($integerTokens);

        return $negative ? '-' . $canonical : $canonical;
    }

    /**
     * Слова, обозначающие отрицание при разборе (по умолчанию — {@see negativeWord()}).
     *
     * @return non-empty-list<string>
     */
    protected function negativeWords(): array
    {
        return [$this->negativeWord()];
    }

    /**
     * Нормализовать строку слов перед разбором (регистр, пробелы).
     *
     * @param string $words исходная строка
     *
     * @return string нормализованная строка
     */
    private function normalize(string $words): string
    {
        // trim не нужен: preg_split по /[\s-]+/ с PREG_SPLIT_NO_EMPTY
        // отбрасывает пустые токены от краевых пробелов.
        return mb_strtolower($words);
    }

    /**
     * Слово(а) триады перед словом масштаба (хук для «mil», «o mie» и т. п.).
     *
     * @param int $group значение триады
     * @param int $index номер триады (0 — единицы)
     *
     * @return string слова триады (пустая строка — опустить)
     */
    protected function groupBeforeScale(int $group, int $index): string
    {
        unset($index);

        return $this->group($group);
    }

    /**
     * Собрать итоговую запись целого из непустых слов (хук для союзов).
     *
     * @param array<int, string> $words непустые слова (порядок сохранён)
     *
     * @return string целое словами
     */
    private function finalizeInteger(array $words): string
    {
        return implode(' ', $words);
    }

    /**
     * Записать словами триаду 1–999.
     *
     * @param int $value значение триады (0–999)
     *
     * @return string триада словами
     */
    protected function group(int $value): string
    {
        $parts = [];
        $hundreds = intdiv($value, 100);
        $remainder = $value % 100;

        if (isset($this->hundreds()[$hundreds])) {
            $parts[] = $this->hundreds()[$hundreds];
        }

        $tail = $this->belowHundred($remainder);

        if ($tail !== '') {
            $parts[] = $tail;
        }

        return implode(' ', $parts);
    }

    /**
     * Записать словами число 0–99.
     *
     * @param int $value значение 0–99
     *
     * @return string слова (пустая строка для нуля)
     */
    protected function belowHundred(int $value): string
    {
        if (isset($this->teens()[$value])) {
            return $this->teens()[$value];
        }

        $tens = $this->tensWords()[intdiv($value, 10)] ?? '';
        $units = $this->units()[$value % 10] ?? '';

        if ($tens !== '' && $units !== '') {
            return $this->joinTensUnits($tens, $units);
        }

        return $tens !== '' ? $tens : $units;
    }

    /**
     * Соединить десятки и единицы (по умолчанию — через дефис, как в английском).
     *
     * @param string $tens слово десятков
     * @param string $units слово единиц
     *
     * @return string соединённая форма
     */
    protected function joinTensUnits(string $tens, string $units): string
    {
        return $tens . '-' . $units;
    }

    /**
     * Разбить строку цифр на триады, младшая — с индексом 0.
     *
     * @param string $digits цифры
     *
     * @return array<int, int> триады по индексам
     */
    private function splitGroups(string $digits): array
    {
        $groups = [];
        $index = 0;

        while ($digits !== '') {
            // substr(-3) на строке ≤3 символов возвращает её целиком —
            // отдельная проверка длины была бы избыточной.
            $chunk = substr($digits, -3);
            $groups[$index] = (int) $chunk;
            $digits = substr($digits, 0, -\strlen($chunk));
            ++$index;
        }

        return $groups;
    }

    /**
     * Собрать дробь из токенов целой и дробной частей.
     *
     * @param list<string> $integerTokens токены целой части
     * @param list<string> $fractionTokens токены дробной части (поразрядно)
     *
     * @return string каноническая строка дроби
     */
    private function parseFraction(array $integerTokens, array $fractionTokens): string
    {
        $integer = $this->parseInteger($integerTokens);
        $digitWords = array_flip([$this->zero(), ...$this->units()]);
        $fraction = '';

        foreach ($fractionTokens as $token) {
            if (isset($digitWords[$token])) {
                $fraction .= $digitWords[$token];
            }
        }

        return $integer . '.' . ($fraction === '' ? '0' : $fraction);
    }

    /**
     * Разобрать токены целого числа в значение.
     *
     * @param list<string> $tokens токены
     *
     * @return int значение
     */
    protected function parseInteger(array $tokens): int
    {
        $values = $this->valueMap();
        $scales = $this->scaleMultipliers();
        $hundredWords = $this->hundredMarkers();
        $total = 0;
        $current = 0;

        foreach ($tokens as $token) {
            if (isset($values[$token])) {
                $current += $values[$token];

                continue;
            }

            if (isset($hundredWords[$token])) {
                $current = ($current === 0 ? 1 : $current) * $hundredWords[$token];

                continue;
            }

            if (isset($scales[$token])) {
                $current = $current === 0 ? 1 : $current;
                $total += $current * $scales[$token];
                $current = 0;
            }
        }

        return $total + $current;
    }

    /**
     * Слова-маркеры сотен для разбора: слово → множитель (языки со словом «сто»
     * переопределяют, задавая множитель 100).
     *
     * @return array<string, int> маркер → множитель
     */
    protected function hundredMarkers(): array
    {
        return [];
    }

    /**
     * Карта «слово → значение» для единиц, чисел 10–19, десятков и сотен.
     *
     * @return array<string, int> значения
     */
    protected function valueMap(): array
    {
        $map = [];

        foreach ($this->units() as $value => $word) {
            $map[$word] = $value;
        }

        foreach ($this->teens() as $value => $word) {
            $map[$word] = $value;
        }

        foreach ($this->tensWords() as $tens => $word) {
            $map[$word] = $tens * 10;
        }

        foreach ($this->hundreds() as $hundreds => $word) {
            $map[$word] = $hundreds * 100;
        }

        return $map;
    }
}
