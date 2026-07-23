<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Unit;

use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\English;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/**
 * Поведение базового слоя правил: кэш, флаг неисчисляемости, сохранение регистра.
 */
#[CoversClass(AbstractRules::class)]
#[CoversClass(English::class)]
final class AbstractRulesBehaviorTest extends TestCase
{
    /**
     * Прочитать приватный кэш через рефлексию.
     *
     * @return array<string, string> содержимое кэша
     */
    private function cache(AbstractRules $rules, string $property): array
    {
        $reflection = new ReflectionProperty(AbstractRules::class, $property);

        /** @var array<string, string> $value */
        $value = $reflection->getValue($rules);

        return $value;
    }

    public function testPluralCacheAccumulatesDistinctWords(): void
    {
        $rules = new English();
        $rules->pluralize('cat');
        $rules->pluralize('dog');

        // Оба слова закэшированы — сброса при не переполненном кэше нет.
        self::assertCount(2, $this->cache($rules, 'pluralCache'));
    }

    public function testSingularCacheAccumulatesDistinctWords(): void
    {
        $rules = new English();
        $rules->singularize('cats');
        $rules->singularize('dogs');

        self::assertCount(2, $this->cache($rules, 'singularCache'));
    }

    public function testPluralCacheResetsExactlyAtLimit(): void
    {
        $rules = new English();
        $reflection = new ReflectionProperty(AbstractRules::class, 'pluralCache');
        $reflection->setValue($rules, array_fill_keys(
            array_map(static fn (int $i): string => 'w' . $i, range(1, 10000)),
            'x',
        ));

        // На 10000 записях следующая вставка сбрасывает кэш (порог достигнут).
        $rules->pluralize('cat');

        self::assertCount(1, $this->cache($rules, 'pluralCache'));
    }

    public function testSingularCacheResetsExactlyAtLimit(): void
    {
        $rules = new English();
        $reflection = new ReflectionProperty(AbstractRules::class, 'singularCache');
        $reflection->setValue($rules, array_fill_keys(
            array_map(static fn (int $i): string => 'w' . $i, range(1, 10000)),
            'x',
        ));

        $rules->singularize('cats');

        self::assertCount(1, $this->cache($rules, 'singularCache'));
    }

    public function testCacheHitReturnsStoredResult(): void
    {
        $rules = new English();

        self::assertSame('cats', $rules->pluralize('cat'));
        self::assertSame('cats', $rules->pluralize('cat'));
    }

    public function testCustomUncountableKeepsWordUnchanged(): void
    {
        $rules = new English();
        $rules->addUncountable('foo');

        self::assertSame('foo', $rules->pluralize('foo'));
    }

    public function testPreserveCaseLooksAtFirstCharacterOnly(): void
    {
        $rules = new English();
        // Первая буква строчная, вторая заглавная: регистр берётся по первой.
        $rules->addIrregular('iFoo', 'ibars');

        self::assertSame('ibars', $rules->pluralize('iFoo'));
    }
}
