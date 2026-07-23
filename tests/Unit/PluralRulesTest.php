<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\PluralCategory;
use CloudCastle\Inflector\PluralRules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(PluralRules::class)]
final class PluralRulesTest extends TestCase
{
    /**
     * @return iterable<string, array{string, int, int}>
     */
    public static function indexCases(): iterable
    {
        // Восточнославянские (ru/uk/be): 0 — one, 1 — few, 2 — many.
        yield 'ru 1 → one' => ['ru', 1, 0];

        yield 'ru 2 → few' => ['ru', 2, 1];

        yield 'ru 4 → few' => ['ru', 4, 1];

        yield 'ru 5 → many' => ['ru', 5, 2];

        yield 'ru 0 → many' => ['ru', 0, 2];

        yield 'ru 11 → many' => ['ru', 11, 2];

        yield 'ru 12 → many' => ['ru', 12, 2];

        yield 'ru 14 → many' => ['ru', 14, 2];

        yield 'ru 21 → one' => ['ru', 21, 0];

        yield 'ru 22 → few' => ['ru', 22, 1];

        yield 'ru 111 → many' => ['ru', 111, 2];

        yield 'ru -1 → one' => ['ru', -1, 0];

        yield 'ru_RU регион → many' => ['ru_RU', 5, 2];

        yield 'RU верхний регистр → many' => ['RU', 5, 2];

        yield 'uk 5 → many' => ['uk', 5, 2];

        yield 'be 2 → few' => ['be', 2, 1];

        yield 'be 5 → many' => ['be', 5, 2];

        // Польский: 0 — one, 1 — few, 2 — many, но иное обращение с сотнями.
        yield 'pl 1 → one' => ['pl', 1, 0];

        yield 'pl 2 → few' => ['pl', 2, 1];

        yield 'pl 4 → few' => ['pl', 4, 1];

        yield 'pl 5 → many' => ['pl', 5, 2];

        yield 'pl 12 → many' => ['pl', 12, 2];

        yield 'pl 14 → many' => ['pl', 14, 2];

        yield 'pl 22 → few' => ['pl', 22, 1];

        yield 'pl 104 → few (десятки в сотне)' => ['pl', 104, 1];

        yield 'pl 213 → many (сотни)' => ['pl', 213, 2];

        // Румынский: 0 — one, 1 — few (0 и остаток сотни 2–19), 2 — other.
        yield 'ro 1 → one' => ['ro', 1, 0];

        yield 'ro 0 → few' => ['ro', 0, 1];

        yield 'ro 2 → few' => ['ro', 2, 1];

        yield 'ro 19 → few' => ['ro', 19, 1];

        yield 'ro 20 → other' => ['ro', 20, 2];

        yield 'ro 100 → other' => ['ro', 100, 2];

        yield 'ro 101 → few' => ['ro', 101, 1];

        yield 'ro 119 → few' => ['ro', 119, 1];

        yield 'ro 120 → other' => ['ro', 120, 2];

        // Французский: one для 0 и 1, иначе other.
        yield 'fr 0 → one' => ['fr', 0, 0];

        yield 'fr 1 → one' => ['fr', 1, 0];

        yield 'fr 2 → other' => ['fr', 2, 1];

        // По умолчанию (en/de/es/bg): one для 1, иначе other.
        yield 'en 1 → one' => ['en', 1, 0];

        yield 'en 5 → other' => ['en', 5, 1];

        yield 'bg 1 → one' => ['bg', 1, 0];

        yield 'bg 3 → other' => ['bg', 3, 1];
    }

    #[DataProvider('indexCases')]
    public function testIndex(string $locale, int $count, int $expected): void
    {
        self::assertSame($expected, PluralRules::index($locale, $count));
    }

    /**
     * @return iterable<string, array{string, int, PluralCategory}>
     */
    public static function categoryCases(): iterable
    {
        yield 'ru 1 → One' => ['ru', 1, PluralCategory::One];

        yield 'ru 2 → Few' => ['ru', 2, PluralCategory::Few];

        yield 'ru 5 → Many' => ['ru', 5, PluralCategory::Many];

        yield 'pl 1 → One' => ['pl', 1, PluralCategory::One];

        yield 'pl 5 → Many' => ['pl', 5, PluralCategory::Many];

        yield 'uk 5 → Many' => ['uk', 5, PluralCategory::Many];

        yield 'be 5 → Many' => ['be', 5, PluralCategory::Many];

        yield 'ro 1 → One' => ['ro', 1, PluralCategory::One];

        yield 'ro 2 → Few' => ['ro', 2, PluralCategory::Few];

        yield 'ro 20 → Other' => ['ro', 20, PluralCategory::Other];

        yield 'fr 2 → Other' => ['fr', 2, PluralCategory::Other];

        yield 'en 1 → One' => ['en', 1, PluralCategory::One];

        yield 'bg 3 → Other' => ['bg', 3, PluralCategory::Other];
    }

    #[DataProvider('categoryCases')]
    public function testCategory(string $locale, int $count, PluralCategory $expected): void
    {
        self::assertSame($expected, PluralRules::category($locale, $count));
    }
}
