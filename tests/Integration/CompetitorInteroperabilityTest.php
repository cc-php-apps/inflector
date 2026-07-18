<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Integration;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use Doctrine\Inflector\InflectorFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\String\UnicodeString;

/**
 * Совместимость и охват против популярных инфлекторов.
 *
 * На регулярном английском результат совпадает с doctrine/inflector, но
 * пакет дополнительно склоняет по падежам и транслитерирует кириллицу в обе
 * стороны — чего англоцентричные doctrine и symfony/string не умеют.
 */
#[CoversClass(Inflector::class)]
final class CompetitorInteroperabilityTest extends TestCase
{
    public function testPluralizesRegularEnglishLikeDoctrine(): void
    {
        $ours = new Inflector(Language::English);
        $doctrine = InflectorFactory::create()->build();

        $words = ['cat', 'house', 'category', 'box', 'city', 'book', 'car', 'table', 'phone', 'order'];

        foreach ($words as $word) {
            self::assertSame(
                $doctrine->pluralize($word),
                $ours->pluralize($word),
                'расхождение множественного числа для ' . $word,
            );
        }
    }

    public function testDeclinesRussianBeyondReachOfEnglishInflectors(): void
    {
        $ours = new Inflector(Language::Russian);

        $nominative = $ours->decline('город', GrammaticalCase::Nominative);
        $genitive = $ours->decline('город', GrammaticalCase::Genitive);
        $dative = $ours->decline('город', GrammaticalCase::Dative);

        // Разные падежи дают разные формы — морфология, недоступная
        // англоцентричным doctrine/symfony.
        self::assertSame('город', $nominative);
        self::assertSame('города', $genitive);
        self::assertSame('городу', $dative);
    }

    public function testTransliteratesCyrillicBothWaysUnlikeSymfonyAscii(): void
    {
        $ours = new Inflector(Language::Russian);

        // symfony/string умеет только одностороннюю ASCII-транслитерацию.
        self::assertSame('Moskva', (new UnicodeString('Москва'))->ascii()->toString());

        // Наш транслитератор восстанавливает и обратное направление.
        self::assertSame('Moskva', $ours->toLatin('Москва'));
        self::assertSame('Москва', $ours->toCyrillic('Moskva'));
    }
}
