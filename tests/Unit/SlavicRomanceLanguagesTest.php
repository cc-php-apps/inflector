<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\Bulgarian;
use CloudCastle\Inflector\Rules\Polish;
use CloudCastle\Inflector\Rules\Romanian;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Правила польского, болгарского и румынского языков.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(AbstractRules::class)]
#[CoversClass(Bulgarian::class)]
#[CoversClass(Romanian::class)]
#[CoversClass(Polish::class)]
final class SlavicRomanceLanguagesTest extends TestCase
{
    /**
     * @return iterable<string, array{Language, string, string}>
     */
    public static function pluralCases(): iterable
    {
        // Болгарский
        yield 'bg -о → -а' => [Language::Bulgarian, 'село', 'села'];

        yield 'bg -е → -ета' => [Language::Bulgarian, 'море', 'морета'];

        yield 'bg -а → -и' => [Language::Bulgarian, 'жена', 'жени'];

        yield 'bg согласный → -и' => [Language::Bulgarian, 'учител', 'учители'];

        yield 'bg нерегулярное човек' => [Language::Bulgarian, 'човек', 'хора'];

        yield 'bg нерегулярное дете' => [Language::Bulgarian, 'дете', 'деца'];

        yield 'bg нерегулярное око' => [Language::Bulgarian, 'око', 'очи'];

        yield 'bg неисчисляемое мляко' => [Language::Bulgarian, 'мляко', 'мляко'];

        // Румынский
        yield 'ro -ă → -e' => [Language::Romanian, 'casă', 'case'];

        yield 'ro -e → -i' => [Language::Romanian, 'iepure', 'iepuri'];

        yield 'ro согласный → -uri' => [Language::Romanian, 'drum', 'drumuri'];

        yield 'ro нерегулярное om' => [Language::Romanian, 'om', 'oameni'];

        yield 'ro нерегулярное copil' => [Language::Romanian, 'copil', 'copii'];

        yield 'ro нерегулярное floare' => [Language::Romanian, 'floare', 'flori'];

        yield 'ro неисчисляемое lapte' => [Language::Romanian, 'lapte', 'lapte'];

        // Польский
        yield 'pl -ka → -ki' => [Language::Polish, 'matka', 'matki'];

        yield 'pl -ga → -gi' => [Language::Polish, 'noga', 'nogi'];

        yield 'pl -a → -y' => [Language::Polish, 'kobieta', 'kobiety'];

        yield 'pl -o → -a' => [Language::Polish, 'okno', 'okna'];

        yield 'pl -e → -a' => [Language::Polish, 'pole', 'pola'];

        yield 'pl согласный → -y' => [Language::Polish, 'kot', 'koty'];

        yield 'pl нерегулярное człowiek' => [Language::Polish, 'człowiek', 'ludzie'];

        yield 'pl нерегулярное pies' => [Language::Polish, 'pies', 'psy'];

        yield 'pl нерегулярное rok' => [Language::Polish, 'rok', 'lata'];

        yield 'pl неисчисляемое mleko' => [Language::Polish, 'mleko', 'mleko'];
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
        yield 'bg столове → стол' => [Language::Bulgarian, 'столове', 'стол'];

        yield 'bg села → село' => [Language::Bulgarian, 'села', 'село'];

        yield 'bg морета → море' => [Language::Bulgarian, 'морета', 'море'];

        yield 'bg жени → жена' => [Language::Bulgarian, 'жени', 'жена'];

        yield 'bg клубове → клуб (регулярное -ове)' => [Language::Bulgarian, 'клубове', 'клуб'];

        yield 'ro case → casă' => [Language::Romanian, 'case', 'casă'];

        yield 'ro flori → floare' => [Language::Romanian, 'flori', 'floare'];

        yield 'ro drumuri → drum' => [Language::Romanian, 'drumuri', 'drum'];

        yield 'pl koty → kot' => [Language::Polish, 'koty', 'kot'];

        yield 'pl matki → matka' => [Language::Polish, 'matki', 'matka'];

        yield 'pl okna → okno' => [Language::Polish, 'okna', 'okno'];
    }

    #[DataProvider('singularCases')]
    public function testSingularize(Language $language, string $plural, string $singular): void
    {
        self::assertSame($singular, (new Inflector($language))->singularize($plural));
    }

    /**
     * @return iterable<string, array{Language, string, int, string}>
     */
    public static function countCases(): iterable
    {
        // Болгарский: one/other.
        yield 'bg 1 стол' => [Language::Bulgarian, 'стол', 1, 'стол'];

        yield 'bg 2 столове' => [Language::Bulgarian, 'стол', 2, 'столове'];

        yield 'bg 5 столове' => [Language::Bulgarian, 'стол', 5, 'столове'];

        // Румынский: one/other морфологически.
        yield 'ro 1 drum' => [Language::Romanian, 'drum', 1, 'drum'];

        yield 'ro 2 drumuri' => [Language::Romanian, 'drum', 2, 'drumuri'];

        yield 'ro 25 drumuri' => [Language::Romanian, 'drum', 25, 'drumuri'];

        // Польский: one / few (им. мн) / many (род. мн).
        yield 'pl 1 kot' => [Language::Polish, 'kot', 1, 'kot'];

        yield 'pl 2 koty' => [Language::Polish, 'kot', 2, 'koty'];

        yield 'pl 5 kotów' => [Language::Polish, 'kot', 5, 'kotów'];

        yield 'pl 5 kobiet (нулевое окончание)' => [Language::Polish, 'kobieta', 5, 'kobiet'];

        yield 'pl 5 okien → okn (-o)' => [Language::Polish, 'okno', 5, 'okn'];

        yield 'pl 5 pól → pol (-e)' => [Language::Polish, 'pole', 5, 'pol'];

        yield 'pl 5 ŁĄKA → Łąk (диакритика, верхний регистр)' => [Language::Polish, 'ŁĄKA', 5, 'Łąk'];

        yield 'pl пустое слово при many' => [Language::Polish, '', 5, ''];
    }

    #[DataProvider('countCases')]
    public function testPluralizeByCount(Language $language, string $word, int $count, string $expected): void
    {
        self::assertSame($expected, (new Inflector($language))->pluralizeByCount($word, $count));
    }

    /**
     * @return iterable<string, array{Language, string, Tense, Person, GrammaticalNumber, string}>
     */
    public static function conjugateCasesBulgarian(): iterable
    {
        // Болгарский (а-спряжение, словарная форма «искам»)
        yield 'bg наст 1ед' => [
            Language::Bulgarian, 'искам', Tense::Present, Person::First, GrammaticalNumber::Singular, 'искам',
        ];

        yield 'bg наст 2ед' => [
            Language::Bulgarian, 'искам', Tense::Present, Person::Second, GrammaticalNumber::Singular, 'искаш',
        ];

        yield 'bg наст 3ед' => [
            Language::Bulgarian, 'искам', Tense::Present, Person::Third, GrammaticalNumber::Singular, 'иска',
        ];

        yield 'bg наст 1мн' => [
            Language::Bulgarian, 'искам', Tense::Present, Person::First, GrammaticalNumber::Plural, 'искаме',
        ];

        yield 'bg наст 2мн' => [
            Language::Bulgarian, 'искам', Tense::Present, Person::Second, GrammaticalNumber::Plural, 'искате',
        ];

        yield 'bg наст 3мн' => [
            Language::Bulgarian, 'искам', Tense::Present, Person::Third, GrammaticalNumber::Plural, 'искат',
        ];

        yield 'bg буд 1ед' => [
            Language::Bulgarian, 'искам', Tense::Future, Person::First, GrammaticalNumber::Singular, 'ще искам',
        ];

        yield 'bg прош 1ед' => [
            Language::Bulgarian, 'искам', Tense::Past, Person::First, GrammaticalNumber::Singular, 'исках',
        ];

        yield 'bg прош 3ед' => [
            Language::Bulgarian, 'искам', Tense::Past, Person::Third, GrammaticalNumber::Singular, 'иска',
        ];

        yield 'bg прош 1мн' => [
            Language::Bulgarian, 'искам', Tense::Past, Person::First, GrammaticalNumber::Plural, 'искахме',
        ];

        yield 'bg прош 2мн' => [
            Language::Bulgarian, 'искам', Tense::Past, Person::Second, GrammaticalNumber::Plural, 'искахте',
        ];

        yield 'bg прош 3мн' => [
            Language::Bulgarian, 'искам', Tense::Past, Person::Third, GrammaticalNumber::Plural, 'искаха',
        ];

        yield 'bg не а-спряжение → как есть' => [
            Language::Bulgarian, 'чета', Tense::Present, Person::First, GrammaticalNumber::Singular, 'чета',
        ];

        yield 'bg верхний регистр ИСКАМ → искам' => [
            Language::Bulgarian, 'ИСКАМ', Tense::Present, Person::First, GrammaticalNumber::Singular, 'искам',
        ];
    }

    /**
     * @return iterable<string, array{Language, string, Tense, Person, GrammaticalNumber, string}>
     */
    public static function conjugateCasesRomanian(): iterable
    {
        // Румынский (I группа, инфинитив «cânta»)
        yield 'ro наст 1ед' => [
            Language::Romanian, 'cânta', Tense::Present, Person::First, GrammaticalNumber::Singular, 'cânt',
        ];

        yield 'ro наст 2ед' => [
            Language::Romanian, 'cânta', Tense::Present, Person::Second, GrammaticalNumber::Singular, 'cânti',
        ];

        yield 'ro наст 3ед' => [
            Language::Romanian, 'cânta', Tense::Present, Person::Third, GrammaticalNumber::Singular, 'cântă',
        ];

        yield 'ro наст 1мн' => [
            Language::Romanian, 'cânta', Tense::Present, Person::First, GrammaticalNumber::Plural, 'cântăm',
        ];

        yield 'ro наст 2мн' => [
            Language::Romanian, 'cânta', Tense::Present, Person::Second, GrammaticalNumber::Plural, 'cântați',
        ];

        yield 'ro наст 3мн' => [
            Language::Romanian, 'cânta', Tense::Present, Person::Third, GrammaticalNumber::Plural, 'cântă',
        ];

        yield 'ro буд 1ед' => [
            Language::Romanian, 'cânta', Tense::Future, Person::First, GrammaticalNumber::Singular, 'voi cânta',
        ];

        yield 'ro буд 3мн' => [
            Language::Romanian, 'cânta', Tense::Future, Person::Third, GrammaticalNumber::Plural, 'vor cânta',
        ];

        yield 'ro прош 1ед' => [
            Language::Romanian, 'cânta', Tense::Past, Person::First, GrammaticalNumber::Singular, 'am cântat',
        ];

        yield 'ro прош 2мн' => [
            Language::Romanian, 'cânta', Tense::Past, Person::Second, GrammaticalNumber::Plural, 'ați cântat',
        ];

        yield 'ro не I группа → как есть' => [
            Language::Romanian, 'merge', Tense::Present, Person::First, GrammaticalNumber::Singular, 'merge',
        ];

        yield 'ro верхний регистр CÂNTA → cânt' => [
            Language::Romanian, 'CÂNTA', Tense::Present, Person::First, GrammaticalNumber::Singular, 'cânt',
        ];
    }

    /**
     * @return iterable<string, array{Language, string, Tense, Person, GrammaticalNumber, string}>
     */
    public static function conjugateCasesPolish(): iterable
    {
        // Польский (I группа, инфинитив «czytać»)
        yield 'pl наст 1ед' => [
            Language::Polish, 'czytać', Tense::Present, Person::First, GrammaticalNumber::Singular, 'czytam',
        ];

        yield 'pl наст 2ед' => [
            Language::Polish, 'czytać', Tense::Present, Person::Second, GrammaticalNumber::Singular, 'czytasz',
        ];

        yield 'pl наст 3ед' => [
            Language::Polish, 'czytać', Tense::Present, Person::Third, GrammaticalNumber::Singular, 'czyta',
        ];

        yield 'pl наст 1мн' => [
            Language::Polish, 'czytać', Tense::Present, Person::First, GrammaticalNumber::Plural, 'czytamy',
        ];

        yield 'pl наст 2мн' => [
            Language::Polish, 'czytać', Tense::Present, Person::Second, GrammaticalNumber::Plural, 'czytacie',
        ];

        yield 'pl наст 3мн' => [
            Language::Polish, 'czytać', Tense::Present, Person::Third, GrammaticalNumber::Plural, 'czytają',
        ];

        yield 'pl буд 1ед' => [
            Language::Polish, 'czytać', Tense::Future, Person::First, GrammaticalNumber::Singular, 'będę czytać',
        ];

        yield 'pl буд 3мн' => [
            Language::Polish, 'czytać', Tense::Future, Person::Third, GrammaticalNumber::Plural, 'będą czytać',
        ];

        yield 'pl прош 1ед' => [
            Language::Polish, 'czytać', Tense::Past, Person::First, GrammaticalNumber::Singular, 'czytałem',
        ];

        yield 'pl прош 2ед' => [
            Language::Polish, 'czytać', Tense::Past, Person::Second, GrammaticalNumber::Singular, 'czytałeś',
        ];

        yield 'pl прош 3ед' => [
            Language::Polish, 'czytać', Tense::Past, Person::Third, GrammaticalNumber::Singular, 'czytał',
        ];

        yield 'pl прош 1мн' => [
            Language::Polish, 'czytać', Tense::Past, Person::First, GrammaticalNumber::Plural, 'czytaliśmy',
        ];

        yield 'pl прош 2мн' => [
            Language::Polish, 'czytać', Tense::Past, Person::Second, GrammaticalNumber::Plural, 'czytaliście',
        ];

        yield 'pl прош 3мн' => [
            Language::Polish, 'czytać', Tense::Past, Person::Third, GrammaticalNumber::Plural, 'czytali',
        ];

        yield 'pl не I группа → как есть' => [
            Language::Polish, 'robić', Tense::Present, Person::First, GrammaticalNumber::Singular, 'robić',
        ];

        yield 'pl верхний регистр CZYTAĆ → czytam' => [
            Language::Polish, 'CZYTAĆ', Tense::Present, Person::First, GrammaticalNumber::Singular, 'czytam',
        ];
    }

    #[DataProvider('conjugateCasesBulgarian')]
    #[DataProvider('conjugateCasesRomanian')]
    #[DataProvider('conjugateCasesPolish')]
    public function testConjugate(
        Language $language,
        string $verb,
        Tense $tense,
        Person $person,
        GrammaticalNumber $number,
        string $expected,
    ): void {
        self::assertSame($expected, (new Inflector($language))->conjugate($verb, $tense, $person, $number));
    }

    /**
     * @return iterable<string, array{Language, int, string}>
     */
    public static function ordinalCases(): iterable
    {
        yield 'bg 3-и' => [Language::Bulgarian, 3, '3-и'];

        yield 'ro al 3-lea' => [Language::Romanian, 3, 'al 3-lea'];

        yield 'pl 3.' => [Language::Polish, 3, '3.'];
    }

    #[DataProvider('ordinalCases')]
    public function testOrdinalize(Language $language, int $number, string $expected): void
    {
        self::assertSame($expected, (new Inflector($language))->ordinalize($number));
    }
}
