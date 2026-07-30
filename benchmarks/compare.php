<?php

declare(strict_types=1);

/**
 * Сравнительный прогон cloud-castle/inflector против аналогов на ОДИНАКОВОЙ
 * операции: образовать множественное число набора слов (регулярные +
 * нерегулярные). Все операции устроены одинаково — прямой foreach с одним
 * вызовом на слово, без array_map/обёрток, чтобы харнесс не давал форы.
 * Наивное правило `+s`/`+es` помечено как baseline.
 *
 * Память измеряется в ИЗОЛЯЦИИ: при `--memory <target>` создаётся только целевая
 * библиотека (ленивые фабрики), иначе загрузка всех аналогов исказила бы замер.
 * Корректность проверяется на трудных словах реальными вызовами. Пишет
 * var/comparison/results.json.
 *
 * @internal инструмент разработки
 */

require __DIR__ . '/../vendor/autoload.php';

use CloudCastle\Inflector\Inflector;
use Doctrine\Inflector\InflectorFactory;
use ICanBoogie\Inflector as IcanInflector;
use Illuminate\Support\Str;
use Symfony\Component\String\Inflector\EnglishInflector;

const ITERATIONS = 40000;
const RUNS = 4;

/** Трудные слова и правильная форма мн. числа — для матрицы корректности. */
const CASES = [
    'phenomenon' => 'phenomena',
    'index' => 'indices',
    'matrix' => 'matrices',
    'cactus' => 'cacti',
    'criterion' => 'criteria',
];

/** Представительная разнородная нагрузка: регулярные + нерегулярные слова. */
$words = [
    'book', 'city', 'bus', 'box', 'child', 'man', 'woman', 'mouse', 'person',
    'analysis', 'index', 'matrix', 'cactus', 'phenomenon', 'criterion', 'leaf',
    'knife', 'life', 'hero', 'potato',
];

$naive = static function (string $word): string {
    if (preg_match('/(s|x|z|ch|sh)$/', $word)) {
        return $word . 'es';
    }

    return $word . 's';
};

/**
 * Ленивые фабрики: каждая создаёт СВОЮ библиотеку только при вызове и возвращает
 * функцию образования мн. числа. Ключ — в изоляции памяти: `--memory <target>`
 * дёргает лишь одну фабрику, поэтому в процесс попадает только целевая библиотека.
 *
 * @var array<string, callable(): callable(string): string> $makePluralizer
 */
$makePluralizer = [
    'cloud-castle/inflector' => static function (): callable {
        $inflector = new Inflector();

        return $inflector->pluralize(...);
    },
    'doctrine/inflector' => static function (): callable {
        $inflector = InflectorFactory::create()->build();

        return $inflector->pluralize(...);
    },
    'symfony/string' => static function (): callable {
        $inflector = new EnglishInflector();

        return static function (string $word) use ($inflector): string {
            $forms = $inflector->pluralize($word);

            return (string) end($forms);
        };
    },
    'icanboogie/inflector' => static function (): callable {
        $inflector = IcanInflector::get();

        return static fn (string $word): string => $inflector->pluralize($word);
    },
    'illuminate/support' => static fn (): callable => Str::plural(...),
    'native/naive' => static fn (): callable => $naive,
];

$runLoop = static function (callable $pluralize) use ($words): array {
    $out = [];

    foreach ($words as $word) {
        $out[] = $pluralize($word);
    }

    return $out;
};

$memoryTarget = null;

foreach ($argv as $index => $arg) {
    if ($arg === '--memory' && isset($argv[$index + 1])) {
        $memoryTarget = $argv[$index + 1];
    }
}

if ($memoryTarget !== null) {
    $make = $makePluralizer[$memoryTarget] ?? null;

    if ($make === null) {
        fwrite(STDERR, "Неизвестный аналог: {$memoryTarget}\n");
        exit(1);
    }

    $pluralize = $make();

    for ($i = 0; $i < ITERATIONS; $i++) {
        $runLoop($pluralize);
    }

    echo (int) round(memory_get_peak_usage(false) / 1024);
    exit(0);
}

// Разрешаем все пул-функции один раз (для перфа и корректности).
/** @var array<string, callable(string): string> $pluralizers */
$pluralizers = array_map(static fn (callable $make): callable => $make(), $makePluralizer);

$correctnessMatrix = [];

foreach ($pluralizers as $name => $pluralize) {
    $row = [];

    foreach (CASES as $word => $expected) {
        $row[] = $pluralize($word) === $expected;
    }

    $correctnessMatrix[$name] = $row;
}

$performance = [];
$memory = [];

foreach ($pluralizers as $name => $pluralize) {
    $runLoop($pluralize);
    $best = INF;

    for ($run = 0; $run < RUNS; $run++) {
        $start = hrtime(true);

        for ($i = 0; $i < ITERATIONS; $i++) {
            $runLoop($pluralize);
        }

        $best = min($best, (float) (hrtime(true) - $start) / 1e6);
    }

    $performance[$name] = round($best, 1);

    $command = sprintf('%s %s --memory %s', escapeshellarg(PHP_BINARY), escapeshellarg(__FILE__), escapeshellarg($name));
    $memory[$name] = (int) trim((string) shell_exec($command));
}

$result = [
    'package' => 'cloud-castle/inflector',
    'own' => 'cloud-castle/inflector',
    'generated_at' => gmdate('c'),
    'php_version' => PHP_VERSION,
    'competitors' => array_keys($makePluralizer),
    'baselines' => ['native/naive'],
    'labels' => [
        'cloud-castle/inflector' => 'CloudCastle',
        'doctrine/inflector' => 'doctrine',
        'symfony/string' => 'symfony',
        'icanboogie/inflector' => 'icanboogie',
        'illuminate/support' => 'illuminate',
        'native/naive' => 'наивно¹',
    ],
    'features' => [
        'capabilities' => [
            'Число: pluralize + singularize',
            'Регистр: camelize/classify/tableize/underscore',
            'Порядковые числительные (ordinalize)',
            'Slugify с транслитерацией (Unicode → ASCII)',
            'Многоязычность с грамматическими падежами',
            'Склонение с беглой гласной (отец → отца)',
            'Форматирование дат с падежом месяца (8 языков)',
        ],
        'matrix' => [
            'cloud-castle/inflector' => [true, true, true, true, true, true, true],
            'doctrine/inflector' => [true, true, false, false, false, false, false],
            'symfony/string' => [true, true, false, true, false, false, false],
            'icanboogie/inflector' => [true, true, true, false, false, false, false],
            'illuminate/support' => [true, true, true, true, false, false, false],
            'native/naive' => [false, false, false, false, false, false, false],
        ],
    ],
    'security' => [
        'capabilities' => array_map(
            static fn (string $word, string $expected): string => "Правильная форма: {$word} → {$expected}",
            array_keys(CASES),
            array_values(CASES),
        ),
        'matrix' => $correctnessMatrix,
    ],
    'performance' => [
        'operation' => 'Образование мн. числа ' . count($words) . ' слов, ' . number_format(ITERATIONS, 0, '.', ' ') . ' раз (минимум из ' . RUNS . ')',
        'unit' => 'мс',
        'results' => $performance,
    ],
    'memory' => [
        'operation' => 'Пик памяти на ' . number_format(ITERATIONS, 0, '.', ' ') . ' операций (изолированный процесс, только целевая библиотека)',
        'unit' => 'KB',
        'results' => $memory,
    ],
];

@mkdir(__DIR__ . '/../var/comparison', 0o775, true);
file_put_contents(
    __DIR__ . '/../var/comparison/results.json',
    json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
);

echo "Сравнение записано в var/comparison/results.json\n";
