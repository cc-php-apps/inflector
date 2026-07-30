<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\Bulgarian;
use CloudCastle\Inflector\Rules\English;
use CloudCastle\Inflector\Rules\French;
use CloudCastle\Inflector\Rules\German;
use CloudCastle\Inflector\Rules\Polish;
use CloudCastle\Inflector\Rules\Romanian;
use CloudCastle\Inflector\Rules\Russian;
use CloudCastle\Inflector\Rules\Spanish;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Форматирование дат на восьми языках: числовой формат с локальным
 * порядком, предлогами и (для склоняемых языков) падежом месяца.
 *
 * Правила инстанцируются напрямую ({@see new Russian()}…) — так покрытие
 * названий месяцев атрибутируется конкретному классу; фасад {@see Inflector}
 * проверяется отдельными тестами делегирования.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(AbstractRules::class)]
#[CoversClass(Russian::class)]
#[CoversClass(German::class)]
#[CoversClass(Spanish::class)]
#[CoversClass(French::class)]
#[CoversClass(Polish::class)]
#[CoversClass(Bulgarian::class)]
#[CoversClass(Romanian::class)]
#[CoversClass(English::class)]
final class DateFormatTest extends TestCase
{
    /**
     * Все двенадцать месяцев в контексте даты (день 1, родительный падеж),
     * по языкам — для проверки полноты и точности названий.
     *
     * @var array<string, list<string>>
     */
    private const MONTHS = [
        'ru' => [
            '1 января', '1 февраля', '1 марта', '1 апреля', '1 мая', '1 июня',
            '1 июля', '1 августа', '1 сентября', '1 октября', '1 ноября', '1 декабря',
        ],
        'en' => [
            '1 January', '1 February', '1 March', '1 April', '1 May', '1 June',
            '1 July', '1 August', '1 September', '1 October', '1 November', '1 December',
        ],
        'de' => [
            '1. Januar', '1. Februar', '1. März', '1. April', '1. Mai', '1. Juni',
            '1. Juli', '1. August', '1. September', '1. Oktober', '1. November', '1. Dezember',
        ],
        'es' => [
            '1 de enero', '1 de febrero', '1 de marzo', '1 de abril', '1 de mayo', '1 de junio',
            '1 de julio', '1 de agosto', '1 de septiembre', '1 de octubre', '1 de noviembre', '1 de diciembre',
        ],
        'fr' => [
            '1er janvier', '1er février', '1er mars', '1er avril', '1er mai', '1er juin',
            '1er juillet', '1er août', '1er septembre', '1er octobre', '1er novembre', '1er décembre',
        ],
        'pl' => [
            '1 stycznia', '1 lutego', '1 marca', '1 kwietnia', '1 maja', '1 czerwca',
            '1 lipca', '1 sierpnia', '1 września', '1 października', '1 listopada', '1 grudnia',
        ],
        'bg' => [
            '1 януари', '1 февруари', '1 март', '1 април', '1 май', '1 юни',
            '1 юли', '1 август', '1 септември', '1 октомври', '1 ноември', '1 декември',
        ],
        'ro' => [
            '1 ianuarie', '1 februarie', '1 martie', '1 aprilie', '1 mai', '1 iunie',
            '1 iulie', '1 august', '1 septembrie', '1 octombrie', '1 noiembrie', '1 decembrie',
        ],
    ];

    /**
     * @return iterable<string, array{AbstractRules, string}>
     */
    public static function languageRules(): iterable
    {
        yield 'ru' => [new Russian(), 'ru'];

        yield 'en' => [new English(), 'en'];

        yield 'de' => [new German(), 'de'];

        yield 'es' => [new Spanish(), 'es'];

        yield 'fr' => [new French(), 'fr'];

        yield 'pl' => [new Polish(), 'pl'];

        yield 'bg' => [new Bulgarian(), 'bg'];

        yield 'ro' => [new Romanian(), 'ro'];
    }

    #[DataProvider('languageRules')]
    public function testFormatsAllTwelveMonths(AbstractRules $rules, string $code): void
    {
        foreach (self::MONTHS[$code] as $index => $expected) {
            self::assertSame(
                $expected,
                $rules->formatDate(1, $index + 1, null, GrammaticalCase::Genitive),
                \sprintf('%s: месяц %d', $code, $index + 1),
            );
        }
    }

    public function testYearAndDayVariants(): void
    {
        // Год добавляется по локальной норме; день ≠ 1 у французского — числом.
        self::assertSame('5 марта 2024 года', (new Russian())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5. März 2024', (new German())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5 de marzo de 2024', (new Spanish())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5 mars 2024', (new French())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5 marca 2024', (new Polish())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5 март 2024 г.', (new Bulgarian())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5 martie 2024', (new Romanian())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
        self::assertSame('5 March 2024', (new English())->formatDate(5, 3, 2024, GrammaticalCase::Genitive));
    }

    public function testRussianDeclinesMonthAndYearByCase(): void
    {
        $ru = new Russian();

        self::assertSame('8 марту 2024 году', $ru->formatDate(8, 3, 2024, GrammaticalCase::Dative));
        self::assertSame('5 мартом 2024 годом', $ru->formatDate(5, 3, 2024, GrammaticalCase::Instrumental));
        self::assertSame('5 марте 2024 году', $ru->formatDate(5, 3, 2024, GrammaticalCase::Prepositional));
        self::assertSame('5 март 2024 год', $ru->formatDate(5, 3, 2024, GrammaticalCase::Nominative));
    }

    public function testFacadeFormatsByLanguage(): void
    {
        // Фасад делегирует правилам текущего языка; падеж по умолчанию — родительный.
        self::assertSame('5 марта 2024 года', (new Inflector(Language::Russian))->formatDate(5, 3, 2024));
        self::assertSame('5. März 2024', (new Inflector(Language::German))->formatDate(5, 3, 2024));
        $ru = new Inflector(Language::Russian);
        self::assertSame('8 марту', $ru->formatDate(8, 3, null, GrammaticalCase::Dative));
    }

    public function testAutoModeUsesEnglish(): void
    {
        // Язык не задан → английский формат.
        self::assertSame('5 March 2024', (new Inflector())->formatDate(5, 3, 2024));
    }

    public function testInvalidMonthThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Inflector(Language::English))->formatDate(5, 13, 2024);
    }

    public function testInvalidMonthThrowsForPolishGenitiveMap(): void
    {
        // Польский использует собственную карту родительных форм — своя валидация.
        $this->expectException(\InvalidArgumentException::class);

        (new Polish())->formatDate(5, 0, 2024, GrammaticalCase::Genitive);
    }

    public function testFormatDateTimeExtractsComponents(): void
    {
        $date = new DateTimeImmutable('2024-12-31');

        self::assertSame('31 декабря 2024 года', (new Inflector(Language::Russian))->formatDateTime($date));
        self::assertSame('31 December 2024', (new Inflector(Language::English))->formatDateTime($date));
        self::assertSame('31. Dezember 2024', (new Inflector(Language::German))->formatDateTime($date));
    }
}
