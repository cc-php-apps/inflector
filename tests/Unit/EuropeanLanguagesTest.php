<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\French;
use CloudCastle\Inflector\Rules\German;
use CloudCastle\Inflector\Rules\Spanish;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Правила немецкого, французского и испанского языков.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(German::class)]
#[CoversClass(AbstractRules::class)]
#[CoversClass(French::class)]
#[CoversClass(Spanish::class)]
final class EuropeanLanguagesTest extends TestCase
{
    /**
     * @return iterable<string, array{Language, string, string}>
     */
    public static function pluralCases(): iterable
    {
        // Немецкий
        yield 'de -ung' => [Language::German, 'Zeitung', 'Zeitungen'];

        yield 'de -heit' => [Language::German, 'Freiheit', 'Freiheiten'];

        yield 'de -in' => [Language::German, 'Lehrerin', 'Lehrerinnen'];

        yield 'de -e' => [Language::German, 'Blume', 'Blumen'];

        yield 'de -er неизменное' => [Language::German, 'Lehrer', 'Lehrer'];

        yield 'de заимствование -o' => [Language::German, 'Auto', 'Autos'];

        yield 'de умлаут Mann' => [Language::German, 'Mann', 'Männer'];

        yield 'de умлаут Buch' => [Language::German, 'Buch', 'Bücher'];

        yield 'de по умолчанию +e' => [Language::German, 'Tag', 'Tage'];

        yield 'de неисчисляемое' => [Language::German, 'Wasser', 'Wasser'];

        // Французский
        yield 'fr обычное +s' => [Language::French, 'maison', 'maisons'];

        yield 'fr -eau +x' => [Language::French, 'château', 'châteaux'];

        yield 'fr -al → -aux' => [Language::French, 'journal', 'journaux'];

        yield 'fr -s неизменное' => [Language::French, 'bras', 'bras'];

        yield 'fr нерегулярное œil' => [Language::French, 'œil', 'yeux'];

        yield 'fr нерегулярное oeil (без лигатуры)' => [Language::French, 'oeil', 'yeux'];

        yield 'es нерегулярное el' => [Language::Spanish, 'el', 'los'];

        yield 'fr исключение festival' => [Language::French, 'festival', 'festivals'];

        yield 'fr -ou (bijou)' => [Language::French, 'bijou', 'bijoux'];

        yield 'fr -eu +x' => [Language::French, 'jeu', 'jeux'];

        yield 'fr -au +x' => [Language::French, 'tuyau', 'tuyaux'];

        yield 'fr неисчисляемое' => [Language::French, 'argent', 'argent'];

        // Испанский
        yield 'es гласная +s' => [Language::Spanish, 'casa', 'casas'];

        yield 'es -z → -ces' => [Language::Spanish, 'luz', 'luces'];

        yield 'es согласная +es' => [Language::Spanish, 'ciudad', 'ciudades'];

        yield 'es ударная í +es' => [Language::Spanish, 'rubí', 'rubíes'];

        yield 'es ударная ú +es' => [Language::Spanish, 'tabú', 'tabúes'];

        yield 'es -is неизменное' => [Language::Spanish, 'dosis', 'dosis'];

        yield 'es lunes неизменное' => [Language::Spanish, 'lunes', 'lunes'];

        yield 'es análisis неизменное' => [Language::Spanish, 'análisis', 'análisis'];

        yield 'es ударная á +s (sofá)' => [Language::Spanish, 'sofá', 'sofás'];

        yield 'es ударная é +s (café)' => [Language::Spanish, 'café', 'cafés'];

        yield 'es ударная ó +s (dominó)' => [Language::Spanish, 'dominó', 'dominós'];

        yield 'es неисчисляемое' => [Language::Spanish, 'dinero', 'dinero'];

        // Немецкий: неисчисляемое с заглавной
        yield 'de Geld неизменное' => [Language::German, 'Geld', 'Geld'];
    }

    #[DataProvider('pluralCases')]
    public function testPluralize(Language $language, string $singular, string $plural): void
    {
        self::assertSame($plural, (new Inflector($language))->pluralize($singular));
    }

    /**
     * @return iterable<string, array{Language, string, string}>
     */
    public static function singularCases(): iterable
    {
        yield 'de -ungen' => [Language::German, 'Zeitungen', 'Zeitung'];

        yield 'de -innen' => [Language::German, 'Lehrerinnen', 'Lehrerin'];

        yield 'de Männer' => [Language::German, 'Männer', 'Mann'];

        yield 'de Autos' => [Language::German, 'Autos', 'Auto'];

        yield 'fr châteaux' => [Language::French, 'châteaux', 'château'];

        yield 'fr journaux' => [Language::French, 'journaux', 'journal'];

        yield 'fr maisons' => [Language::French, 'maisons', 'maison'];

        yield 'fr yeux' => [Language::French, 'yeux', 'œil'];

        yield 'es luces' => [Language::Spanish, 'luces', 'luz'];

        yield 'es ciudades' => [Language::Spanish, 'ciudades', 'ciudad'];

        yield 'es casas' => [Language::Spanish, 'casas', 'casa'];

        yield 'es sofás → sofá (ударная á)' => [Language::Spanish, 'sofás', 'sofá'];

        yield 'es cafés → café (ударная é)' => [Language::Spanish, 'cafés', 'café'];
    }

    #[DataProvider('singularCases')]
    public function testSingularize(Language $language, string $plural, string $singular): void
    {
        self::assertSame($singular, (new Inflector($language))->singularize($plural));
    }

    public function testGermanDeclension(): void
    {
        $inflector = new Inflector(Language::German);

        // Словарная точность приоритетнее правила: полный генитив «des Mannes»
        // (краткая форма «Manns» — разговорная).
        self::assertSame('Mannes', $inflector->decline('Mann', GrammaticalCase::Genitive));
        self::assertSame('Hauses', $inflector->decline('Haus', GrammaticalCase::Genitive));
        self::assertSame('Computers', $inflector->decline('Computer', GrammaticalCase::Genitive));
        // «s» в середине слова не срабатывает (якорь $)
        self::assertSame('Fensters', $inflector->decline('Fenster', GrammaticalCase::Genitive));
        // Dativ Plural: +n, если форма не оканчивается на -n/-s.
        self::assertSame('Kindern', $inflector->decline('Kind', GrammaticalCase::Dative, GrammaticalNumber::Plural));
        self::assertSame('Autos', $inflector->decline('Auto', GrammaticalCase::Dative, GrammaticalNumber::Plural));
        // Nominativ не меняет форму.
        self::assertSame('Mann', $inflector->decline('Mann', GrammaticalCase::Nominative));
        self::assertSame('', $inflector->decline('', GrammaticalCase::Genitive));
    }

    public function testGermanConjugation(): void
    {
        $inflector = new Inflector(Language::German);

        self::assertSame('macht', $inflector->conjugate('machen', Tense::Present));
        self::assertSame('mache', $inflector->conjugate('machen', Tense::Present, Person::First));
        self::assertSame('machst', $inflector->conjugate('machen', Tense::Present, Person::Second));
        self::assertSame('machte', $inflector->conjugate('machen', Tense::Past));
        self::assertSame(
            'machten',
            $inflector->conjugate('machen', Tense::Past, Person::Third, GrammaticalNumber::Plural),
        );
        self::assertSame('wird machen', $inflector->conjugate('machen', Tense::Future));
        self::assertSame('werde machen', $inflector->conjugate('machen', Tense::Future, Person::First));
        // Инфинитив не на «-en» вне регулярной парадигмы — возвращается как есть.
        self::assertSame('tu', $inflector->conjugate('tu', Tense::Past));
    }

    public function testFrenchConjugation(): void
    {
        $inflector = new Inflector(Language::French);

        // 1-я группа (-er)
        self::assertSame('parle', $inflector->conjugate('parler', Tense::Present));
        self::assertSame(
            'parlons',
            $inflector->conjugate('parler', Tense::Present, Person::First, GrammaticalNumber::Plural),
        );
        self::assertSame('parlait', $inflector->conjugate('parler', Tense::Past));
        self::assertSame('parlera', $inflector->conjugate('parler', Tense::Future));
        // 2-я группа (-ir)
        self::assertSame('finit', $inflector->conjugate('finir', Tense::Present));
        self::assertSame(
            'finissons',
            $inflector->conjugate('finir', Tense::Present, Person::First, GrammaticalNumber::Plural),
        );
        self::assertSame('finissait', $inflector->conjugate('finir', Tense::Past));
        self::assertSame('finira', $inflector->conjugate('finir', Tense::Future));
        // 3-я группа (-re) вне регулярной парадигмы.
        self::assertSame('vendre', $inflector->conjugate('vendre', Tense::Present));
    }

    public function testSpanishConjugation(): void
    {
        $inflector = new Inflector(Language::Spanish);

        // -ar
        self::assertSame('habla', $inflector->conjugate('hablar', Tense::Present));
        self::assertSame('hablo', $inflector->conjugate('hablar', Tense::Present, Person::First));
        self::assertSame('habló', $inflector->conjugate('hablar', Tense::Past));
        self::assertSame('hablará', $inflector->conjugate('hablar', Tense::Future));
        // -er
        self::assertSame('come', $inflector->conjugate('comer', Tense::Present));
        self::assertSame('comió', $inflector->conjugate('comer', Tense::Past));
        // -ir
        self::assertSame('vive', $inflector->conjugate('vivir', Tense::Present));
        self::assertSame(
            'vivimos',
            $inflector->conjugate('vivir', Tense::Present, Person::First, GrammaticalNumber::Plural),
        );
        // Слово не на -ar/-er/-ir вне регулярной парадигмы — возвращается как есть.
        self::assertSame('sé', $inflector->conjugate('sé', Tense::Present));
        // Верхний регистр с диакритикой приводится к нижнему (Ñ → ñ).
        self::assertSame('añado', $inflector->conjugate('AÑADIR', Tense::Present, Person::First));
    }

    public function testPluralizeByCountEuropean(): void
    {
        $de = new Inflector(Language::German);

        self::assertSame('Kind', $de->pluralizeByCount('Kind', 1));
        self::assertSame('Kinder', $de->pluralizeByCount('Kind', 5));
    }

    public function testConjugationNormalizesDiacriticCapitals(): void
    {
        // mb_strtolower корректно понижает буквы с диакритикой (Ü, É);
        // нативный strtolower оставил бы их заглавными.
        self::assertSame('übt', (new Inflector(Language::German))->conjugate('Üben', Tense::Present));
        self::assertSame('écoute', (new Inflector(Language::French))->conjugate('Écouter', Tense::Present));
    }

    public function testOrdinalizePerLanguage(): void
    {
        self::assertSame('1.', (new Inflector(Language::German))->ordinalize(1));
        self::assertSame('3.', (new Inflector(Language::German))->ordinalize(3));
        self::assertSame('1er', (new Inflector(Language::French))->ordinalize(1));
        self::assertSame('2e', (new Inflector(Language::French))->ordinalize(2));
        self::assertSame('1.º', (new Inflector(Language::Spanish))->ordinalize(1));
        self::assertSame('5.º', (new Inflector(Language::Spanish))->ordinalize(5));
    }

    public function testConfiguredLanguageDisablesDetection(): void
    {
        // Язык задан явно: определение по слову не выполняется — русское слово
        // проходит по английским правилам (просто добавляется s).
        self::assertSame('столs', (new Inflector(Language::English))->pluralize('стол'));
    }
}
