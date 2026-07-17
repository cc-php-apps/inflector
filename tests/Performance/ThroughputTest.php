<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Performance;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Бюджеты производительности всех методов инфлектора.
 *
 * Пороги выставлены с запасом от реальных замеров, чтобы ловить деградации
 * в разы, а не шум CI.
 */
#[CoversClass(Inflector::class)]
final class ThroughputTest extends TestCase
{
    private const ITERATIONS = 50_000;

    public function testCachedPluralizeWithinBudget(): void
    {
        $inflector = new Inflector();
        $startedAt = microtime(true);
        $ok = true;

        for ($i = 0; $i < self::ITERATIONS; $i++) {
            $ok = $ok && $inflector->pluralize('category') === 'categories';
        }

        self::assertTrue($ok);
        self::assertLessThan(1.0, microtime(true) - $startedAt);
    }

    public function testAllNameMethodsWithinBudget(): void
    {
        $inflector = new Inflector();
        $startedAt = microtime(true);
        $sink = 0;

        for ($i = 0; $i < 30_000; $i++) {
            $sink += \strlen($inflector->camelize('foo_bar'));
            $sink += \strlen($inflector->pascalize('foo_bar'));
            $sink += \strlen($inflector->underscore('FooBar'));
            $sink += \strlen($inflector->dasherize('foo_bar'));
            $sink += \strlen($inflector->tableize('FooBar'));
            $sink += \strlen($inflector->classify('foo_bars'));
            $sink += \strlen($inflector->titleize('foo_bar'));
            $sink += \strlen($inflector->humanize('foo_bar_id'));
            $sink += \strlen($inflector->slugify('Foo Bar!'));
            $sink += \strlen($inflector->capitalize('foo'));
            $sink += \strlen($inflector->ordinalize($i));
        }

        self::assertGreaterThan(0, $sink);
        self::assertLessThan(4.0, microtime(true) - $startedAt);
    }

    public function testRussianDeclensionWithinBudget(): void
    {
        $inflector = new Inflector(Language::Russian);
        $startedAt = microtime(true);
        $sink = 0;

        for ($i = 0; $i < 30_000; $i++) {
            $sink += \strlen($inflector->decline('стол', GrammaticalCase::Genitive));
            $sink += \strlen($inflector->decline('мама', GrammaticalCase::Instrumental));
            $sink += \strlen($inflector->decline('окно', GrammaticalCase::Genitive, GrammaticalNumber::Plural));
            $sink += \strlen($inflector->pluralizeByCount('товар', $i));
        }

        self::assertGreaterThan(0, $sink);
        self::assertLessThan(3.0, microtime(true) - $startedAt);
    }

    public function testConjugationAllLanguagesWithinBudget(): void
    {
        $ru = new Inflector(Language::Russian);
        $en = new Inflector(Language::English);
        $de = new Inflector(Language::German);
        $fr = new Inflector(Language::French);
        $es = new Inflector(Language::Spanish);
        $startedAt = microtime(true);
        $sink = 0;

        for ($i = 0; $i < 20_000; $i++) {
            $sink += \strlen($ru->conjugate('работать', Tense::Present));
            $sink += \strlen($en->conjugate('work', Tense::Past));
            $sink += \strlen($de->conjugate('machen', Tense::Present));
            $sink += \strlen($fr->conjugate('parler', Tense::Future));
            $sink += \strlen($es->conjugate('hablar', Tense::Past));
        }

        self::assertGreaterThan(0, $sink);
        self::assertLessThan(3.0, microtime(true) - $startedAt);
    }

    public function testTransliterationAndDetectionWithinBudget(): void
    {
        $inflector = new Inflector();
        $startedAt = microtime(true);
        $sink = 0;

        for ($i = 0; $i < 30_000; $i++) {
            $sink += \strlen($inflector->toLatin('привет мир'));
            $sink += \strlen($inflector->toCyrillic('privet mir'));
            $sink += \strlen($inflector->detectLanguage('привет')->value);
        }

        self::assertGreaterThan(0, $sink);
        self::assertLessThan(3.0, microtime(true) - $startedAt);
    }
}
