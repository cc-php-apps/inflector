<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\NumberConverter;
use CloudCastle\Inflector\Numerals\AbstractNumerals;
use CloudCastle\Inflector\Numerals\BulgarianNumerals;
use CloudCastle\Inflector\Numerals\EnglishNumerals;
use CloudCastle\Inflector\Numerals\FrenchNumerals;
use CloudCastle\Inflector\Numerals\GermanNumerals;
use CloudCastle\Inflector\Numerals\PolishNumerals;
use CloudCastle\Inflector\Numerals\RomanianNumerals;
use CloudCastle\Inflector\Numerals\RussianNumerals;
use CloudCastle\Inflector\Numerals\SpanishNumerals;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Числа ↔ слова на всех восьми языках, целые и дроби, обе стороны.
 */
#[CoversClass(NumberConverter::class)]
#[CoversClass(AbstractNumerals::class)]
#[CoversClass(RussianNumerals::class)]
#[CoversClass(EnglishNumerals::class)]
#[CoversClass(GermanNumerals::class)]
#[CoversClass(FrenchNumerals::class)]
#[CoversClass(SpanishNumerals::class)]
#[CoversClass(PolishNumerals::class)]
#[CoversClass(BulgarianNumerals::class)]
#[CoversClass(RomanianNumerals::class)]
#[CoversClass(Inflector::class)]
final class NumbersTest extends TestCase
{
    /**
     * Эталонные записи чисел словами: язык → число → слова.
     *
     * @return array<string, array<int, string>>
     */
    private static function reference(): array
    {
        return self::referenceFirstHalf() + self::referenceSecondHalf();
    }

    /**
     * Эталон чисел словами: первая половина языков (ru, en, de, fr).
     *
     * @return array<string, array<int, string>>
     */
    private static function referenceFirstHalf(): array
    {
        return [
            'ru' => [
                0 => 'ноль', 1 => 'один', 2 => 'два', 3 => 'три', 4 => 'четыре', 5 => 'пять', 6 => 'шесть',
                7 => 'семь', 8 => 'восемь', 9 => 'девять', 10 => 'десять', 11 => 'одиннадцать', 12 => 'двенадцать',
                13 => 'тринадцать', 14 => 'четырнадцать', 15 => 'пятнадцать', 16 => 'шестнадцать',
                17 => 'семнадцать', 18 => 'восемнадцать', 19 => 'девятнадцать', 20 => 'двадцать', 30 => 'тридцать',
                40 => 'сорок', 50 => 'пятьдесят', 60 => 'шестьдесят', 70 => 'семьдесят', 80 => 'восемьдесят',
                90 => 'девяносто', 21 => 'двадцать один', 25 => 'двадцать пять', 99 => 'девяносто девять',
                100 => 'сто', 200 => 'двести', 300 => 'триста', 400 => 'четыреста', 500 => 'пятьсот',
                600 => 'шестьсот', 700 => 'семьсот', 800 => 'восемьсот', 900 => 'девятьсот', 101 => 'сто один',
                555 => 'пятьсот пятьдесят пять', 1000 => 'одна тысяча', 2000 => 'две тысячи', 3000 => 'три тысячи',
                5000 => 'пять тысяч', 9000 => 'девять тысяч', 1000000 => 'один миллион', 2000000 => 'два миллиона',
            ],
            'en' => [
                0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
                7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten', 11 => 'eleven', 12 => 'twelve',
                13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen',
                18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty', 30 => 'thirty', 40 => 'forty', 50 => 'fifty',
                60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety', 21 => 'twenty-one',
                25 => 'twenty-five', 99 => 'ninety-nine', 100 => 'one hundred', 200 => 'two hundred',
                300 => 'three hundred', 400 => 'four hundred', 500 => 'five hundred', 600 => 'six hundred',
                700 => 'seven hundred', 800 => 'eight hundred', 900 => 'nine hundred', 101 => 'one hundred one',
                555 => 'five hundred fifty-five', 1000 => 'one thousand', 2000 => 'two thousand',
                3000 => 'three thousand', 5000 => 'five thousand', 9000 => 'nine thousand',
                1000000 => 'one million', 2000000 => 'two million',
            ],
            'de' => [
                0 => 'null', 1 => 'eins', 2 => 'zwei', 3 => 'drei', 4 => 'vier', 5 => 'fünf', 6 => 'sechs',
                7 => 'sieben', 8 => 'acht', 9 => 'neun', 10 => 'zehn', 11 => 'elf', 12 => 'zwölf', 13 => 'dreizehn',
                14 => 'vierzehn', 15 => 'fünfzehn', 16 => 'sechzehn', 17 => 'siebzehn', 18 => 'achtzehn',
                19 => 'neunzehn', 20 => 'zwanzig', 30 => 'dreißig', 40 => 'vierzig', 50 => 'fünfzig',
                60 => 'sechzig', 70 => 'siebzig', 80 => 'achtzig', 90 => 'neunzig', 21 => 'einundzwanzig',
                25 => 'fünfundzwanzig', 99 => 'neunundneunzig', 100 => 'einhundert', 200 => 'zweihundert',
                300 => 'dreihundert', 400 => 'vierhundert', 500 => 'fünfhundert', 600 => 'sechshundert',
                700 => 'siebenhundert', 800 => 'achthundert', 900 => 'neunhundert', 101 => 'einhunderteins',
                555 => 'fünfhundertfünfundfünfzig', 1000 => 'eintausend', 2000 => 'zweitausend',
                3000 => 'dreitausend', 5000 => 'fünftausend', 9000 => 'neuntausend', 1000000 => 'eine Million',
                2000000 => 'zwei Millionen',
            ],
            'fr' => [
                0 => 'zéro', 1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq', 6 => 'six',
                7 => 'sept', 8 => 'huit', 9 => 'neuf', 10 => 'dix', 11 => 'onze', 12 => 'douze', 13 => 'treize',
                14 => 'quatorze', 15 => 'quinze', 16 => 'seize', 17 => 'dix-sept', 18 => 'dix-huit',
                19 => 'dix-neuf', 20 => 'vingt', 30 => 'trente', 40 => 'quarante', 50 => 'cinquante',
                60 => 'soixante', 70 => 'soixante-dix', 80 => 'quatre-vingts', 90 => 'quatre-vingt-dix',
                21 => 'vingt et un', 25 => 'vingt-cinq', 99 => 'quatre-vingt-dix-neuf', 100 => 'cent',
                200 => 'deux cents', 300 => 'trois cents', 400 => 'quatre cents', 500 => 'cinq cents',
                600 => 'six cents', 700 => 'sept cents', 800 => 'huit cents', 900 => 'neuf cents', 101 => 'cent un',
                555 => 'cinq cent cinquante-cinq', 1000 => 'mille', 2000 => 'deux mille', 3000 => 'trois mille',
                5000 => 'cinq mille', 9000 => 'neuf mille', 1000000 => 'un million', 2000000 => 'deux millions',
            ],
        ];
    }

    /**
     * Эталон чисел словами: вторая половина языков (es, pl, bg, ro).
     *
     * @return array<string, array<int, string>>
     */
    private static function referenceSecondHalf(): array
    {
        return [
            'es' => [
                0 => 'cero', 1 => 'uno', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco', 6 => 'seis',
                7 => 'siete', 8 => 'ocho', 9 => 'nueve', 10 => 'diez', 11 => 'once', 12 => 'doce', 13 => 'trece',
                14 => 'catorce', 15 => 'quince', 16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho',
                19 => 'diecinueve', 20 => 'veinte', 30 => 'treinta', 40 => 'cuarenta', 50 => 'cincuenta',
                60 => 'sesenta', 70 => 'setenta', 80 => 'ochenta', 90 => 'noventa', 21 => 'veintiuno',
                25 => 'veinticinco', 99 => 'noventa y nueve', 100 => 'cien', 200 => 'doscientos',
                300 => 'trescientos', 400 => 'cuatrocientos', 500 => 'quinientos', 600 => 'seiscientos',
                700 => 'setecientos', 800 => 'ochocientos', 900 => 'novecientos', 101 => 'ciento uno',
                555 => 'quinientos cincuenta y cinco', 1000 => 'mil', 2000 => 'dos mil', 3000 => 'tres mil',
                5000 => 'cinco mil', 9000 => 'nueve mil', 1000000 => 'un millón', 2000000 => 'dos millones',
            ],
            'pl' => [
                0 => 'zero', 1 => 'jeden', 2 => 'dwa', 3 => 'trzy', 4 => 'cztery', 5 => 'pięć', 6 => 'sześć',
                7 => 'siedem', 8 => 'osiem', 9 => 'dziewięć', 10 => 'dziesięć', 11 => 'jedenaście',
                12 => 'dwanaście', 13 => 'trzynaście', 14 => 'czternaście', 15 => 'piętnaście', 16 => 'szesnaście',
                17 => 'siedemnaście', 18 => 'osiemnaście', 19 => 'dziewiętnaście', 20 => 'dwadzieścia',
                30 => 'trzydzieści', 40 => 'czterdzieści', 50 => 'pięćdziesiąt', 60 => 'sześćdziesiąt',
                70 => 'siedemdziesiąt', 80 => 'osiemdziesiąt', 90 => 'dziewięćdziesiąt', 21 => 'dwadzieścia jeden',
                25 => 'dwadzieścia pięć', 99 => 'dziewięćdziesiąt dziewięć', 100 => 'sto', 200 => 'dwieście',
                300 => 'trzysta', 400 => 'czterysta', 500 => 'pięćset', 600 => 'sześćset', 700 => 'siedemset',
                800 => 'osiemset', 900 => 'dziewięćset', 101 => 'sto jeden', 555 => 'pięćset pięćdziesiąt pięć',
                1000 => 'tysiąc', 2000 => 'dwa tysiące', 3000 => 'trzy tysiące', 5000 => 'pięć tysięcy',
                9000 => 'dziewięć tysięcy', 1000000 => 'milion', 2000000 => 'dwa miliony',
            ],
            'bg' => [
                0 => 'нула', 1 => 'едно', 2 => 'две', 3 => 'три', 4 => 'четири', 5 => 'пет', 6 => 'шест',
                7 => 'седем', 8 => 'осем', 9 => 'девет', 10 => 'десет', 11 => 'единадесет', 12 => 'дванадесет',
                13 => 'тринадесет', 14 => 'четиринадесет', 15 => 'петнадесет', 16 => 'шестнадесет',
                17 => 'седемнадесет', 18 => 'осемнадесет', 19 => 'деветнадесет', 20 => 'двадесет', 30 => 'тридесет',
                40 => 'четиридесет', 50 => 'петдесет', 60 => 'шестдесет', 70 => 'седемдесет', 80 => 'осемдесет',
                90 => 'деветдесет', 21 => 'двадесет и едно', 25 => 'двадесет и пет', 99 => 'деветдесет и девет',
                100 => 'сто', 200 => 'двеста', 300 => 'триста', 400 => 'четиристотин', 500 => 'петстотин',
                600 => 'шестстотин', 700 => 'седемстотин', 800 => 'осемстотин', 900 => 'деветстотин',
                101 => 'сто и едно', 555 => 'петстотин петдесет и пет', 1000 => 'хиляда', 2000 => 'две хиляди',
                3000 => 'три хиляди', 5000 => 'пет хиляди', 9000 => 'девет хиляди', 1000000 => 'милион',
                2000000 => 'два милиона',
            ],
            'ro' => [
                0 => 'zero', 1 => 'unu', 2 => 'doi', 3 => 'trei', 4 => 'patru', 5 => 'cinci', 6 => 'șase',
                7 => 'șapte', 8 => 'opt', 9 => 'nouă', 10 => 'zece', 11 => 'unsprezece', 12 => 'doisprezece',
                13 => 'treisprezece', 14 => 'paisprezece', 15 => 'cincisprezece', 16 => 'șaisprezece',
                17 => 'șaptesprezece', 18 => 'optsprezece', 19 => 'nouăsprezece', 20 => 'douăzeci',
                30 => 'treizeci', 40 => 'patruzeci', 50 => 'cincizeci', 60 => 'șaizeci', 70 => 'șaptezeci',
                80 => 'optzeci', 90 => 'nouăzeci', 21 => 'douăzeci și unu', 25 => 'douăzeci și cinci',
                99 => 'nouăzeci și nouă', 100 => 'o sută', 200 => 'două sute', 300 => 'trei sute',
                400 => 'patru sute', 500 => 'cinci sute', 600 => 'șase sute', 700 => 'șapte sute',
                800 => 'opt sute', 900 => 'nouă sute', 101 => 'o sută unu', 555 => 'cinci sute cincizeci și cinci',
                1000 => 'o mie', 2000 => 'două mii', 3000 => 'trei mii', 5000 => 'cinci mii', 9000 => 'nouă mii',
                1000000 => 'un milion', 2000000 => 'două milioane',
            ],
        ];
    }

    /**
     * @return iterable<string, array{Language, int, string}>
     */
    public static function toWordsCases(): iterable
    {
        foreach (self::reference() as $code => $numbers) {
            $language = Language::from($code);

            foreach ($numbers as $number => $words) {
                yield "{$code} {$number}" => [$language, $number, $words];
            }
        }
    }

    #[DataProvider('toWordsCases')]
    public function testToWords(Language $language, int $number, string $words): void
    {
        self::assertSame($words, (new NumberConverter($language))->toWords($number));
    }

    #[DataProvider('toWordsCases')]
    public function testToNumberReversesToWords(Language $language, int $number, string $words): void
    {
        self::assertSame($number, (new NumberConverter($language))->toNumber($words));
    }

    /**
     * @return iterable<string, array{Language, int}>
     */
    public static function roundTripCases(): iterable
    {
        // 0–120 покрывает все единицы, teens, десятки и стяжения;
        // далее — все сотни, масштабы и составные значения обоих типов.
        $numbers = [
            ...range(0, 120),
            130, 200, 300, 400, 500, 600, 700, 800, 900, 555,
            1000, 2000, 3000, 5000, 9000, 11000, 21000, 100000, 123000, 999999,
            1000000, 2000000, 5000000, 1234567, 21000000, 100000000,
            // Триады с внутренним нулём (проверка пропуска, а не остановки) и
            // крупные масштабы (миллиард в единственном и множественном числе).
            1000001, 1000000000, 1000000001, 2000000000, 1002000000, -1, -21, -350,
        ];

        foreach (Language::cases() as $language) {
            foreach ($numbers as $number) {
                // Испанский реализует масштабы только до миллиона (< 1e9).
                if ($language === Language::Spanish && $number >= 1000000000) {
                    continue;
                }

                yield "{$language->value} {$number}" => [$language, $number];
            }
        }
    }

    #[DataProvider('roundTripCases')]
    public function testRoundTrip(Language $language, int $number): void
    {
        $converter = new NumberConverter($language);

        self::assertSame($number, $converter->toNumber($converter->toWords($number)));
    }

    /**
     * @return iterable<string, array{Language, string, string}>
     */
    public static function fractionCases(): iterable
    {
        yield 'ru' => [Language::Russian, '378.56', 'триста семьдесят восемь целых пятьдесят шесть сотых'];

        yield 'en' => [Language::English, '3.14', 'three point one four'];

        yield 'de' => [Language::German, '3.14', 'drei Komma eins vier'];

        yield 'fr' => [Language::French, '3.05', 'trois virgule zéro cinq'];

        yield 'es' => [Language::Spanish, '3.14', 'tres coma uno cuatro'];

        yield 'pl' => [Language::Polish, '3.14', 'trzy przecinek jeden cztery'];

        yield 'bg' => [Language::Bulgarian, '3.14', 'три запетая едно четири'];

        yield 'ro' => [Language::Romanian, '3.14', 'trei virgulă unu patru'];
    }

    #[DataProvider('fractionCases')]
    public function testFraction(Language $language, string $number, string $words): void
    {
        $converter = new NumberConverter($language);

        self::assertSame($words, $converter->toWords($number));
        self::assertSame((float) $number, $converter->toNumber($words));
    }

    public function testFrenchVigesimal(): void
    {
        $converter = new NumberConverter(Language::French);

        self::assertSame('soixante-dix', $converter->toWords(70));
        self::assertSame('soixante et onze', $converter->toWords(71));
        self::assertSame('quatre-vingts', $converter->toWords(80));
        self::assertSame('quatre-vingt-un', $converter->toWords(81));
        self::assertSame('quatre-vingt-dix-neuf', $converter->toWords(99));
        self::assertSame(97, $converter->toNumber('quatre-vingt-dix-sept'));
    }

    public function testGermanConcatenationBoundaries(): void
    {
        $converter = new NumberConverter(Language::German);

        self::assertSame('einhunderteins', $converter->toWords(101));
        self::assertSame('eintausendeins', $converter->toWords(1001));
        self::assertSame(101, $converter->toNumber('einhunderteins'));
        self::assertSame(2000000, $converter->toNumber('zwei Millionen'));
    }

    public function testSpanishHundredForms(): void
    {
        $converter = new NumberConverter(Language::Spanish);

        self::assertSame('cien', $converter->toWords(100));
        self::assertSame('ciento uno', $converter->toWords(101));
        self::assertSame('doscientos', $converter->toWords(200));
        self::assertSame(2000000, $converter->toNumber('dos millones'));
    }

    public function testFloatInputAndTrailingZeros(): void
    {
        $converter = new NumberConverter(Language::Russian);

        self::assertSame('три целых двадцать пять сотых', $converter->toWords(3.25));
        self::assertSame('четыре целых пять десятых', $converter->toWords('4.50'));
    }

    public function testFacadeUsesConfiguredLanguage(): void
    {
        self::assertSame('сто', (new Inflector(Language::Russian))->numberToWords(100));
        self::assertSame('cent', (new Inflector(Language::French))->numberToWords(100));
        self::assertSame(125, (new Inflector(Language::German))->wordsToNumber('einhundertfünfundzwanzig'));
    }

    public function testFacadeDefaultsToEnglishInAutoMode(): void
    {
        self::assertSame('one hundred', (new Inflector())->numberToWords(100));
    }

    public function testParseIgnoresUnknownTokens(): void
    {
        self::assertSame(5, (new NumberConverter(Language::English))->toNumber('about five items'));
    }

    public function testRussianFractionWithoutPlaceWordDefaultsToTenths(): void
    {
        // Некорректный ввод: после «целых» нет слова разряда — по умолчанию десятые.
        self::assertSame(5.0, (new NumberConverter(Language::Russian))->toNumber('пять целых три'));

        // Ненулевой числитель без слова разряда: по умолчанию один знак (десятые).
        self::assertSame(0.2, (new NumberConverter(Language::Russian))->toNumber('ноль целых двадцать пять'));
    }

    public function testInteriorZeroGroupsSpellOut(): void
    {
        // Нулевая триада в середине пропускается, а не обрывает число.
        self::assertSame('one million one', (new NumberConverter(Language::English))->toWords(1000001));
        self::assertSame('one billion one', (new NumberConverter(Language::English))->toWords(1000000001));
        self::assertSame('один миллион один', (new NumberConverter(Language::Russian))->toWords(1000001));
        self::assertSame('eine Million eins', (new NumberConverter(Language::German))->toWords(1000001));
        self::assertSame('eine Milliarde eins', (new NumberConverter(Language::German))->toWords(1000000001));
    }

    public function testRussianFractionGenderAndPluralAgreement(): void
    {
        $converter = new NumberConverter(Language::Russian);

        // Целая часть: женский род («одна», не «один») и согласование «целая/целых».
        self::assertSame('одна целая пять десятых', $converter->toWords('1.5'));
        self::assertSame('две целых пять десятых', $converter->toWords('2.5'));
        self::assertSame('пять целых пять десятых', $converter->toWords('5.5'));

        // Числитель дроби тоже в женском роде: «двадцать одна сотая».
        self::assertSame('ноль целых двадцать одна сотая', $converter->toWords('0.21'));

        // Обратный разбор: слово разряда («десятых»/«сотых») задаёт число знаков.
        self::assertSame(1.5, $converter->toNumber('одна целая пять десятых'));
        self::assertSame(2.5, $converter->toNumber('две целых пять десятых'));
        self::assertSame(0.21, $converter->toNumber('ноль целых двадцать одна сотая'));

        // «сотых» дополняет числитель нулём слева до двух знаков (0.05, не 0.5).
        self::assertSame(0.05, $converter->toNumber('ноль целых пять сотых'));

        // Неизвестное слово разряда трактуется как десятые (один знак).
        self::assertSame(0.5, $converter->toNumber('ноль целых пять штук'));

        // Разряды глубже миллионных (7+ знаков) сводятся к «миллионным».
        self::assertSame(
            'ноль целых один миллион двести тридцать четыре тысячи пятьсот шестьдесят семь миллионных',
            $converter->toWords('0.1234567'),
        );
    }

    public function testGermanTwoScaleOrderAndParse(): void
    {
        $converter = new NumberConverter(Language::German);

        // Порядок масштабов — по убыванию (миллиард раньше миллиона).
        self::assertSame('eine Milliarde zwei Millionen', $converter->toWords(1002000000));
        self::assertSame(1002000000, $converter->toNumber('eine Milliarde zwei Millionen'));

        // Одиночное слово масштаба трактуется как «один …».
        self::assertSame(1000000, $converter->toNumber('million'));
        self::assertSame(1000000000, $converter->toNumber('milliarde'));

        // Неизвестное слово без «und»/«hundert»/«tausend» даёт ноль, а не ошибку.
        self::assertSame(0, $converter->toNumber('xyz'));

        // Нераспознанная часть вокруг «und» трактуется как ноль (устойчивость).
        self::assertSame(20, $converter->toNumber('nullundzwanzig'));
        self::assertSame(1, $converter->toNumber('einundnull'));

        // Подряд идущие значимые слова суммируются (аккумуляция «+=»): 3 + 4.
        self::assertSame(7, $converter->toNumber('drei vier'));
    }

    public function testStringInputIsTrimmed(): void
    {
        // Ведущие/замыкающие пробелы в строковом вводе отбрасываются.
        self::assertSame('сто', (new NumberConverter(Language::Russian))->toWords('  100  '));
        self::assertSame('three point five', (new NumberConverter(Language::English))->toWords(' 3.5 '));
    }

    public function testParseIsCaseInsensitiveForMultibyteLetters(): void
    {
        // mb_strtolower обязателен: заглавные многобайтовые буквы должны опознаваться.
        self::assertSame(100, (new NumberConverter(Language::Russian))->toNumber('СТО'));
        self::assertSame(5, (new NumberConverter(Language::German))->toNumber('FÜNF'));
        self::assertSame(16, (new NumberConverter(Language::Spanish))->toNumber('DIECISÉIS'));
    }

    public function testGermanLargeScaleForms(): void
    {
        $converter = new NumberConverter(Language::German);

        self::assertSame('eine Milliarde', $converter->toWords(1000000000));
        // Триада перед масштабом не финальная: «ein», не «eins».
        self::assertSame('zweihundertein Millionen', $converter->toWords(201000000));
        self::assertSame('einundzwanzig Millionen', $converter->toWords(21000000));
    }

    public function testNegativeWordVariants(): void
    {
        $english = new NumberConverter(Language::English);

        // Английский принимает и «minus», и «negative» как знак отрицания.
        self::assertSame(-7, $english->toNumber('minus seven'));
        self::assertSame(-7, $english->toNumber('negative seven'));

        self::assertSame(-42, (new NumberConverter(Language::Russian))->toNumber('минус сорок два'));
        self::assertSame(-5, (new NumberConverter(Language::German))->toNumber('minus fünf'));
    }

    public function testBareScaleAndHundredWordsParse(): void
    {
        // Одиночное слово масштаба/сотни трактуется как «один …» (current === 0 ? 1).
        self::assertSame(1000, (new NumberConverter(Language::English))->toNumber('thousand'));
        self::assertSame(1000, (new NumberConverter(Language::Russian))->toNumber('тысяча'));
        self::assertSame(1000000, (new NumberConverter(Language::Russian))->toNumber('миллион'));
        self::assertSame(1000, (new NumberConverter(Language::German))->toNumber('tausend'));
        self::assertSame(100, (new NumberConverter(Language::German))->toNumber('hundert'));
        self::assertSame(100, (new NumberConverter(Language::English))->toNumber('hundred'));
    }
}
