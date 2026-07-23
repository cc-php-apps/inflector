<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\Contract\NumeralsInterface;

/**
 * Числительные немецкого языка.
 *
 * До миллиона число пишется одним словом с единицами перед десятками
 * («einundzwanzig», «einhundertfünfundzwanzig»); миллионы и выше — отдельными
 * словами («zwei Millionen …»). Разбор выполняет структурную декомпозицию
 * слитного слова по «tausend»/«hundert»/«und». Дробь — поразрядно после «Komma».
 * Реализует контракт напрямую: словослияние несовместимо с триадной базой.
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class GermanNumerals implements NumeralsInterface
{
    use TokenPartitioning;

    /** Единицы 1–9. */
    private const UNITS = [
        1 => 'eins', 2 => 'zwei', 3 => 'drei', 4 => 'vier', 5 => 'fünf',
        6 => 'sechs', 7 => 'sieben', 8 => 'acht', 9 => 'neun',
    ];

    /** Числа 10–19. */
    private const TEENS = [
        10 => 'zehn', 11 => 'elf', 12 => 'zwölf', 13 => 'dreizehn', 14 => 'vierzehn',
        15 => 'fünfzehn', 16 => 'sechzehn', 17 => 'siebzehn', 18 => 'achtzehn', 19 => 'neunzehn',
    ];

    /** Десятки (цифра десятков → слово). */
    private const TENS = [
        2 => 'zwanzig', 3 => 'dreißig', 4 => 'vierzig', 5 => 'fünfzig',
        6 => 'sechzig', 7 => 'siebzig', 8 => 'achtzig', 9 => 'neunzig',
    ];

    /** Крупные масштабы: индекс триады → [единственное, множественное]. */
    private const BIG_SCALES = [
        2 => ['Million', 'Millionen'],
        3 => ['Milliarde', 'Milliarden'],
        4 => ['Billion', 'Billionen'],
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
    public function integer(string $digits): string
    {
        $digits = ltrim($digits, '0');

        if ($digits === '') {
            return 'null';
        }

        $groups = $this->splitGroups($digits);
        $parts = [];

        foreach ($groups as $index => $group) {
            if ($index >= 2 && $group > 0 && isset(self::BIG_SCALES[$index])) {
                $forms = self::BIG_SCALES[$index];
                // Триада перед словом масштаба не финальная: единица звучит «ein».
                $word = $group === 1 ? 'eine' : $this->concatGroup($group, false);
                $parts[$index] = $word . ' ' . $forms[$group === 1 ? 0 : 1];
            }
        }

        krsort($parts);
        $belowMillion = $this->belowMillion($groups);

        if ($belowMillion !== '') {
            $parts[] = $belowMillion;
        }

        return implode(' ', $parts);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function fraction(string $integerDigits, string $fractionDigits): string
    {
        $names = ['null', ...self::UNITS];
        // intval вместо приведения (int): приведение строки-цифры к ключу массива —
        // эквивалентный мутант (PHP всё равно трактует "5" как 5).
        $spoken = array_map(static fn (string $digit): string => $names[intval($digit)], str_split($fractionDigits));

        return $this->integer($integerDigits) . ' Komma ' . implode(' ', $spoken);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function parse(string $words): string
    {
        // trim избыточен при PREG_SPLIT_NO_EMPTY; «minus» отмечается флагом и
        // игнорируется разбором, поэтому не удаляется из токенов.
        $tokens = preg_split('/\s+/', mb_strtolower($words), -1, PREG_SPLIT_NO_EMPTY);
        $tokens = \is_array($tokens) ? $tokens : [];

        $negative = ($tokens[0] ?? '') === 'minus';

        [$numberTokens, $fractionTokens] = $this->partitionAtToken($tokens, 'komma');
        $canonical = (string) $this->parseTokens($numberTokens);

        if (\in_array('komma', $tokens, true)) {
            $canonical .= '.' . $this->parseFractionDigits($fractionTokens);
        }

        return $negative ? '-' . $canonical : $canonical;
    }

    /**
     * Разбить строку цифр на триады, младшая — с индексом 0.
     *
     * @param non-empty-string $digits непустая строка цифр
     *
     * @return non-empty-list<int> триады по индексам (0 — единицы, 1 — тысячи, …)
     */
    private function splitGroups(string $digits): array
    {
        // Реверс → разбивка по 3 → реверс каждой триады: младшая триада (последние
        // три цифры) получает индекс 0, следующая — 1 и т. д.
        return array_map(
            static fn (string $chunk): int => (int) strrev($chunk),
            str_split(strrev($digits), 3),
        );
    }

    /**
     * Слитное слово для части ниже миллиона: тысячи (триада 1) и остаток (триада 0).
     *
     * @param non-empty-list<int> $groups триады числа (индекс 0 — единицы)
     *
     * @return string слитное слово (пустое, если обе триады нулевые)
     */
    private function belowMillion(array $groups): string
    {
        $parts = [];

        // isset вместо значения-заглушки: у чисел < 1000 триады тысяч попросту нет.
        if (isset($groups[1]) && $groups[1] > 0) {
            $parts[] = $this->concatGroup($groups[1], false) . 'tausend';
        }

        // Остаток — последняя часть числа, поэтому единица звучит как «eins».
        // concatGroup(0) возвращает '', так что явная проверка остатка не нужна.
        $parts[] = $this->concatGroup($groups[0], true);

        return implode('', $parts);
    }

    /**
     * Слитная запись триады 1–999.
     *
     * @param int $value значение триады
     * @param bool $isFinal завершает ли триада всё число (для «eins»/«ein»)
     *
     * @return string слитное слово
     */
    private function concatGroup(int $value, bool $isFinal): string
    {
        $parts = [];
        $hundreds = intdiv($value, 100);
        $remainder = $value % 100;

        if ($hundreds === 1) {
            $parts[] = 'einhundert';
        } elseif (isset(self::UNITS[$hundreds])) {
            $parts[] = self::UNITS[$hundreds] . 'hundert';
        }

        if ($remainder > 0) {
            $parts[] = $this->concatBelowHundred($remainder, $isFinal);
        }

        return implode('', $parts);
    }

    /**
     * Слитная запись 1–99 (единицы перед десятками через «und»).
     *
     * @param int<1, 99> $value значение 1–99
     * @param bool $isFinal завершает ли всё число (единица «eins» вместо «ein»)
     *
     * @return string слитное слово
     */
    private function concatBelowHundred(int $value, bool $isFinal): string
    {
        if ($value === 1) {
            return $isFinal ? 'eins' : 'ein';
        }

        if ($value < 10) {
            return self::UNITS[$value];
        }

        if ($value <= 19) {
            return self::TEENS[$value];
        }

        $units = $value % 10;
        $tens = self::TENS[intdiv($value, 10)] ?? '';

        if ($units === 0) {
            return $tens;
        }

        return ($units === 1 ? 'ein' : self::UNITS[$units]) . 'und' . $tens;
    }

    /**
     * Разобрать токены (слитные слова и слова масштабов) в значение.
     *
     * @param list<string> $tokens токены
     *
     * @return int значение
     */
    private function parseTokens(array $tokens): int
    {
        $scales = ['million' => 1000000, 'millionen' => 1000000, 'milliarde' => 1000000000, 'milliarden' => 1000000000];
        $total = 0;
        $current = 0;

        foreach ($tokens as $token) {
            if (isset($scales[$token])) {
                $total += ($current === 0 ? 1 : $current) * $scales[$token];
                $current = 0;

                continue;
            }

            // «eine» перед масштабом не опознаётся картой (parseWord вернёт 0),
            // а множитель масштаба сам подставит единицу через current === 0 ? 1.
            $current += $this->parseWord($token);
        }

        return $total + $current;
    }

    /**
     * Декомпозировать слитное слово (с «tausend») в число 0–999999.
     *
     * @param string $word слитное слово
     *
     * @return int значение
     */
    private function parseWord(string $word): int
    {
        if (str_contains($word, 'tausend')) {
            // «tausend» встречается ровно один раз, поэтому лимит частей не нужен.
            $parts = explode('tausend', $word);
            $before = $parts[0];
            $after = $parts[1] ?? '';
            $thousands = $before === '' ? 1 : $this->parseBelowThousand($before);

            return $thousands * 1000 + ($after === '' ? 0 : $this->parseBelowThousand($after));
        }

        return $this->parseBelowThousand($word);
    }

    /**
     * Декомпозировать слитное слово 0–999 (с «hundert»).
     *
     * @param string $word слитное слово
     *
     * @return int значение
     */
    private function parseBelowThousand(string $word): int
    {
        $total = 0;

        if (str_contains($word, 'hundert')) {
            // «hundert» встречается один раз; $total здесь ещё 0, поэтому «=».
            $parts = explode('hundert', $word);
            $total = ($parts[0] === '' ? 1 : $this->parseBelowHundred($parts[0])) * 100;
            $word = $parts[1] ?? '';
        }

        return $total + ($word === '' ? 0 : $this->parseBelowHundred($word));
    }

    /**
     * Декомпозировать слитное слово 0–99 (единицы «und» десятки).
     *
     * @param string $word слитное слово
     *
     * @return int значение
     */
    private function parseBelowHundred(string $word): int
    {
        $map = $this->wordValues();

        if (isset($map[$word])) {
            return $map[$word];
        }

        if (str_contains($word, 'und')) {
            // Связка «und» между единицами и десятками встречается один раз.
            $parts = explode('und', $word);

            return ($map[$parts[0]] ?? 0) + ($map[$parts[1] ?? ''] ?? 0);
        }

        // Сюда попадают только слова вне карты (известные отсеяны выше) — это 0.
        return 0;
    }

    /**
     * Карта слитных фрагментов «слово → значение» (единицы, teens, десятки).
     *
     * @return array<string, int> значения
     */
    private function wordValues(): array
    {
        $map = ['ein' => 1];

        foreach (self::UNITS as $value => $word) {
            $map[$word] = $value;
        }

        foreach (self::TEENS as $value => $word) {
            $map[$word] = $value;
        }

        foreach (self::TENS as $tens => $word) {
            $map[$word] = $tens * 10;
        }

        return $map;
    }

    /**
     * Собрать цифры дробной части из поразрядных слов.
     *
     * @param list<string> $tokens слова цифр
     *
     * @return string цифры
     */
    private function parseFractionDigits(array $tokens): string
    {
        $names = array_flip(['null', ...self::UNITS]);
        $fraction = '';

        foreach ($tokens as $token) {
            if (isset($names[$token])) {
                $fraction .= $names[$token];
            }
        }

        return $fraction === '' ? '0' : $fraction;
    }
}
