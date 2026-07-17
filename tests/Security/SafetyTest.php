<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Security;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Безопасность инфлектора: произвольный ввод не приводит к сбоям, слаги очищают
 * небезопасные символы, ввод не интерпретируется как код или шаблон.
 */
#[CoversClass(Inflector::class)]
final class SafetyTest extends TestCase
{
    public function testArbitraryInputDoesNotCrash(): void
    {
        $inflector = new Inflector();

        $inputs = [
            '',
            '123',
            "\x00\x01\x02",
            str_repeat('a', 2048),
            '${system("id")}',
            '<script>alert(1)</script>',
            '../../etc/passwd',
            "line1\nline2",
            'Ünîçødé',
        ];

        $total = 0;

        foreach ($inputs as $input) {
            // Ни один метод не должен бросать или зависать на «грязном» вводе.
            $total += \strlen($inflector->pluralize($input));
            $total += \strlen($inflector->singularize($input));
            $total += \strlen($inflector->camelize($input));
            $total += \strlen($inflector->pascalize($input));
            $total += \strlen($inflector->underscore($input));
            $total += \strlen($inflector->titleize($input));
            $total += \strlen($inflector->humanize($input));
            $total += \strlen($inflector->slugify($input));
        }

        self::assertGreaterThan(0, $total);
    }

    public function testSlugifyStripsUnsafeCharacters(): void
    {
        $inflector = new Inflector();

        // Управляющие символы, кавычки и теги не попадают в слаг.
        self::assertSame('script-alert-1-script', $inflector->slugify('<script>alert(1)</script>'));
        self::assertSame('etc-passwd', $inflector->slugify('../../etc/passwd'));
        self::assertStringNotContainsString('<', $inflector->slugify('<b>x</b>'));
    }

    public function testInflectionDoesNotEvaluateInput(): void
    {
        $inflector = new Inflector();
        $payload = '${1+1}';

        // Ввод остаётся данными: выражение не вычисляется (в результате виден '1+1', не '2').
        self::assertStringContainsString('1+1', $inflector->pluralize($payload));
        self::assertStringNotContainsString('${2}', $inflector->pluralize($payload));
    }

    public function testMultilingualMethodsFailSafeOnGarbageInput(): void
    {
        $inflector = new Inflector();
        $garbage = ["\x00\x01", '${system("id")}', str_repeat('я', 1024), '<script>', '../../etc'];
        $total = 0;

        // Склонение, спряжение, счётная форма, транслитерация и детект не должны
        // бросать исключений или зависать на произвольном вводе.
        foreach ($garbage as $input) {
            $total += \strlen($inflector->decline($input, GrammaticalCase::Genitive));
            $total += \strlen($inflector->decline($input, GrammaticalCase::Instrumental, GrammaticalNumber::Plural));
            $total += \strlen($inflector->conjugate($input, Tense::Past));
            $total += \strlen($inflector->pluralizeByCount($input, 5));
            $total += \strlen($inflector->transliterate($input));
            $total += \strlen($inflector->detectLanguage($input)->value);
        }

        self::assertGreaterThan(0, $total);
    }

    public function testTransliterationDoesNotInjectMarkup(): void
    {
        $inflector = new Inflector();

        // Транслитерация не создаёт и не раскрывает разметку.
        self::assertSame('<b>privet</b>', $inflector->toLatin('<b>привет</b>'));
        self::assertStringNotContainsString('script', $inflector->slugify('Привет'));
    }

    public function testRussianDeclensionDoesNotLeakBetweenWords(): void
    {
        $inflector = new Inflector(Language::Russian);

        // Кэш падежей не смешивает результаты разных слов.
        self::assertSame('стола', $inflector->decline('стол', GrammaticalCase::Genitive));
        self::assertSame('мамы', $inflector->decline('мама', GrammaticalCase::Genitive));
        self::assertSame('стола', $inflector->decline('стол', GrammaticalCase::Genitive));
    }
}
