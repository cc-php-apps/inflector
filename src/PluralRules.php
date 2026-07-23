<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

/**
 * Правила выбора формы множественного числа по локали и количеству.
 *
 * Единый источник правды для всех потребителей (инфлексия счётной формы,
 * переводчик сообщений). {@see index()} возвращает 0-based индекс формы в строке,
 * разделённой `|` (порядок форм — как в CLDR-таблице языка), {@see category()} —
 * категорию {@see PluralCategory}. Локаль принимается как код языка или
 * язык-регион (`ru`, `ru_RU`, `pt-BR`) — учитываются первые два символа.
 *
 * @api
 */
final class PluralRules
{
    /**
     * Индекс формы множественного числа в строке, разделённой `|`.
     *
     * @param string $locale код локали (учитываются первые два символа)
     * @param int $count количество
     *
     * @return int индекс формы (от нуля)
     */
    public static function index(string $locale, int $count): int
    {
        return match (self::language($locale)) {
            'ru', 'uk', 'be' => self::eastSlavic($count),
            'pl' => self::polish($count),
            'ro' => self::romanian($count),
            'fr' => abs($count) > 1 ? 1 : 0,
            default => $count === 1 ? 0 : 1,
        };
    }

    /**
     * Категория множественного числа по CLDR.
     *
     * @param string $locale код локали (учитываются первые два символа)
     * @param int $count количество
     *
     * @return PluralCategory категория формы
     */
    public static function category(string $locale, int $count): PluralCategory
    {
        return self::order($locale)[self::index($locale, $count)];
    }

    /**
     * Нормализовать локаль к двухбуквенному коду языка.
     *
     * @param string $locale код локали
     *
     * @return string код языка в нижнем регистре
     */
    private static function language(string $locale): string
    {
        return strtolower(substr($locale, 0, 2));
    }

    /**
     * Порядок категорий в строке форм для локали.
     *
     * @param string $locale код локали
     *
     * @return non-empty-list<PluralCategory> категории по индексам
     */
    private static function order(string $locale): array
    {
        return match (self::language($locale)) {
            'ru', 'uk', 'be', 'pl' => [PluralCategory::One, PluralCategory::Few, PluralCategory::Many],
            'ro' => [PluralCategory::One, PluralCategory::Few, PluralCategory::Other],
            default => [PluralCategory::One, PluralCategory::Other],
        };
    }

    /**
     * Восточнославянское правило (русский, украинский, белорусский).
     *
     * @param int $count количество
     *
     * @return int индекс формы (0 — одна, 1 — несколько, 2 — много)
     */
    private static function eastSlavic(int $count): int
    {
        $absolute = abs($count);
        $modulo10 = $absolute % 10;
        $modulo100 = $absolute % 100;

        if ($modulo10 === 1 && $modulo100 !== 11) {
            return 0;
        }

        if ($modulo10 >= 2 && $modulo10 <= 4 && ($modulo100 < 12 || $modulo100 > 14)) {
            return 1;
        }

        return 2;
    }

    /**
     * Польское правило (иное обращение с сотнями, чем в восточнославянских).
     *
     * @param int $count количество
     *
     * @return int индекс формы (0 — одна, 1 — несколько, 2 — много)
     */
    private static function polish(int $count): int
    {
        $absolute = abs($count);

        if ($absolute === 1) {
            return 0;
        }

        $modulo10 = $absolute % 10;
        $modulo100 = $absolute % 100;

        if ($modulo10 >= 2 && $modulo10 <= 4 && ($modulo100 < 12 || $modulo100 > 14)) {
            return 1;
        }

        return 2;
    }

    /**
     * Румынское правило (few для нуля и остатка сотни 1–19).
     *
     * @param int $count количество
     *
     * @return int индекс формы (0 — одна, 1 — несколько, 2 — прочее)
     */
    private static function romanian(int $count): int
    {
        $absolute = abs($count);

        if ($absolute === 1) {
            return 0;
        }

        $modulo100 = $absolute % 100;

        if ($absolute === 0 || ($modulo100 >= 1 && $modulo100 <= 19)) {
            return 1;
        }

        return 2;
    }
}
