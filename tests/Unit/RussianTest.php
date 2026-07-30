<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Dictionary\Gender;
use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\English;
use CloudCastle\Inflector\Rules\Russian;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Правила русского языка: число, падежи, спряжение, счётная форма.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(Russian::class)]
#[CoversClass(AbstractRules::class)]
final class RussianTest extends TestCase
{
    private Inflector $inflector;

    #[\Override]
    protected function setUp(): void
    {
        $this->inflector = new Inflector(Language::Russian);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function pluralCases(): iterable
    {
        yield 'м.р. твёрдый' => ['стол', 'столы'];

        yield 'м.р. заднеязычный' => ['жук', 'жуки'];

        yield 'ж.р. -а' => ['мама', 'мамы'];

        yield 'ж.р. после г' => ['книга', 'книги'];

        yield 'ж.р. -я' => ['няня', 'няни'];

        yield '-ия' => ['линия', 'линии'];

        yield 'м.р. -й' => ['герой', 'герои'];

        yield '-ь' => ['ночь', 'ночи'];

        yield 'ср.р. -о' => ['окно', 'окна'];

        yield 'ср.р. -е' => ['море', 'моря'];

        yield '-ие' => ['здание', 'здания'];

        yield 'нерегулярное человек' => ['человек', 'люди'];

        yield 'словарная форма сосед (правила дали бы соседы)' => ['сосед', 'соседи'];

        yield 'нерегулярное друг' => ['друг', 'друзья'];

        yield 'нерегулярное время' => ['время', 'времена'];

        yield 'несклоняемое кофе' => ['кофе', 'кофе'];

        yield 'несклоняемое метро' => ['метро', 'метро'];

        yield 'регистр' => ['Человек', 'Люди'];

        yield '-це' => ['сердце', 'сердца'];

        yield '-ий' => ['гений', 'гении'];
    }

    #[DataProvider('pluralCases')]
    public function testPluralize(string $singular, string $plural): void
    {
        self::assertSame($plural, $this->inflector->pluralize($singular));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function singularCases(): iterable
    {
        yield 'столы' => ['столы', 'стол'];

        yield 'книги' => ['книги', 'книга'];

        yield 'линии' => ['линии', 'линия'];

        yield 'ночи' => ['ночи', 'ночь'];

        yield 'окна' => ['окна', 'окно'];

        yield 'моря' => ['моря', 'море'];

        yield 'люди' => ['люди', 'человек'];

        yield 'статьи' => ['статьи', 'статья'];

        yield 'герои' => ['герои', 'герой'];
    }

    #[DataProvider('singularCases')]
    public function testSingularize(string $plural, string $singular): void
    {
        self::assertSame($singular, $this->inflector->singularize($plural));
    }

    /**
     * @return iterable<string, array{string, GrammaticalCase, string}>
     */
    public static function singularDeclensionCases(): iterable
    {
        // 2-е склонение (стол)
        yield 'стол Р' => ['стол', GrammaticalCase::Genitive, 'стола'];

        yield 'стол Д' => ['стол', GrammaticalCase::Dative, 'столу'];

        yield 'стол В' => ['стол', GrammaticalCase::Accusative, 'стол'];

        yield 'стол Т' => ['стол', GrammaticalCase::Instrumental, 'столом'];

        yield 'стол П' => ['стол', GrammaticalCase::Prepositional, 'столе'];

        yield 'стол И' => ['стол', GrammaticalCase::Nominative, 'стол'];

        // -й (герой)
        yield 'герой Р' => ['герой', GrammaticalCase::Genitive, 'героя'];

        yield 'герой Д' => ['герой', GrammaticalCase::Dative, 'герою'];

        yield 'герой В' => ['герой', GrammaticalCase::Accusative, 'герой'];

        yield 'герой Т' => ['герой', GrammaticalCase::Instrumental, 'героем'];

        yield 'герой П' => ['герой', GrammaticalCase::Prepositional, 'герое'];

        // 1-е склонение (мама, книга, каша)
        yield 'мама Р' => ['мама', GrammaticalCase::Genitive, 'мамы'];

        yield 'мама Д' => ['мама', GrammaticalCase::Dative, 'маме'];

        yield 'мама В' => ['мама', GrammaticalCase::Accusative, 'маму'];

        yield 'мама И' => ['мама', GrammaticalCase::Nominative, 'мама'];

        yield 'мама Т' => ['мама', GrammaticalCase::Instrumental, 'мамой'];

        yield 'мама П' => ['мама', GrammaticalCase::Prepositional, 'маме'];

        yield 'книга Р (и после г)' => ['книга', GrammaticalCase::Genitive, 'книги'];

        yield 'каша Т (ей после ш)' => ['каша', GrammaticalCase::Instrumental, 'кашей'];

        // -я/-ия (няня, линия)
        yield 'няня Р' => ['няня', GrammaticalCase::Genitive, 'няни'];

        yield 'няня Д' => ['няня', GrammaticalCase::Dative, 'няне'];

        yield 'няня В' => ['няня', GrammaticalCase::Accusative, 'няню'];

        yield 'няня И' => ['няня', GrammaticalCase::Nominative, 'няня'];

        yield 'няня Т' => ['няня', GrammaticalCase::Instrumental, 'няней'];

        yield 'няня П' => ['няня', GrammaticalCase::Prepositional, 'няне'];

        yield 'линия Д (ии)' => ['линия', GrammaticalCase::Dative, 'линии'];

        yield 'линия П (ии)' => ['линия', GrammaticalCase::Prepositional, 'линии'];
    }

    /**
     * Склонение среднего рода, 3-го склонения, мужских слов и месяцев на «-ь».
     *
     * @return iterable<string, array{string, GrammaticalCase, string}>
     */
    public static function singularDeclensionNeuterAndSoftCases(): iterable
    {
        // средний род (окно, море, здание)
        yield 'окно Р' => ['окно', GrammaticalCase::Genitive, 'окна'];

        yield 'окно Д' => ['окно', GrammaticalCase::Dative, 'окну'];

        yield 'окно В' => ['окно', GrammaticalCase::Accusative, 'окно'];

        yield 'окно Т' => ['окно', GrammaticalCase::Instrumental, 'окном'];

        yield 'окно П' => ['окно', GrammaticalCase::Prepositional, 'окне'];

        yield 'море Р' => ['море', GrammaticalCase::Genitive, 'моря'];

        yield 'море Д' => ['море', GrammaticalCase::Dative, 'морю'];

        yield 'море В' => ['море', GrammaticalCase::Accusative, 'море'];

        yield 'море Т' => ['море', GrammaticalCase::Instrumental, 'морем'];

        yield 'море П' => ['море', GrammaticalCase::Prepositional, 'море'];

        yield 'здание П (ии)' => ['здание', GrammaticalCase::Prepositional, 'здании'];

        // разносклоняемые на «-мя» (наращение «-ен-»): знамя → знамени, творительный знаменем
        yield 'знамя Р' => ['знамя', GrammaticalCase::Genitive, 'знамени'];

        yield 'знамя Д' => ['знамя', GrammaticalCase::Dative, 'знамени'];

        yield 'знамя П' => ['знамя', GrammaticalCase::Prepositional, 'знамени'];

        yield 'знамя Т' => ['знамя', GrammaticalCase::Instrumental, 'знаменем'];

        yield 'знамя В (исходная)' => ['знамя', GrammaticalCase::Accusative, 'знамя'];

        yield 'знамя И (исходная)' => ['знамя', GrammaticalCase::Nominative, 'знамя'];

        yield 'семя Р' => ['семя', GrammaticalCase::Genitive, 'семени'];

        // 3-е склонение (ночь)
        yield 'ночь Р' => ['ночь', GrammaticalCase::Genitive, 'ночи'];

        yield 'ночь Д' => ['ночь', GrammaticalCase::Dative, 'ночи'];

        yield 'ночь В' => ['ночь', GrammaticalCase::Accusative, 'ночь'];

        yield 'ночь Т' => ['ночь', GrammaticalCase::Instrumental, 'ночью'];

        yield 'ночь П' => ['ночь', GrammaticalCase::Prepositional, 'ночи'];

        // мужской род на «-ь» (2-е склонение): рубль → рубля, а не «рубли»
        yield 'рубль Р' => ['рубль', GrammaticalCase::Genitive, 'рубля'];

        yield 'рубль Д' => ['рубль', GrammaticalCase::Dative, 'рублю'];

        yield 'рубль В' => ['рубль', GrammaticalCase::Accusative, 'рубль'];

        yield 'рубль Т' => ['рубль', GrammaticalCase::Instrumental, 'рублем'];

        yield 'рубль П' => ['рубль', GrammaticalCase::Prepositional, 'рубле'];

        yield 'словарь Р (суффикс -арь)' => ['словарь', GrammaticalCase::Genitive, 'словаря'];

        yield 'учитель Р (суффикс -тель)' => ['учитель', GrammaticalCase::Genitive, 'учителя'];

        // месяцы мужского рода на «-ь» (2-е склонение): февраль → февраля, не «феврали».
        // февраль/апрель/июнь/июль — по списку, сентябрь…декабрь — по суффиксу «-брь».
        yield 'февраль Р' => ['февраль', GrammaticalCase::Genitive, 'февраля'];

        yield 'февраль Д' => ['февраль', GrammaticalCase::Dative, 'февралю'];

        yield 'февраль Т' => ['февраль', GrammaticalCase::Instrumental, 'февралем'];

        yield 'февраль П' => ['февраль', GrammaticalCase::Prepositional, 'феврале'];

        yield 'апрель Р' => ['апрель', GrammaticalCase::Genitive, 'апреля'];

        yield 'июнь Р' => ['июнь', GrammaticalCase::Genitive, 'июня'];

        yield 'июль Р' => ['июль', GrammaticalCase::Genitive, 'июля'];

        yield 'декабрь Р (суффикс -брь)' => ['декабрь', GrammaticalCase::Genitive, 'декабря'];

        yield 'сентябрь Т (суффикс -брь)' => ['сентябрь', GrammaticalCase::Instrumental, 'сентябрем'];

        // несклоняемое
        yield 'кофе Р' => ['кофе', GrammaticalCase::Genitive, 'кофе'];
    }

    #[DataProvider('singularDeclensionCases')]
    #[DataProvider('singularDeclensionNeuterAndSoftCases')]
    public function testDeclineSingular(string $word, GrammaticalCase $case, string $expected): void
    {
        self::assertSame($expected, $this->inflector->decline($word, $case));
    }

    /**
     * @return iterable<string, array{string, GrammaticalCase, string}>
     */
    public static function pluralDeclensionCases(): iterable
    {
        yield 'столы И' => ['стол', GrammaticalCase::Nominative, 'столы'];

        yield 'столы Р' => ['стол', GrammaticalCase::Genitive, 'столов'];

        yield 'столы Д' => ['стол', GrammaticalCase::Dative, 'столам'];

        yield 'столы В' => ['стол', GrammaticalCase::Accusative, 'столы'];

        yield 'столы Т' => ['стол', GrammaticalCase::Instrumental, 'столами'];

        yield 'столы П' => ['стол', GrammaticalCase::Prepositional, 'столах'];

        yield 'ножи Р (ей после ж)' => ['нож', GrammaticalCase::Genitive, 'ножей'];

        yield 'герои Р (ев)' => ['герой', GrammaticalCase::Genitive, 'героев'];

        yield 'ночи Р (ей)' => ['ночь', GrammaticalCase::Genitive, 'ночей'];

        yield 'ночи Д (ам после ч)' => ['ночь', GrammaticalCase::Dative, 'ночам'];

        yield 'мамы Р (нулевое)' => ['мама', GrammaticalCase::Genitive, 'мам'];

        yield 'сумки Р (беглая о)' => ['сумка', GrammaticalCase::Genitive, 'сумок'];

        yield 'окна Р (беглая о)' => ['окно', GrammaticalCase::Genitive, 'окон'];

        yield 'кресла Р (беглая е)' => ['кресло', GrammaticalCase::Genitive, 'кресел'];

        yield 'моря Р (ей)' => ['море', GrammaticalCase::Genitive, 'морей'];

        yield 'моря Д (ям)' => ['море', GrammaticalCase::Dative, 'морям'];

        yield 'линии Р (й)' => ['линия', GrammaticalCase::Genitive, 'линий'];

        yield 'здания Р (й)' => ['здание', GrammaticalCase::Genitive, 'зданий'];

        yield 'няни Т (ями)' => ['няня', GrammaticalCase::Instrumental, 'нянями'];

        yield 'февралей Р (месяц на -ь)' => ['февраль', GrammaticalCase::Genitive, 'февралей'];

        yield 'декабрей Р (месяц на -брь)' => ['декабрь', GrammaticalCase::Genitive, 'декабрей'];
    }

    #[DataProvider('pluralDeclensionCases')]
    public function testDeclinePlural(string $word, GrammaticalCase $case, string $expected): void
    {
        self::assertSame($expected, $this->inflector->decline($word, $case, GrammaticalNumber::Plural));
    }

    /**
     * @return iterable<string, array{int, string}>
     */
    public static function countCases(): iterable
    {
        yield '1 товар' => [1, 'товар'];

        yield '2 товара' => [2, 'товара'];

        yield '4 товара' => [4, 'товара'];

        yield '5 товаров' => [5, 'товаров'];

        yield '11 товаров' => [11, 'товаров'];

        yield '14 товаров' => [14, 'товаров'];

        yield '21 товар' => [21, 'товар'];

        yield '22 товара' => [22, 'товара'];

        yield '25 товаров' => [25, 'товаров'];

        yield '100 товаров' => [100, 'товаров'];

        yield '101 товар' => [101, 'товар'];

        yield '111 товаров' => [111, 'товаров'];

        yield '0 товаров' => [0, 'товаров'];

        // 1211 % 100 = 11 → родительный множественного (граница % 100)
        yield '1211 товаров' => [1211, 'товаров'];
    }

    #[DataProvider('countCases')]
    public function testPluralizeByCount(int $count, string $expected): void
    {
        self::assertSame($expected, $this->inflector->pluralizeByCount('товар', $count));
    }

    public function testDetectGenderHeuristic(): void
    {
        $rules = new Russian();

        self::assertSame(Gender::Masculine, $rules->detectGender('стол'));
        self::assertSame(Gender::Feminine, $rules->detectGender('книга'));
        self::assertSame(Gender::Neuter, $rules->detectGender('окно'));
        self::assertSame(Gender::Neuter, $rules->detectGender('время'));
        self::assertSame(Gender::Masculine, $rules->detectGender('папа'));
        self::assertSame(Gender::Masculine, $rules->detectGender('рубль'));
        self::assertSame(Gender::Feminine, $rules->detectGender('ночь'));
        self::assertSame(Gender::Masculine, $rules->detectGender('герой'));
        self::assertSame(Gender::Masculine, $rules->detectGender('строитель')); // суффикс -тель вне списка
        self::assertNull($rules->detectGender(''));

        // Каждое окончание отдельно (женский «-я», средний «-е»/«-ё»).
        self::assertSame(Gender::Feminine, $rules->detectGender('няня'));   // «-я»
        self::assertSame(Gender::Neuter, $rules->detectGender('море'));     // «-е»
        self::assertSame(Gender::Neuter, $rules->detectGender('ружьё'));    // «-ё»

        // Регистронезависимость (mb_strtolower обязателен для кириллицы).
        self::assertSame(Gender::Feminine, $rules->detectGender('КНИГА'));
        self::assertSame(Gender::Masculine, $rules->detectGender('РУБЛЬ'));

        // Языки без родовой эвристики (базовое правило AbstractRules) — null.
        self::assertNull((new English())->detectGender('table'));
    }

    public function testPluralizeByCountMasculineSoftSign(): void
    {
        // Мужской род на «-ь»: счётная форма 2–4 — родительный ед. «рубля»,
        // а не именительный мн. «рубли».
        self::assertSame('рубль', $this->inflector->pluralizeByCount('рубль', 1));
        self::assertSame('рубля', $this->inflector->pluralizeByCount('рубль', 2));
        self::assertSame('рубля', $this->inflector->pluralizeByCount('рубль', 3));
        self::assertSame('рублей', $this->inflector->pluralizeByCount('рубль', 5));
        self::assertSame('рубля', $this->inflector->pluralizeByCount('рубль', 22));
        self::assertSame('коня', $this->inflector->pluralizeByCount('конь', 2));
    }

    public function testPluralizeByCountMonthsOnSoftSign(): void
    {
        // Месяцы мужского рода на «-ь»: «2 февраля / 5 февралей», не «2 феврали».
        self::assertSame('февраль', $this->inflector->pluralizeByCount('февраль', 1));
        self::assertSame('февраля', $this->inflector->pluralizeByCount('февраль', 2));
        self::assertSame('февралей', $this->inflector->pluralizeByCount('февраль', 5));

        // Месяц по суффиксу «-брь».
        self::assertSame('декабря', $this->inflector->pluralizeByCount('декабрь', 3));
        self::assertSame('декабрей', $this->inflector->pluralizeByCount('декабрь', 7));
    }

    public function testDetectGenderMonthsOnSoftSign(): void
    {
        $rules = new Russian();
        $months = [
            'январь', 'февраль', 'апрель', 'июнь', 'июль',
            'сентябрь', 'октябрь', 'ноябрь', 'декабрь',
        ];

        // Все месяцы на «-ь» — мужского рода: январь и «-брь» по суффиксам,
        // февраль/апрель/июнь/июль — по явному списку.
        foreach ($months as $month) {
            self::assertSame(Gender::Masculine, $rules->detectGender($month), $month);
        }

        // Женские существительные на «-ь» остаются женскими (суффикс «-брь» их не задевает).
        self::assertSame(Gender::Feminine, $rules->detectGender('дверь'));
        self::assertSame(Gender::Feminine, $rules->detectGender('соль'));
    }

    public function testConjugatePast(): void
    {
        self::assertSame('работал', $this->inflector->conjugate('работать', Tense::Past));
        self::assertSame(
            'работали',
            $this->inflector->conjugate('работать', Tense::Past, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testConjugatePresentFirstConjugation(): void
    {
        self::assertSame('работаю', $this->inflector->conjugate('работать', Tense::Present, Person::First));
        self::assertSame('работаешь', $this->inflector->conjugate('работать', Tense::Present, Person::Second));
        self::assertSame('работает', $this->inflector->conjugate('работать', Tense::Present));
        self::assertSame(
            'работаем',
            $this->inflector->conjugate('работать', Tense::Present, Person::First, GrammaticalNumber::Plural),
        );
        self::assertSame(
            'работают',
            $this->inflector->conjugate('работать', Tense::Present, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testConjugatePresentSecondConjugation(): void
    {
        self::assertSame('говорит', $this->inflector->conjugate('говорить', Tense::Present));
        self::assertSame('говорю', $this->inflector->conjugate('говорить', Tense::Present, Person::First));
        self::assertSame(
            'говорят',
            $this->inflector->conjugate('говорить', Tense::Present, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testConjugateFuture(): void
    {
        self::assertSame('будет работать', $this->inflector->conjugate('работать', Tense::Future));
        self::assertSame('буду работать', $this->inflector->conjugate('работать', Tense::Future, Person::First));
        self::assertSame(
            'будут работать',
            $this->inflector->conjugate('работать', Tense::Future, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testConjugateUnsupportedInfinitiveReturnsAsIs(): void
    {
        // Инфинитивы не на «-ть» (нести, печь) вне регулярной парадигмы.
        self::assertSame('нести', $this->inflector->conjugate('нести', Tense::Past));
    }

    public function testDeclineEmptyAndNominativeReturnAsIs(): void
    {
        self::assertSame('', $this->inflector->decline('', GrammaticalCase::Genitive));
        self::assertSame('стол', $this->inflector->decline('стол', GrammaticalCase::Nominative));
    }

    public function testDeclineUncountableWithCapitalLetter(): void
    {
        // Несклоняемое слово с заглавной буквы: сравнение регистронезависимое (mb_strtolower).
        self::assertSame('Кофе', $this->inflector->decline('Кофе', GrammaticalCase::Genitive));
        self::assertSame('Метро', $this->inflector->decline('Метро', GrammaticalCase::Dative));
    }

    public function testCustomizationWorksWithCyrillicCase(): void
    {
        // Кириллическая заглавная нормализуется mb_strtolower (нативный strtolower не умеет).
        $this->inflector->addIrregular('Ёж', 'Ежи');
        self::assertSame('ежи', $this->inflector->pluralize('ёж'));

        // Слово, которое без пометки изменилось бы: пометка (с заглавной) отключает инфлексию.
        $this->inflector->addUncountable('Стол');
        self::assertSame('стол', $this->inflector->pluralize('стол'));
    }

    public function testAddPluralRuleAppliesToConfiguredLanguage(): void
    {
        // Правила добавляются в русские правила (язык задан) — не в английские.
        $this->inflector->addPluralRule('/(тест)$/u', '$1ики');
        self::assertSame('тестики', $this->inflector->pluralize('тест'));

        $this->inflector->addSingularRule('/(тест)ики$/u', '$1');
        self::assertSame('тест', $this->inflector->singularize('тестики'));
    }

    public function testConjugateNormalizesCyrillicCapital(): void
    {
        // mb_strtolower обязателен: нативный strtolower не понижает кириллицу.
        self::assertSame('работал', $this->inflector->conjugate('Работать', Tense::Past));
    }

    public function testOrdinalizeRussian(): void
    {
        self::assertSame('1-й', $this->inflector->ordinalize(1));
        self::assertSame('42-й', $this->inflector->ordinalize(42));
    }
}
