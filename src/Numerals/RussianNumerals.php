<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\Contract\NumeralsInterface;
use CloudCastle\Inflector\PluralRules;

/**
 * Числительные русского языка: число ↔ слова в обе стороны.
 *
 * Поддерживает целые (со знаком) и десятичные дроби с согласованием разрядов
 * («одна тысяча», «две тысячи», «пять тысяч») и дробной части («пятьдесят шесть
 * сотых»). Выбор формы масштаба и разряда опирается на {@see PluralRules}.
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class RussianNumerals implements NumeralsInterface
{
    use TokenPartitioning;

    /** Единицы мужского рода (1–9). */
    private const UNITS = [
        1 => 'один', 2 => 'два', 3 => 'три', 4 => 'четыре', 5 => 'пять',
        6 => 'шесть', 7 => 'семь', 8 => 'восемь', 9 => 'девять',
    ];

    /** Единицы женского рода (для тысяч и дробей): переопределяют 1 и 2. */
    private const UNITS_FEMININE = [1 => 'одна', 2 => 'две'];

    /** Числа 10–19. */
    private const TEENS = [
        0 => 'десять', 1 => 'одиннадцать', 2 => 'двенадцать', 3 => 'тринадцать',
        4 => 'четырнадцать', 5 => 'пятнадцать', 6 => 'шестнадцать',
        7 => 'семнадцать', 8 => 'восемнадцать', 9 => 'девятнадцать',
    ];

    /** Десятки (индекс — цифра десятков). */
    private const TENS = [
        2 => 'двадцать', 3 => 'тридцать', 4 => 'сорок', 5 => 'пятьдесят',
        6 => 'шестьдесят', 7 => 'семьдесят', 8 => 'восемьдесят', 9 => 'девяносто',
    ];

    /** Сотни (индекс — цифра сотен). */
    private const HUNDREDS = [
        1 => 'сто', 2 => 'двести', 3 => 'триста', 4 => 'четыреста', 5 => 'пятьсот',
        6 => 'шестьсот', 7 => 'семьсот', 8 => 'восемьсот', 9 => 'девятьсот',
    ];

    /**
     * Масштабы разрядов: [формы one/few/many, женский ли род группы].
     *
     * Индекс — номер триады (1 — тысячи, 2 — миллионы, …).
     */
    private const SCALES = [
        1 => [['тысяча', 'тысячи', 'тысяч'], true],
        2 => [['миллион', 'миллиона', 'миллионов'], false],
        3 => [['миллиард', 'миллиарда', 'миллиардов'], false],
        4 => [['триллион', 'триллиона', 'триллионов'], false],
    ];

    /** Названия дробных разрядов: [формы one/few-many] по числу знаков дроби. */
    private const FRACTION_PLACES = [
        1 => ['десятая', 'десятых'],
        2 => ['сотая', 'сотых'],
        3 => ['тысячная', 'тысячных'],
        4 => ['десятитысячная', 'десятитысячных'],
        5 => ['стотысячная', 'стотысячных'],
        6 => ['миллионная', 'миллионных'],
    ];

    /** Целая часть при дроби: формы one/few/many. */
    private const WHOLE = ['целая', 'целых', 'целых'];

    /**
     * Записать целое число словами.
     *
     * @param string $digits неотрицательное целое в виде строки цифр
     * @param bool $feminine женский род последней единицы (для дробей)
     *
     * @return string число словами
     */
    #[\Override]
    public function integer(string $digits, bool $feminine = false): string
    {
        $digits = ltrim($digits, '0');

        if ($digits === '') {
            return 'ноль';
        }

        $groups = $this->splitGroups($digits);
        $words = [];

        foreach (array_reverse($groups, true) as $index => $group) {
            if ($group === 0) {
                continue;
            }

            $groupFeminine = $index === 1 || ($index === 0 && $feminine);
            $words[] = $this->group($group, $groupFeminine);

            if ($index >= 1) {
                $words[] = $this->scaleWord($index, $group);
            }
        }

        return implode(' ', $words);
    }

    /**
     * Записать десятичную дробь словами: `378.56` → «… целых … сотых».
     *
     * @param string $integerDigits цифры целой части
     * @param string $fractionDigits цифры дробной части (значимые)
     *
     * @return string дробь словами
     */
    #[\Override]
    public function fraction(string $integerDigits, string $fractionDigits): string
    {
        $places = \strlen($fractionDigits);
        $wholeValue = (int) $integerDigits;
        $fractionValue = (int) $fractionDigits;

        $whole = $this->integer($integerDigits, true)
            . ' ' . self::WHOLE[PluralRules::index('ru', $wholeValue)];

        $forms = self::FRACTION_PLACES[$places] ?? self::FRACTION_PLACES[6];
        $placeWord = PluralRules::index('ru', $fractionValue) === 0 ? $forms[0] : $forms[1];

        return $whole . ' ' . $this->integer($fractionDigits, true) . ' ' . $placeWord;
    }

    /**
     * Разобрать числительное словами в каноническую строку числа.
     *
     * @param string $words число словами (`сто двадцать пять`, `минус сорок два`)
     *
     * @return string каноническая строка (`125`, `-42`, `378.56`)
     */
    #[\Override]
    public function parse(string $words): string
    {
        // trim не нужен: preg_split с PREG_SPLIT_NO_EMPTY отбрасывает пустые
        // токены от краевых пробелов. Слово «минус» отмечается флагом и
        // игнорируется разбором, поэтому его не требуется удалять из токенов.
        $tokens = preg_split('/\s+/', mb_strtolower($words), -1, PREG_SPLIT_NO_EMPTY);
        $tokens = \is_array($tokens) ? $tokens : [];

        $negative = ($tokens[0] ?? '') === 'минус';

        $marker = $this->wholeMarker($tokens);
        $canonical = (string) $this->parseInteger($tokens);

        if ($marker !== null) {
            [$integerTokens, $rest] = $this->partitionAtToken($tokens, $marker);
            $canonical = $this->parseFraction($integerTokens, $rest);
        }

        return $negative ? '-' . $canonical : $canonical;
    }

    /**
     * Слово-маркер целой части («целая»/«целых»), присутствующее в токенах, либо null.
     *
     * @param list<string> $tokens токены
     *
     * @return string|null слово-маркер
     */
    private function wholeMarker(array $tokens): ?string
    {
        foreach ($tokens as $token) {
            if ($token === 'целая' || $token === 'целых') {
                return $token;
            }
        }

        return null;
    }

    /**
     * Собрать десятичную дробь из токенов целой части и остатка (после маркера).
     *
     * @param list<string> $integerTokens токены целой части
     * @param list<string> $rest токены после маркера (числитель + слово разряда)
     *
     * @return string каноническая строка дроби
     */
    private function parseFraction(array $integerTokens, array $rest): string
    {
        $integer = $this->parseInteger($integerTokens);
        $placeWord = array_pop($rest) ?? '';
        $places = $this->fractionPlaces($placeWord);
        $numerator = (string) $this->parseInteger($rest);

        // Известный разряд задаёт число знаков (дополнение нулями слева);
        // при неизвестном разряде числитель берётся как есть, без дополнения.
        $fraction = $places === null ? $numerator : str_pad($numerator, $places, '0', STR_PAD_LEFT);

        return $integer . '.' . $fraction;
    }

    /**
     * Число знаков дробной части по названию разряда («сотых» → 2) или null,
     * если слово разряда не распознано.
     *
     * @param string $placeWord слово разряда
     *
     * @return int|null число знаков либо null
     */
    private function fractionPlaces(string $placeWord): ?int
    {
        foreach (self::FRACTION_PLACES as $places => $forms) {
            if (\in_array($placeWord, $forms, true)) {
                return $places;
            }
        }

        return null;
    }

    /**
     * Разобрать последовательность токенов целого числа в значение.
     *
     * @param list<string> $tokens токены
     *
     * @return int значение
     */
    private function parseInteger(array $tokens): int
    {
        $values = $this->valueMap();
        $scales = $this->scaleMap();
        $total = 0;
        $current = 0;

        foreach ($tokens as $token) {
            if (isset($values[$token])) {
                $current += $values[$token];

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
     * Карта «слово → значение» для единиц, десятков, сотен.
     *
     * @return array<string, int> значения слов
     */
    private function valueMap(): array
    {
        $map = [];

        foreach (self::UNITS as $value => $word) {
            $map[$word] = $value;
        }

        foreach (self::UNITS_FEMININE as $value => $word) {
            $map[$word] = $value;
        }

        foreach (self::TEENS as $offset => $word) {
            $map[$word] = 10 + $offset;
        }

        foreach (self::TENS as $tens => $word) {
            $map[$word] = $tens * 10;
        }

        foreach (self::HUNDREDS as $hundreds => $word) {
            $map[$word] = $hundreds * 100;
        }

        return $map;
    }

    /**
     * Карта «слово масштаба → множитель» (тысяча → 1000, миллион → 1000000).
     *
     * @return array<string, int> множители
     */
    private function scaleMap(): array
    {
        $map = [];

        foreach (self::SCALES as $index => [$forms]) {
            $multiplier = 1000 ** $index;

            foreach ($forms as $form) {
                $map[$form] = $multiplier;
            }
        }

        return $map;
    }

    /**
     * Слово масштаба (тысяча/миллион…) в согласованной форме.
     *
     * @param int $index номер триады
     * @param int $group значение триады
     *
     * @return string слово масштаба
     */
    private function scaleWord(int $index, int $group): string
    {
        [$forms] = self::SCALES[$index];

        return $forms[PluralRules::index('ru', $group)];
    }

    /**
     * Разбить строку цифр на триады, младшая — с индексом 0.
     *
     * @param string $digits цифры
     *
     * @return array<int, int> триады по индексам (0 — единицы, 1 — тысячи, …)
     */
    private function splitGroups(string $digits): array
    {
        $groups = [];
        $index = 0;

        while ($digits !== '') {
            // substr(-3) на строке ≤3 символов возвращает её целиком.
            $chunk = substr($digits, -3);
            $groups[$index] = (int) $chunk;
            $digits = substr($digits, 0, -\strlen($chunk));
            ++$index;
        }

        return $groups;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function negativeWord(): string
    {
        return 'минус';
    }

    /**
     * Записать словами триаду 1–999.
     *
     * @param int $value значение триады (0–999)
     * @param bool $feminine женский род единиц
     *
     * @return string триада словами
     */
    private function group(int $value, bool $feminine): string
    {
        $parts = [];
        $hundreds = intdiv($value, 100);
        $remainder = $value % 100;

        // isset-гард корректен (индекс существует лишь для 1–9) и снимает
        // разногласие анализаторов о диапазоне; мутант снятия гарда обращается
        // к отсутствующему ключу и убивается тестом.
        if (isset(self::HUNDREDS[$hundreds])) {
            $parts[] = self::HUNDREDS[$hundreds];
        }

        if ($remainder >= 10 && $remainder <= 19) {
            $parts[] = self::TEENS[$remainder - 10];

            return implode(' ', $parts);
        }

        $tens = intdiv($remainder, 10);
        $units = $remainder % 10;

        if (isset(self::TENS[$tens])) {
            $parts[] = self::TENS[$tens];
        }

        if (isset(self::UNITS[$units])) {
            $parts[] = $feminine && isset(self::UNITS_FEMININE[$units])
                ? self::UNITS_FEMININE[$units]
                : self::UNITS[$units];
        }

        return implode(' ', $parts);
    }
}
