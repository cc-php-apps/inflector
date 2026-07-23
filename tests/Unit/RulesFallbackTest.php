<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Rules\English;
use CloudCastle\Inflector\Rules\French;
use CloudCastle\Inflector\Rules\German;
use CloudCastle\Inflector\Rules\Russian;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Правила языков напрямую, в обход словарного слоя фасада.
 *
 * Словарь перехватывает нерегулярную лексику до правил — эти тесты
 * закрепляют, что правила остаются полноценным fallback для слов
 * вне словаря (и для лексики, продублированной в правилах).
 */
#[CoversClass(German::class)]
#[CoversClass(English::class)]
#[CoversClass(Russian::class)]
#[CoversClass(French::class)]
final class RulesFallbackTest extends TestCase
{
    // ─────────────── Немецкий: генитив и датив-плюраль ───────────────

    public function testGermanGenitiveShortAndEsForms(): void
    {
        $de = new German();

        // краткая форма +s вне s/ß/x/z
        self::assertSame('Tischs', $de->decline('Tisch', GrammaticalCase::Genitive, GrammaticalNumber::Singular));
        // обязательное +es после s
        self::assertSame('Glases', $de->decline('Glas', GrammaticalCase::Genitive, GrammaticalNumber::Singular));
        // не-генитив единственного числа не меняется
        self::assertSame('Tisch', $de->decline('Tisch', GrammaticalCase::Dative, GrammaticalNumber::Singular));
    }

    public function testGermanDativePluralAddsN(): void
    {
        $de = new German();

        // «n» и «s» ВНУТРИ формы не мешают дативному -n: Fenster → Fenstern
        self::assertSame('Fenstern', $de->decline('Fenster', GrammaticalCase::Dative, GrammaticalNumber::Plural));
        // плюраль на -s остаётся без -n
        self::assertSame('Autos', $de->decline('Auto', GrammaticalCase::Dative, GrammaticalNumber::Plural));
        // недативный плюраль — просто множественное число
        self::assertSame('Tische', $de->decline('Tisch', GrammaticalCase::Accusative, GrammaticalNumber::Plural));
    }

    public function testGermanIrregularPluralInRules(): void
    {
        $de = new German();

        // нерегулярные пары правил живы и без словаря
        self::assertSame('Frauen', $de->pluralize('Frau'));
        self::assertSame('Männer', $de->pluralize('Mann'));
    }

    // ─────────────── Английский: be в правилах ───────────────

    public function testEnglishBePastInRules(): void
    {
        $en = new English();

        self::assertSame('was', $en->conjugate('be', Tense::Past, Person::First, GrammaticalNumber::Singular));
        self::assertSame('was', $en->conjugate('be', Tense::Past, Person::Third, GrammaticalNumber::Singular));
        self::assertSame('were', $en->conjugate('be', Tense::Past, Person::Second, GrammaticalNumber::Singular));
        self::assertSame('were', $en->conjugate('be', Tense::Past, Person::Third, GrammaticalNumber::Plural));
    }

    public function testEnglishBePresentInRules(): void
    {
        $en = new English();

        self::assertSame('am', $en->conjugate('be', Tense::Present, Person::First, GrammaticalNumber::Singular));
        self::assertSame('is', $en->conjugate('be', Tense::Present, Person::Third, GrammaticalNumber::Singular));
        self::assertSame('are', $en->conjugate('be', Tense::Present, Person::Second, GrammaticalNumber::Singular));
        self::assertSame('are', $en->conjugate('be', Tense::Present, Person::First, GrammaticalNumber::Plural));
        // have → has в правилах (в обход словаря)
        self::assertSame('has', $en->conjugate('have', Tense::Present, Person::Third, GrammaticalNumber::Singular));
        // верхний регистр приводится к нижнему перед спряжением
        self::assertSame('walks', $en->conjugate('WALK', Tense::Present, Person::Third, GrammaticalNumber::Singular));
    }

    // ─────────────── Русский: склонение по окончаниям ───────────────

    public function testRussianDeclensionBranchesByEnding(): void
    {
        $ru = new Russian();

        self::assertSame('лампы', $ru->decline('лампа', GrammaticalCase::Genitive, GrammaticalNumber::Singular));
        self::assertSame('няни', $ru->decline('няня', GrammaticalCase::Genitive, GrammaticalNumber::Singular));
        self::assertSame('окна', $ru->decline('окно', GrammaticalCase::Genitive, GrammaticalNumber::Singular));
        self::assertSame('поля', $ru->decline('поле', GrammaticalCase::Genitive, GrammaticalNumber::Singular));
    }

    // ─────────────── Французский: нерегулярный сингуляр в правилах ───────────────

    public function testFrenchIrregularSingularInRules(): void
    {
        $fr = new French();

        self::assertSame('cheval', $fr->singularize('chevaux'));
        self::assertSame('gâteau', $fr->singularize('gâteaux'));
    }
}
