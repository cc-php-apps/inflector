<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\LanguageDetector;
use CloudCastle\Inflector\Transliterator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Транслитерация кириллица ↔ латиница и автоопределение языка.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(Transliterator::class)]
#[CoversClass(LanguageDetector::class)]
final class TransliterationTest extends TestCase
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
    public static function toLatinCases(): iterable
    {
        yield 'простое слово' => ['привет', 'privet'];

        yield 'шипящие' => ['щука', 'shchuka'];

        yield 'жч' => ['жучка', 'zhuchka'];

        yield 'ё' => ['ёж', 'yozh'];

        yield 'заглавные' => ['Москва', 'Moskva'];

        yield 'хц' => ['цех', 'tsekh'];

        yield 'ю я' => ['юля', 'yulya'];

        yield 'ъ и ь опускаются' => ['объезд день', 'obezd den'];

        yield 'смешанный текст' => ['тест abc 123', 'test abc 123'];
    }

    #[DataProvider('toLatinCases')]
    public function testToLatin(string $cyrillic, string $latin): void
    {
        self::assertSame($latin, $this->inflector->toLatin($cyrillic));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function toCyrillicCases(): iterable
    {
        yield 'простое слово' => ['privet', 'привет'];

        yield 'многобуквенные сначала' => ['shchuka', 'щука'];

        yield 'zh' => ['zhar', 'жар'];

        yield 'заглавные' => ['Moskva', 'Москва'];

        yield 'yo' => ['yozh', 'ёж'];

        yield 'kh' => ['kholm', 'холм'];

        yield 'смешанный' => ['test 123', 'тест 123'];
    }

    #[DataProvider('toCyrillicCases')]
    public function testToCyrillic(string $latin, string $cyrillic): void
    {
        self::assertSame($cyrillic, $this->inflector->toCyrillic($latin));
    }

    public function testTransliterateAutoDirection(): void
    {
        // Кириллица переводится в латиницу, латиница — в кириллицу.
        self::assertSame('privet', $this->inflector->transliterate('привет'));
        self::assertSame('привет', $this->inflector->transliterate('privet'));
    }

    public function testRoundTripForUnambiguousText(): void
    {
        $source = 'молоко';

        self::assertSame($source, $this->inflector->toCyrillic($this->inflector->toLatin($source)));
    }

    /**
     * @return iterable<string, array{string, Language}>
     */
    public static function detectionCases(): iterable
    {
        yield 'кириллица' => ['привет', Language::Russian];

        yield 'кириллица фраза' => ['стол и стул', Language::Russian];

        yield 'немецкий умлаут' => ['schön', Language::German];

        yield 'немецкий ß' => ['straße', Language::German];

        yield 'испанский ñ' => ['mañana', Language::Spanish];

        yield 'испанский á' => ['está', Language::Spanish];

        yield 'французский ç' => ['français', Language::French];

        yield 'французский циркумфлекс' => ['château', Language::French];

        yield 'английский по умолчанию' => ['hello', Language::English];

        // Скандинавская диакритика (å/æ) не входит во французский набор:
        // не должна ошибочно опознаваться как французский (без поддержки → английский).
        yield 'скандинавское å не французский' => ['blåbær', Language::English];

        yield 'английские стоп-слова' => ['the cat and the dog', Language::English];

        yield 'немецкие стоп-слова' => ['der Hund und die Katze', Language::German];

        yield 'немецкие стоп-слова в верхнем регистре' => ['DER UND DIE', Language::German];

        yield 'французские стоп-слова' => ['le chat et le chien', Language::French];

        yield 'испанские стоп-слова' => ['los gatos para los perros', Language::Spanish];
    }

    #[DataProvider('detectionCases')]
    public function testDetectLanguage(string $text, Language $expected): void
    {
        self::assertSame($expected, $this->inflector->detectLanguage($text));
    }

    public function testAutoModeInflectsPerWordLanguage(): void
    {
        // Один экземпляр без языка: русское слово склоняется по-русски,
        // английское — по-английски, немецкое (по умлауту) — по-немецки.
        self::assertSame('столы', $this->inflector->pluralize('стол'));
        self::assertSame('categories', $this->inflector->pluralize('category'));
        self::assertSame('Buch', $this->inflector->singularize('Bücher'));
    }

    public function testSlugifyTransliteratesCyrillic(): void
    {
        self::assertSame('privet-mir', $this->inflector->slugify('Привет мир'));
        self::assertSame('moya-stranitsa-2024', $this->inflector->slugify('Моя страница 2024'));
        // Полностью заглавная кириллица: регистронезависимое обнаружение (/i)
        self::assertSame('privet', $this->inflector->slugify('ПРИВЕТ'));
    }

    public function testTransliterateDetectsUppercaseCyrillic(): void
    {
        // Автонаправление регистронезависимо: ПРИВЕТ — кириллица → латиница.
        self::assertSame('PRIVET', $this->inflector->transliterate('ПРИВЕТ'));
    }

    public function testDetectUppercaseDiacritics(): void
    {
        // Регистронезависимое обнаружение диакритики (/i).
        self::assertSame(Language::Russian, $this->inflector->detectLanguage('ПРИВЕТ'));
        self::assertSame(Language::German, $this->inflector->detectLanguage('SCHÖN'));
        self::assertSame(Language::Spanish, $this->inflector->detectLanguage('MAÑANA'));
        self::assertSame(Language::French, $this->inflector->detectLanguage('ÇA VA'));
    }

    public function testDetectByStopWordsMajorityWins(): void
    {
        // Первым идёт французское «le», но немецких стоп-слов больше —
        // побеждает большинство голосов (arsort), а не первое совпадение.
        self::assertSame(
            Language::German,
            $this->inflector->detectLanguage('le der und die das'),
        );
    }
}
