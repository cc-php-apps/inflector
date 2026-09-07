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
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use ReflectionProperty;

/**
 * Инфлектор английского языка.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(English::class)]
#[CoversClass(AbstractRules::class)]
final class InflectorTest extends TestCase
{
    private Inflector $inflector;

    #[\Override]
    protected function setUp(): void
    {
        $this->inflector = new Inflector();
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function pluralCases(): iterable
    {
        yield 'quiz to quizzes' => ['quiz', 'quizzes'];

        yield 'regular s' => ['book', 'books'];

        yield 'es after ch' => ['church', 'churches'];

        yield 'es after ss' => ['class', 'classes'];

        yield 'es after sh' => ['bush', 'bushes'];

        yield 'es after x' => ['box', 'boxes'];

        yield 'ies from y' => ['category', 'categories'];

        yield 'ys keeps' => ['day', 'days'];

        yield 'ves from lf' => ['wolf', 'wolves'];

        yield 'ves from fe' => ['knife', 'knives'];

        yield 'o to oes' => ['tomato', 'tomatoes'];

        yield 'sis to ses' => ['analysis', 'analyses'];

        yield 'um to a' => ['datum', 'data'];

        yield 'us to i' => ['octopus', 'octopi'];

        yield 'irregular person' => ['person', 'people'];

        yield 'irregular man' => ['man', 'men'];

        yield 'irregular child' => ['child', 'children'];

        yield 'irregular foot' => ['foot', 'feet'];

        yield 'irregular mouse' => ['mouse', 'mice'];

        yield 'latin radius' => ['radius', 'radii'];

        yield 'latin syllabus' => ['syllabus', 'syllabi'];

        yield 'latin stimulus' => ['stimulus', 'stimuli'];

        yield 'latin alumnus' => ['alumnus', 'alumni'];

        yield 'uncountable sheep' => ['sheep', 'sheep'];

        yield 'uncountable fish' => ['fish', 'fish'];

        yield 'uncountable equipment' => ['equipment', 'equipment'];

        yield 'preserves case' => ['Person', 'People'];

        yield 'empty' => ['', ''];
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
        yield 'databases to database' => ['databases', 'database'];

        yield 'quizzes to quiz' => ['quizzes', 'quiz'];

        yield 'regular s' => ['books', 'book'];

        yield 'es after ch' => ['churches', 'church'];

        yield 'ies to y' => ['categories', 'category'];

        yield 'ves to lf' => ['wolves', 'wolf'];

        yield 'ves to fe' => ['knives', 'knife'];

        yield 'ses to sis' => ['analyses', 'analysis'];

        yield 'a to um' => ['data', 'datum'];

        yield 'irregular people' => ['people', 'person'];

        yield 'irregular men' => ['men', 'man'];

        yield 'irregular children' => ['children', 'child'];

        yield 'irregular mice' => ['mice', 'mouse'];

        yield 'latin radii' => ['radii', 'radius'];

        yield 'latin alumni' => ['alumni', 'alumnus'];

        yield 'uncountable sheep' => ['sheep', 'sheep'];

        yield 'series stays' => ['series', 'series'];

        yield 'news stays' => ['news', 'news'];

        yield 'preserves case' => ['People', 'Person'];

        yield 'empty' => ['', ''];
    }

    #[DataProvider('singularCases')]
    public function testSingularize(string $plural, string $singular): void
    {
        self::assertSame($singular, $this->inflector->singularize($plural));
    }

    public function testCamelizeAndPascalize(): void
    {
        self::assertSame('fooBar', $this->inflector->camelize('foo_bar'));
        self::assertSame('fooBarBaz', $this->inflector->camelize('foo-bar baz'));
        self::assertSame('FooBar', $this->inflector->pascalize('foo_bar'));
        self::assertSame('FooBar', $this->inflector->pascalize('FOO_BAR'));
        self::assertSame('', $this->inflector->pascalize(''));
    }

    public function testUnderscoreAndDasherize(): void
    {
        self::assertSame('foo_bar', $this->inflector->underscore('FooBar'));
        self::assertSame('foo_bar', $this->inflector->underscore('fooBar'));
        self::assertSame('foo_bar', $this->inflector->underscore('foo bar'));
        self::assertSame('html_parser', $this->inflector->underscore('HTMLParser'));
        self::assertSame('foo-bar', $this->inflector->dasherize('foo_bar'));
        self::assertSame('foo-bar', $this->inflector->dasherize('FooBar'));
    }

    public function testTableizeAndClassify(): void
    {
        self::assertSame('user_accounts', $this->inflector->tableize('UserAccount'));
        self::assertSame('UserAccount', $this->inflector->classify('user_accounts'));
        self::assertSame('Person', $this->inflector->classify('people'));
    }

    public function testTitleizeAndHumanize(): void
    {
        self::assertSame('Foo Bar', $this->inflector->titleize('foo_bar'));
        self::assertSame('Employee Salary', $this->inflector->titleize('employee_salary'));
        self::assertSame('Foo bar', $this->inflector->humanize('foo_bar_id'));
        self::assertSame('Author', $this->inflector->humanize('author_id'));
        self::assertSame('Foo bar', $this->inflector->humanize('foo_bar'));
        // краевые пробелы отсекаются (trim)
        self::assertSame('Foo bar', $this->inflector->humanize('  foo_bar  '));
    }

    /**
     * @return iterable<string, array{int, string}>
     */
    public static function ordinalCases(): iterable
    {
        yield '1st' => [1, '1st'];

        yield '2nd' => [2, '2nd'];

        yield '3rd' => [3, '3rd'];

        yield '4th' => [4, '4th'];

        yield '11th' => [11, '11th'];

        yield '12th' => [12, '12th'];

        yield '13th' => [13, '13th'];

        yield '21st' => [21, '21st'];

        yield '22nd' => [22, '22nd'];

        yield '23rd' => [23, '23rd'];

        yield '10th' => [10, '10th'];

        yield '14th' => [14, '14th'];

        yield '100th' => [100, '100th'];

        yield '101st' => [101, '101st'];

        yield '111th' => [111, '111th'];

        yield '113th' => [113, '113th'];
    }

    #[DataProvider('ordinalCases')]
    public function testOrdinalize(int $number, string $expected): void
    {
        self::assertSame($expected, $this->inflector->ordinalize($number));
    }

    public function testOrdinalReturnsSuffixOnly(): void
    {
        self::assertSame('st', $this->inflector->ordinal(1));
        self::assertSame('th', $this->inflector->ordinal(0));
        self::assertSame('st', $this->inflector->ordinal(-21));
    }

    public function testSlugify(): void
    {
        self::assertSame('foo-bar', $this->inflector->slugify('Foo Bar!'));
        self::assertSame('hello-world', $this->inflector->slugify('  Hello,   World  '));
        self::assertSame('foo_bar', $this->inflector->slugify('Foo Bar', '_'));
        self::assertSame('a-b-c', $this->inflector->slugify('a@b#c'));
        // разделитель — regex-спецсимвол: экранируется (preg_quote), повторы схлопываются
        self::assertSame('a.b.c', $this->inflector->slugify('a   b   c', '.'));
    }

    public function testCapitalize(): void
    {
        self::assertSame('Foo', $this->inflector->capitalize('foo'));
        self::assertSame('', $this->inflector->capitalize(''));
    }

    public function testAddIrregular(): void
    {
        // Заглавные входы нормализуются в нижний регистр (strtolower).
        $result = $this->inflector->addIrregular('Cow', 'Kine');

        self::assertSame($this->inflector, $result);
        self::assertSame('kine', $this->inflector->pluralize('cow'));
        self::assertSame('cow', $this->inflector->singularize('kine'));
    }

    public function testAddUncountable(): void
    {
        // Заглавный вход нормализуется; отмеченное слово не меняет форму.
        self::assertSame($this->inflector, $this->inflector->addUncountable('Bitcoin'));
        self::assertSame('bitcoin', $this->inflector->pluralize('bitcoin'));
        self::assertSame('bitcoin', $this->inflector->singularize('bitcoin'));
    }

    public function testAddPluralAndSingularRule(): void
    {
        self::assertSame($this->inflector, $this->inflector->addPluralRule('/(custom)$/i', '$1zes'));
        self::assertSame('customzes', $this->inflector->pluralize('custom'));

        self::assertSame($this->inflector, $this->inflector->addSingularRule('/(custom)zes$/i', '$1'));
        self::assertSame('custom', $this->inflector->singularize('customzes'));
    }

    public function testUsesCacheOnRepeatedCalls(): void
    {
        self::assertSame('categories', $this->inflector->pluralize('category'));
        self::assertSame('categories', $this->inflector->pluralize('category'));
        self::assertSame('category', $this->inflector->singularize('categories'));
        self::assertSame('category', $this->inflector->singularize('categories'));
    }

    public function testAddRuleIgnoresEmptyPattern(): void
    {
        self::assertSame($this->inflector, $this->inflector->addPluralRule('', 'x'));
        self::assertSame($this->inflector, $this->inflector->addSingularRule('', 'x'));
        // правила по умолчанию не изменились пустым паттерном
        self::assertSame('books', $this->inflector->pluralize('book'));
        self::assertSame('book', $this->inflector->singularize('books'));
    }

    public function testSingularizeFallsBackToInputWhenNoRuleMatches(): void
    {
        // слово без завершающего «s» и не подпадающее под правила — возвращается как есть
        self::assertSame('foo', $this->inflector->singularize('foo'));
    }

    /**
     * @return iterable<string, array{string, Tense, string}>
     */
    public static function conjugationCases(): iterable
    {
        // Past Simple: нерегулярные глаголы
        yield 'past go' => ['go', Tense::Past, 'went'];

        yield 'past make' => ['make', Tense::Past, 'made'];

        yield 'past think' => ['think', Tense::Past, 'thought'];

        yield 'past put' => ['put', Tense::Past, 'put'];

        // Past Simple: регулярные с орфографией
        yield 'past work' => ['work', Tense::Past, 'worked'];

        yield 'past love (e→d)' => ['love', Tense::Past, 'loved'];

        yield 'past try (y→ied)' => ['try', Tense::Past, 'tried'];

        yield 'past play (гласная+y)' => ['play', Tense::Past, 'played'];

        yield 'past stop (удвоение)' => ['stop', Tense::Past, 'stopped'];

        yield 'past plan (удвоение)' => ['plan', Tense::Past, 'planned'];

        yield 'past visit (без удвоения, длинный)' => ['visit', Tense::Past, 'visited'];

        yield 'past copyedit (Cy не в конце → +ed)' => ['copyedit', Tense::Past, 'copyedited'];

        yield 'past bomb (CVC не в конце → +ed)' => ['bomb', Tense::Past, 'bombed'];

        // Present Simple: 3-е лицо ед. ч.
        yield 'present walk' => ['walk', Tense::Present, 'walks'];

        yield 'present watch' => ['watch', Tense::Present, 'watches'];

        yield 'present pass' => ['pass', Tense::Present, 'passes'];

        yield 'present fix (правило -es вне словаря)' => ['fix', Tense::Present, 'fixes'];

        yield 'present fly (y→ies)' => ['fly', Tense::Present, 'flies'];

        yield 'present go (o→oes)' => ['go', Tense::Present, 'goes'];

        yield 'present have' => ['have', Tense::Present, 'has'];

        // «s» и «y» в середине слова не должны срабатывать (якорь $)
        yield 'present visit (s в середине)' => ['visit', Tense::Present, 'visits'];

        yield 'present systemize (y в середине)' => ['systemize', Tense::Present, 'systemizes'];

        // Future Simple
        yield 'future work' => ['work', Tense::Future, 'will work'];

        yield 'future be' => ['be', Tense::Future, 'will be'];
    }

    #[DataProvider('conjugationCases')]
    public function testConjugate(string $verb, Tense $tense, string $expected): void
    {
        self::assertSame($expected, $this->inflector->conjugate($verb, $tense));
    }

    public function testConjugateBeAllForms(): void
    {
        // be — единственный глагол с изменением по лицу и числу.
        self::assertSame('am', $this->inflector->conjugate('be', Tense::Present, Person::First));
        self::assertSame('are', $this->inflector->conjugate('be', Tense::Present, Person::Second));
        self::assertSame('is', $this->inflector->conjugate('be', Tense::Present));
        self::assertSame(
            'are',
            $this->inflector->conjugate('be', Tense::Present, Person::Third, GrammaticalNumber::Plural),
        );
        self::assertSame('was', $this->inflector->conjugate('be', Tense::Past));
        self::assertSame('was', $this->inflector->conjugate('be', Tense::Past, Person::First));
        self::assertSame('were', $this->inflector->conjugate('be', Tense::Past, Person::Second));
        self::assertSame(
            'were',
            $this->inflector->conjugate('be', Tense::Past, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testConjugateNonThirdPersonPresentKeepsBase(): void
    {
        // Не 3-е лицо ед. числа — базовая форма без -s.
        self::assertSame('work', $this->inflector->conjugate('work', Tense::Present, Person::First));
        self::assertSame(
            'work',
            $this->inflector->conjugate('work', Tense::Present, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testDeclineEnglishReturnsNumberForm(): void
    {
        // Падежной морфологии нет: возвращается форма нужного числа.
        self::assertSame('cat', $this->inflector->decline('cat', GrammaticalCase::Genitive));
        self::assertSame(
            'cats',
            $this->inflector->decline('cat', GrammaticalCase::Dative, GrammaticalNumber::Plural),
        );
    }

    public function testPluralizeByCountEnglish(): void
    {
        self::assertSame('cat', $this->inflector->pluralizeByCount('cat', 1));
        self::assertSame('cat', $this->inflector->pluralizeByCount('cat', -1));
        self::assertSame('cats', $this->inflector->pluralizeByCount('cat', 5));
        self::assertSame('cats', $this->inflector->pluralizeByCount('cat', 0));
    }

    public function testAddIrregularInvalidatesWarmCache(): void
    {
        // Прогреваем кэш стандартным результатом, затем меняем правила:
        // без сброса кэша вернулся бы устаревший результат.
        self::assertSame('cows', $this->inflector->pluralize('cow'));
        $this->inflector->addIrregular('cow', 'kine');
        self::assertSame('kine', $this->inflector->pluralize('cow'));

        self::assertSame('kine', $this->inflector->pluralize('cow'));
        self::assertSame('cow', $this->inflector->singularize('kine'));
    }

    public function testAddUncountableInvalidatesWarmCache(): void
    {
        self::assertSame('scores', $this->inflector->pluralize('score'));
        $this->inflector->addUncountable('score');
        self::assertSame('score', $this->inflector->pluralize('score'));
    }

    public function testAddPluralRuleInvalidatesWarmCache(): void
    {
        self::assertSame('boops', $this->inflector->pluralize('boop'));
        $this->inflector->addPluralRule('/(boop)$/i', '$1z');
        self::assertSame('boopz', $this->inflector->pluralize('boop'));
    }

    public function testAddSingularRuleInvalidatesWarmCache(): void
    {
        self::assertSame('boopz', $this->inflector->singularize('boopz'));
        $this->inflector->addSingularRule('/(boop)z$/i', '$1');
        self::assertSame('boop', $this->inflector->singularize('boopz'));
    }

    public function testNameCacheAccumulatesWithinBucket(): void
    {
        $inflector = new Inflector(Language::English);
        $inflector->camelize('foo_bar');
        $inflector->camelize('baz_qux');

        // Оба слова закэшированы — сброса при не переполненном кэше нет.
        self::assertCount(2, $this->nameCacheBucket($inflector, 'camelize'));
    }

    public function testNameCacheResetsExactlyAtLimit(): void
    {
        $inflector = new Inflector(Language::English);
        $property = new ReflectionProperty(Inflector::class, 'nameCache');
        $property->setValue($inflector, ['camelize' => array_fill_keys(
            array_map(static fn (int $i): string => 'w' . $i, range(1, 10000)),
            'x',
        )]);

        // На 10000 записях следующая вставка сбрасывает кэш (порог достигнут).
        $inflector->camelize('foo_bar');

        self::assertCount(1, $this->nameCacheBucket($inflector, 'camelize'));
    }

    public function testPluralCacheAccumulates(): void
    {
        $inflector = new Inflector(Language::English);
        $inflector->pluralize('cat');
        $inflector->pluralize('dog');

        // Выделенный кэш горячего пути накапливает записи до порога.
        self::assertCount(2, $this->dedicatedCache($inflector, 'pluralCache'));
    }

    public function testPluralCacheResetsExactlyAtLimit(): void
    {
        $inflector = new Inflector(Language::English);
        $property = new ReflectionProperty(Inflector::class, 'pluralCache');
        $property->setValue($inflector, array_fill_keys(
            array_map(static fn (int $i): string => 'w' . $i, range(1, 10000)),
            'x',
        ));

        // На 10000 записях следующая вставка сбрасывает кэш (порог достигнут).
        $inflector->pluralize('cat');

        self::assertCount(1, $this->dedicatedCache($inflector, 'pluralCache'));
    }

    public function testSingularCacheAccumulates(): void
    {
        $inflector = new Inflector(Language::English);
        $inflector->singularize('cats');
        $inflector->singularize('dogs');

        self::assertCount(2, $this->dedicatedCache($inflector, 'singularCache'));
    }

    public function testSingularCacheResetsExactlyAtLimit(): void
    {
        $inflector = new Inflector(Language::English);
        $property = new ReflectionProperty(Inflector::class, 'singularCache');
        $property->setValue($inflector, array_fill_keys(
            array_map(static fn (int $i): string => 'w' . $i, range(1, 10000)),
            'x',
        ));

        $inflector->singularize('cats');

        self::assertCount(1, $this->dedicatedCache($inflector, 'singularCache'));
    }

    public function testRussianPastGenderSuffixPredicate(): void
    {
        $method = new ReflectionMethod(Inflector::class, 'needsRussianPastGenderSuffix');
        $inflector = $this->inflector;

        $call = static fn (
            Language $language,
            Tense $tense,
            GrammaticalNumber $number,
            ?Gender $gender,
            string $form,
        ): bool => (bool) $method->invoke($inflector, $language, $tense, $number, $gender, $form);

        // Все условия выполнены — суффикс нужен.
        self::assertTrue($call(Language::Russian, Tense::Past, GrammaticalNumber::Singular, Gender::Feminine, 'бегал'));
        // По одному ложному условию (искусственные комбинации, недостижимые в проде):
        // каждое доказывает, что соответствующая конъюнкция необходима.
        self::assertFalse($call(Language::German, Tense::Past, GrammaticalNumber::Singular, Gender::Feminine, 'бегал'));
        self::assertFalse(
            $call(Language::Russian, Tense::Present, GrammaticalNumber::Singular, Gender::Feminine, 'бегал'),
        );
        self::assertFalse($call(Language::Russian, Tense::Past, GrammaticalNumber::Plural, Gender::Feminine, 'бегал'));
        self::assertFalse(
            $call(Language::Russian, Tense::Past, GrammaticalNumber::Singular, Gender::Masculine, 'бегал'),
        );
        self::assertFalse(
            $call(Language::Russian, Tense::Past, GrammaticalNumber::Singular, Gender::Feminine, 'бегает'),
        );
    }

    /**
     * Прочитать корзину кэша фасада через рефлексию.
     *
     * @return array<string, string> содержимое корзины
     */
    private function nameCacheBucket(Inflector $inflector, string $bucket): array
    {
        $property = new ReflectionProperty(Inflector::class, 'nameCache');

        /** @var array<string, array<string, string>> $cache */
        $cache = $property->getValue($inflector);

        return $cache[$bucket] ?? [];
    }

    public function testPluralizeServesCachedFormWithoutRecomputing(): void
    {
        $inflector = new Inflector(Language::English);

        self::assertSame('boops', $inflector->pluralize('boop'));

        // Правила меняются в обход фасада, поэтому кэш НЕ инвалидируется:
        // закэшированное значение обязано пережить смену правил.
        $this->fixedRules($inflector)->addIrregular('boop', 'boopz');

        self::assertSame('boops', $inflector->pluralize('boop'));
    }

    public function testSingularizeServesCachedFormWithoutRecomputing(): void
    {
        $inflector = new Inflector(Language::English);

        self::assertSame('boop', $inflector->singularize('boops'));

        $this->fixedRules($inflector)->addIrregular('boopz', 'boops');

        self::assertSame('boop', $inflector->singularize('boops'));
    }

    /**
     * Правила зафиксированного языка инфлектора (в обход фасада).
     *
     * Прямой доступ нужен, чтобы изменить правила, НЕ сбрасывая кэши фасада, —
     * только так тест отличает ответ из кэша от повторного вычисления.
     *
     * @param Inflector $inflector инспектируемый инфлектор
     *
     * @return AbstractRules правила зафиксированного языка
     */
    private function fixedRules(Inflector $inflector): AbstractRules
    {
        /** @var AbstractRules $rules */
        $rules = (new ReflectionProperty(Inflector::class, 'fixedRules'))->getValue($inflector);

        return $rules;
    }

    /**
     * Содержимое выделенного кэша горячего пути (pluralCache/singularCache).
     *
     * @param Inflector $inflector инспектируемый инфлектор
     * @param string $property имя свойства-кэша
     *
     * @return array<string, string> слово → форма
     */
    private function dedicatedCache(Inflector $inflector, string $property): array
    {
        /** @var array<string, string> $cache */
        $cache = (new ReflectionProperty(Inflector::class, $property))->getValue($inflector);

        return $cache;
    }
}
