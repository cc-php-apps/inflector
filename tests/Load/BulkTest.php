<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Load;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Нагрузочные сценарии: массовая инфлексия и стабильность памяти.
 */
#[CoversClass(Inflector::class)]
final class BulkTest extends TestCase
{
    private const ITERATIONS = 50_000;

    // 8 МБ: словарный слой (cloudcastle/dictionary) лениво загружает словари
    // и строит индексы — легитимные +~20 КБ поверх прежних 4 МБ, бюджет
    // удвоен с запасом на данные новых языков.
    private const MEMORY_BUDGET_BYTES = 8 * 1024 * 1024;

    public function testMassInflectionStaysWithinMemory(): void
    {
        $inflector = new Inflector();
        $before = memory_get_usage();

        for ($n = 0; $n < self::ITERATIONS; $n++) {
            $inflector->pluralize('item' . $n);
            $inflector->singularize('items' . $n);
        }

        self::assertLessThan(self::MEMORY_BUDGET_BYTES, memory_get_usage() - $before);
    }

    public function testMassNameConversionsStable(): void
    {
        $inflector = new Inflector();
        $before = memory_get_usage();
        $checksum = 0;

        for ($n = 0; $n < self::ITERATIONS; $n++) {
            $checksum += \strlen($inflector->tableize('Model' . $n));
        }

        self::assertGreaterThan(0, $checksum);
        self::assertLessThan(self::MEMORY_BUDGET_BYTES, memory_get_usage() - $before);
    }

    public function testMassRussianDeclensionStaysWithinMemory(): void
    {
        $inflector = new Inflector(Language::Russian);
        $before = memory_get_usage();
        $checksum = 0;

        // Массовое склонение и счётная форма уникальных слов: память ограничена.
        for ($n = 0; $n < 20_000; $n++) {
            $checksum += \strlen($inflector->decline('слово' . $n, GrammaticalCase::Genitive));
            $checksum += \strlen($inflector->pluralizeByCount('слово' . $n, $n));
        }

        self::assertGreaterThan(0, $checksum);
        self::assertLessThan(self::MEMORY_BUDGET_BYTES, memory_get_usage() - $before);
    }

    public function testMassConjugationAndTransliterationStable(): void
    {
        $inflector = new Inflector();
        $before = memory_get_usage();
        $checksum = 0;

        for ($n = 0; $n < 20_000; $n++) {
            $checksum += \strlen($inflector->conjugate('work', Tense::Past));
            $checksum += \strlen($inflector->toLatin('слово' . $n));
            $checksum += \strlen($inflector->slugify('Заголовок ' . $n));
        }

        self::assertGreaterThan(0, $checksum);
        self::assertLessThan(self::MEMORY_BUDGET_BYTES, memory_get_usage() - $before);
    }

    public function testAutoDetectionUnderLoadStable(): void
    {
        $inflector = new Inflector();
        $before = memory_get_usage();
        $mixed = ['стол', 'category', 'château', 'mañana', 'schön'];
        $checksum = 0;

        // Авто-режим на смешанном потоке слов пяти языков.
        for ($n = 0; $n < 20_000; $n++) {
            $checksum += \strlen($inflector->pluralize($mixed[$n % 5]));
        }

        self::assertGreaterThan(0, $checksum);
        self::assertLessThan(self::MEMORY_BUDGET_BYTES, memory_get_usage() - $before);
    }
}
