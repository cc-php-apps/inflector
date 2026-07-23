<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Dictionary\Gender;
use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\Lexicon;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Tense;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Словарный слой и словарно-точные склонения фасада: падежи, род, пол,
 * числительные и времена по cloudcastle/dictionary.
 */
#[CoversClass(Lexicon::class)]
#[CoversClass(Inflector::class)]
final class LexiconTest extends TestCase
{
    private function russian(): Inflector
    {
        return new Inflector(Language::Russian);
    }

    // ─────────────── Падежи со словарной точностью ───────────────

    /**
     * @return iterable<string, array{string, GrammaticalCase, GrammaticalNumber, string}>
     */
    public static function dictionaryCases(): iterable
    {
        yield 'человек ins:pl' => ['человек', GrammaticalCase::Instrumental, GrammaticalNumber::Plural, 'людьми'];

        yield 'человек gen:pl' => ['человек', GrammaticalCase::Genitive, GrammaticalNumber::Plural, 'людей'];

        yield 'время gen:sg' => ['время', GrammaticalCase::Genitive, GrammaticalNumber::Singular, 'времени'];

        yield 'дочь ins:pl' => ['дочь', GrammaticalCase::Instrumental, GrammaticalNumber::Plural, 'дочерьми'];

        yield 'путь dat:sg' => ['путь', GrammaticalCase::Dative, GrammaticalNumber::Singular, 'пути'];
    }

    #[DataProvider('dictionaryCases')]
    public function testDeclineUsesDictionaryForIrregularWords(
        string $word,
        GrammaticalCase $case,
        GrammaticalNumber $number,
        string $expected,
    ): void {
        self::assertSame($expected, $this->russian()->decline($word, $case, $number));
    }

    public function testDeclineFallsBackToRulesForRegularWords(): void
    {
        // «стол» — регулярное слово, словарь его не знает
        self::assertSame('стола', $this->russian()->decline('стол', GrammaticalCase::Genitive));
    }

    // ─────────────── Числительные ───────────────

    /**
     * @return iterable<string, array{string, int, string}>
     */
    public static function countForms(): iterable
    {
        yield '1 человек' => ['человек', 1, 'человек'];

        yield '2 человека' => ['человек', 2, 'человека'];

        yield '5 человек (cnt)' => ['человек', 5, 'человек'];

        yield '11 человек' => ['человек', 11, 'человек'];

        yield '21 человек' => ['человек', 21, 'человек'];

        yield '3 года' => ['год', 3, 'года'];

        yield '5 лет' => ['год', 5, 'лет'];

        yield '100 лет' => ['год', 100, 'лет'];

        yield '2 ребёнка' => ['ребёнок', 2, 'ребёнка'];

        yield '7 детей' => ['ребёнок', 7, 'детей'];

        yield '4 человека' => ['человек', 4, 'человека'];

        yield '10 человек' => ['человек', 10, 'человек'];

        yield '12 человек' => ['человек', 12, 'человек'];

        yield '14 человек' => ['человек', 14, 'человек'];

        yield '15 человек' => ['человек', 15, 'человек'];

        yield '20 человек' => ['человек', 20, 'человек'];

        yield '22 человека' => ['человек', 22, 'человека'];

        yield '24 человека' => ['человек', 24, 'человека'];

        yield '25 человек' => ['человек', 25, 'человек'];

        yield '111 человек' => ['человек', 111, 'человек'];

        // 411: mod 100 = 11 (исключение 11–14), а mod 99 = 15 — ловит порчу делителя
        yield '411 человек' => ['человек', 411, 'человек'];

        yield '-5 человек' => ['человек', -5, 'человек'];

        yield '0 человек' => ['человек', 0, 'человек'];
    }

    #[DataProvider('countForms')]
    public function testPluralizeByCountDictionaryAccuracy(string $word, int $count, string $expected): void
    {
        self::assertSame($expected, $this->russian()->pluralizeByCount($word, $count));
    }

    public function testPluralizeByCountEnglishIrregular(): void
    {
        $en = new Inflector(Language::English);

        self::assertSame('child', $en->pluralizeByCount('child', 1));
        self::assertSame('children', $en->pluralizeByCount('child', 5));
    }

    // ─────────────── Времена и род ───────────────

    public function testConjugatePastByGenderFromDictionary(): void
    {
        $ru = $this->russian();

        self::assertSame('шёл', $ru->conjugate('идти', Tense::Past));
        self::assertSame(
            'шла',
            $ru->conjugate('идти', Tense::Past, Person::Third, GrammaticalNumber::Singular, Gender::Feminine),
        );
        self::assertSame(
            'шло',
            $ru->conjugate('идти', Tense::Past, Person::Third, GrammaticalNumber::Singular, Gender::Neuter),
        );
        self::assertSame('шли', $ru->conjugate('идти', Tense::Past, Person::Third, GrammaticalNumber::Plural));
    }

    public function testConjugatePastByGenderForRegularVerbs(): void
    {
        $ru = $this->russian();

        // регулярный глагол — правила плюс родовой суффикс
        self::assertSame('работал', $ru->conjugate('работать', Tense::Past));
        self::assertSame(
            'работала',
            $ru->conjugate('работать', Tense::Past, Person::Third, GrammaticalNumber::Singular, Gender::Feminine),
        );
        self::assertSame(
            'работало',
            $ru->conjugate('работать', Tense::Past, Person::Third, GrammaticalNumber::Singular, Gender::Neuter),
        );
    }

    public function testGenderSuffixIsNotAppliedOutsidePastSingular(): void
    {
        $ru = self::russian();

        // настоящее время не получает родового суффикса
        self::assertSame(
            'работает',
            $ru->conjugate('работать', Tense::Present, Person::Third, GrammaticalNumber::Singular, Gender::Feminine),
        );
        // множественное число блокирует родовой суффикс
        self::assertSame(
            'работали',
            $ru->conjugate('работать', Tense::Past, Person::Third, GrammaticalNumber::Plural, Gender::Feminine),
        );
        // мужской род оставляет форму правил без изменений
        self::assertSame(
            'работал',
            $ru->conjugate('работать', Tense::Past, Person::Third, GrammaticalNumber::Singular, Gender::Masculine),
        );
    }

    public function testConjugatePresentAndEnglishIrregular(): void
    {
        self::assertSame('идёт', $this->russian()->conjugate('идти', Tense::Present));
        self::assertSame(
            'идём',
            $this->russian()->conjugate('идти', Tense::Present, Person::First, GrammaticalNumber::Plural),
        );

        $en = new Inflector(Language::English);
        self::assertSame('went', $en->conjugate('go', Tense::Past));
        self::assertSame('goes', $en->conjugate('go', Tense::Present));
    }

    // ─────────────── Род и пол ───────────────

    public function testGenderOfNoun(): void
    {
        $ru = $this->russian();

        self::assertSame(Gender::Neuter, $ru->gender('время'));
        self::assertSame(Gender::Feminine, $ru->gender('мать'));
        self::assertSame(Gender::Common, $ru->gender('сирота'));

        // Слова вне словаря определяются эвристикой по окончанию.
        self::assertSame(Gender::Masculine, $ru->gender('стол'));
        self::assertSame(Gender::Feminine, $ru->gender('книга'));
        self::assertSame(Gender::Neuter, $ru->gender('окно'));
        self::assertSame(Gender::Masculine, $ru->gender('рубль'));  // муж. на «-ь»
        self::assertSame(Gender::Feminine, $ru->gender('ночь'));    // жен. на «-ь»
        self::assertSame(Gender::Masculine, $ru->gender('папа'));   // исключение на «-а»
        self::assertSame(Gender::Masculine, $ru->gender('герой'));  // на «-й»
        self::assertNull($ru->gender(''));                          // пустая строка

        // Языки без родовой эвристики возвращают null (базовое правило).
        self::assertNull((new Inflector(Language::English))->gender('table'));
    }

    public function testGenderOfNameIncludingObliqueForms(): void
    {
        $ru = $this->russian();

        self::assertSame(Gender::Masculine, $ru->genderOfName('Александр'));
        self::assertSame(Gender::Feminine, $ru->genderOfName('Александра'));
        self::assertSame(Gender::Masculine, $ru->genderOfName('Петре'));
        self::assertSame(Gender::Common, $ru->genderOfName('Саша'));
        self::assertNull($ru->genderOfName('Гэндальф'));
    }

    public function testDeclineNameByDictionary(): void
    {
        $ru = $this->russian();

        self::assertSame('Любови', $ru->declineName('Любовь', GrammaticalCase::Genitive));
        self::assertSame('Льва', $ru->declineName('Лев', GrammaticalCase::Genitive));
        self::assertSame('Ильёй', $ru->declineName('Илья', GrammaticalCase::Instrumental));
    }

    public function testDeclineNameOutsideDictionaryFallsBackToRules(): void
    {
        // имени нет в словаре — склоняется правилами как обычное слово
        $form = $this->russian()->declineName('Иванов', GrammaticalCase::Genitive);

        self::assertNotSame('', $form);
    }

    // ─────────────── Плюрализация словарной точности ───────────────

    public function testPluralizeAndSingularizeUseDictionary(): void
    {
        $ru = $this->russian();

        self::assertSame('дети', $ru->pluralize('ребёнок'));
        self::assertSame('ребёнок', $ru->singularize('дети'));
        self::assertSame('чудеса', $ru->pluralize('чудо'));
    }

    // ─────────────── Lexicon напрямую: отсутствующие словари ───────────────

    public function testLexiconReturnsNullForMissingDictionary(): void
    {
        // фамилий в поставке нет ни для одного языка
        self::assertNull(Lexicon::nameCaseForm(Language::English, 'Smith', GrammaticalCase::Genitive));
        // английские имена не поставляются
        self::assertNull(Lexicon::nameGender(Language::English, 'John'));
    }

    public function testLexiconVerbFormReturnsNullWhenNoVerbDictionary(): void
    {
        // словаря глаголов для болгарского нет — спряжение выполняют правила языка
        self::assertNull(
            Lexicon::verbForm(Language::Bulgarian, 'искам', Tense::Present, Person::First, GrammaticalNumber::Singular),
        );
    }

    public function testLexiconNounFormsAreNullWithoutNounDictionary(): void
    {
        // для болгарского словаря существительных нет — все обращения дают null
        self::assertNull(
            Lexicon::caseForm(Language::Bulgarian, 'стол', GrammaticalCase::Genitive, GrammaticalNumber::Singular),
        );
        self::assertNull(Lexicon::pluralForm(Language::Bulgarian, 'стол'));
        self::assertNull(Lexicon::singularForm(Language::Bulgarian, 'столове'));
        self::assertNull(Lexicon::countForm(Language::Bulgarian, 'стол'));
        self::assertNull(Lexicon::nounGender(Language::Bulgarian, 'стол'));
    }

    public function testLexiconNameCaseFormDeclinesFoundName(): void
    {
        // имя есть в русском словаре — возвращается склонённая форма (не null)
        self::assertSame(
            'Александра',
            Lexicon::nameCaseForm(Language::Russian, 'Александр', GrammaticalCase::Genitive),
        );
    }

    public function testLexiconVerbFormBePastByPersonAndNumber(): void
    {
        // «you were / they were / I was» — форма прошедшего be по лицу и числу
        self::assertSame(
            'was',
            Lexicon::verbForm(Language::English, 'be', Tense::Past, Person::First, GrammaticalNumber::Singular),
        );
        self::assertSame(
            'were',
            Lexicon::verbForm(Language::English, 'be', Tense::Past, Person::Second, GrammaticalNumber::Singular),
        );
        self::assertSame(
            'were',
            Lexicon::verbForm(Language::English, 'be', Tense::Past, Person::Third, GrammaticalNumber::Plural),
        );
        // у go множественной формы прошедшего нет — общая
        self::assertSame(
            'went',
            Lexicon::verbForm(Language::English, 'go', Tense::Past, Person::Third, GrammaticalNumber::Plural),
        );
    }

    public function testLexiconVerbFormReturnsNullForUnknownTenseCombination(): void
    {
        // будущего времени в словаре английских глаголов нет
        self::assertNull(
            Lexicon::verbForm(Language::English, 'go', Tense::Future, Person::First, GrammaticalNumber::Singular),
        );
        // неизвестный глагол
        self::assertNull(
            Lexicon::verbForm(
                Language::Russian,
                'программировать',
                Tense::Past,
                Person::Third,
                GrammaticalNumber::Singular,
            ),
        );
    }
}
