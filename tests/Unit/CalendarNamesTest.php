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
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Календарные названия: месяцы и дни недели на восьми языках.
 *
 * В отличие от {@see DateFormatTest}, здесь названия запрашиваются напрямую —
 * без сборки полной даты, — поэтому проверяется именно именительная форма
 * (для польского она отличается от формы внутри даты).
 */
#[CoversClass(Inflector::class)]
#[CoversClass(AbstractRules::class)]
#[CoversClass(Russian::class)]
#[CoversClass(English::class)]
#[CoversClass(German::class)]
#[CoversClass(French::class)]
#[CoversClass(Spanish::class)]
#[CoversClass(Polish::class)]
#[CoversClass(Bulgarian::class)]
#[CoversClass(Romanian::class)]
final class CalendarNamesTest extends TestCase
{
    /**
     * Все двенадцать месяцев языка в именительном падеже.
     *
     * @param list<string> $expected ожидаемый ряд названий
     */
    #[DataProvider('monthNames')]
    public function testMonthNamesFollowLanguage(Language $language, array $expected): void
    {
        $inflector = new Inflector($language);
        $names = [];

        foreach (range(1, 12) as $month) {
            $names[] = $inflector->monthName($month);
        }

        self::assertSame($expected, $names);
    }

    /**
     * @return iterable<string, array{Language, list<string>}>
     */
    public static function monthNames(): iterable
    {
        yield 'ru' => [Language::Russian, [
            'январь', 'февраль', 'март', 'апрель', 'май', 'июнь',
            'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь',
        ]];

        yield 'en' => [Language::English, [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December',
        ]];

        yield 'de' => [Language::German, [
            'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni',
            'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember',
        ]];

        yield 'fr' => [Language::French, [
            'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
            'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
        ]];

        yield 'es' => [Language::Spanish, [
            'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
            'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre',
        ]];

        yield 'pl' => [Language::Polish, [
            'styczeń', 'luty', 'marzec', 'kwiecień', 'maj', 'czerwiec',
            'lipiec', 'sierpień', 'wrzesień', 'październik', 'listopad', 'grudzień',
        ]];

        yield 'bg' => [Language::Bulgarian, [
            'януари', 'февруари', 'март', 'април', 'май', 'юни',
            'юли', 'август', 'септември', 'октомври', 'ноември', 'декември',
        ]];

        yield 'ro' => [Language::Romanian, [
            'ianuarie', 'februarie', 'martie', 'aprilie', 'mai', 'iunie',
            'iulie', 'august', 'septembrie', 'octombrie', 'noiembrie', 'decembrie',
        ]];
    }

    /**
     * Все семь дней недели языка в порядке ISO-8601.
     *
     * @param list<string> $expected ожидаемый ряд названий
     */
    #[DataProvider('weekdayNames')]
    public function testWeekdayNamesFollowLanguage(Language $language, array $expected): void
    {
        $inflector = new Inflector($language);
        $names = [];

        foreach (range(1, 7) as $weekday) {
            $names[] = $inflector->weekdayName($weekday);
        }

        self::assertSame($expected, $names);
    }

    /**
     * @return iterable<string, array{Language, list<string>}>
     */
    public static function weekdayNames(): iterable
    {
        yield 'ru' => [Language::Russian, [
            'понедельник', 'вторник', 'среда', 'четверг', 'пятница', 'суббота', 'воскресенье',
        ]];

        yield 'en' => [Language::English, [
            'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday',
        ]];

        yield 'de' => [Language::German, [
            'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag',
        ]];

        yield 'fr' => [Language::French, [
            'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche',
        ]];

        yield 'es' => [Language::Spanish, [
            'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo',
        ]];

        yield 'pl' => [Language::Polish, [
            'poniedziałek', 'wtorek', 'środa', 'czwartek', 'piątek', 'sobota', 'niedziela',
        ]];

        yield 'bg' => [Language::Bulgarian, [
            'понеделник', 'вторник', 'сряда', 'четвъртък', 'петък', 'събота', 'неделя',
        ]];

        yield 'ro' => [Language::Romanian, [
            'luni', 'marți', 'miercuri', 'joi', 'vineri', 'sâmbătă', 'duminică',
        ]];
    }

    public function testMonthNameDeclinesInRussian(): void
    {
        $inflector = new Inflector(Language::Russian);

        self::assertSame('марта', $inflector->monthName(3, GrammaticalCase::Genitive));
        self::assertSame('марту', $inflector->monthName(3, GrammaticalCase::Dative));
    }

    public function testWeekdayNameDeclinesInRussian(): void
    {
        $inflector = new Inflector(Language::Russian);

        self::assertSame('понедельника', $inflector->weekdayName(1, GrammaticalCase::Genitive));
        self::assertSame('среды', $inflector->weekdayName(3, GrammaticalCase::Genitive));
    }

    public function testCalendarNamesFallBackToEnglishWithoutLanguage(): void
    {
        $inflector = new Inflector();

        self::assertSame('March', $inflector->monthName(3));
        self::assertSame('Monday', $inflector->weekdayName(1));
    }

    public function testPolishDateKeepsGenitiveFormWhileNameStaysNominative(): void
    {
        $inflector = new Inflector(Language::Polish);

        self::assertSame('marzec', $inflector->monthName(3));
        self::assertSame('5 marca 2024', $inflector->formatDate(5, 3, 2024));
        self::assertSame('5 marca', $inflector->formatDate(5, 3));
    }

    #[DataProvider('invalidMonths')]
    public function testMonthNameRejectsNumbersOutsideYear(int $month): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Inflector(Language::Russian))->monthName($month);
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function invalidMonths(): iterable
    {
        yield 'ниже января' => [0];

        yield 'выше декабря' => [13];
    }

    #[DataProvider('invalidWeekdays')]
    public function testWeekdayNameRejectsNumbersOutsideWeek(int $weekday): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Inflector(Language::Russian))->weekdayName($weekday);
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function invalidWeekdays(): iterable
    {
        yield 'ниже понедельника' => [0];

        yield 'выше воскресенья' => [8];
    }

    #[DataProvider('invalidMonths')]
    public function testPolishDateRejectsMonthsOutsideYear(int $month): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Polish())->formatDate(5, $month, 2024, GrammaticalCase::Genitive);
    }
}
