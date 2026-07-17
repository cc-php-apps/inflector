<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Tests\Integration;

use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\English;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Совместные сценарии инфлексии: цепочки преобразований, пользовательские правила,
 * поведение кэша под нагрузкой.
 */
#[CoversClass(Inflector::class)]
#[CoversClass(English::class)]
#[CoversClass(AbstractRules::class)]
final class InflectionPipelineTest extends TestCase
{
    public function testOrmNamingRoundTrip(): void
    {
        $inflector = new Inflector();

        // Имя класса → таблица → снова класс: типичный ORM-цикл.
        self::assertSame('user_accounts', $inflector->tableize('UserAccount'));
        self::assertSame('UserAccount', $inflector->classify('user_accounts'));
        self::assertSame('UserAccount', $inflector->classify($inflector->tableize('UserAccount')));
    }

    public function testHumanReadableLabelPipeline(): void
    {
        $inflector = new Inflector();

        self::assertSame('Employee Salaries', $inflector->titleize('employee_salaries'));
        self::assertSame('Employee salary', $inflector->humanize('employee_salary_id'));
        self::assertSame('article-category', $inflector->dasherize($inflector->underscore('ArticleCategory')));
    }

    public function testCustomRulesCoexistWithDefaults(): void
    {
        $inflector = new Inflector();
        $inflector
            ->addIrregular('cow', 'kine')
            ->addUncountable('bitcoin')
            ->addPluralRule('/(foo)$/i', '$1zes');

        self::assertSame('kine', $inflector->pluralize('cow'));
        self::assertSame('bitcoin', $inflector->pluralize('bitcoin'));
        self::assertSame('foozes', $inflector->pluralize('foo'));
        // правила по умолчанию продолжают работать
        self::assertSame('categories', $inflector->pluralize('category'));
        self::assertSame('people', $inflector->pluralize('person'));
    }

    public function testCacheEvictionPreservesCorrectness(): void
    {
        $inflector = new Inflector();

        // Уникальных входов больше лимита кэша (10000): кэши числа и преобразований
        // имён должны сбрасываться, не теряя корректности результатов по умолчанию.
        for ($n = 0; $n < 12_000; $n++) {
            $inflector->pluralize('word' . $n);
            $inflector->singularize('words' . $n);
            $inflector->camelize('foo_bar_' . $n);
            $inflector->underscore('FooBar' . $n);
            $inflector->tableize('Model' . $n);
            $inflector->classify('models_' . $n);
        }

        self::assertSame('categories', $inflector->pluralize('category'));
        self::assertSame('person', $inflector->singularize('people'));
        self::assertSame('fooBar', $inflector->camelize('foo_bar'));
        self::assertSame('user_accounts', $inflector->tableize('UserAccount'));
    }
}
