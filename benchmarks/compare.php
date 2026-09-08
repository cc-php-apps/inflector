<?php

declare(strict_types=1);

/**
 * Сравнительный прогон cloud-castle/inflector против аналогов на ОДИНАКОВОЙ
 * операции: образовать множественное число набора слов (регулярные +
 * нерегулярные). Все операции устроены одинаково — прямой foreach с одним
 * вызовом на слово, без array_map/обёрток, чтобы харнесс не давал форы.
 * Наивное правило `+s`/`+es` помечено как baseline.
 *
 * Память измеряется в ИЗОЛЯЦИИ и КАК ДЕЛЬТА: при `--memory <target>` в отдельном
 * процессе создаётся только целевая библиотека (ленивые фабрики), а из результата
 * вычитается baseline — тот же процесс с автозагрузчиком, данными и прогретым
 * циклом, но без единого класса библиотеки. Поэтому в таблицу попадает
 * потребление самой библиотеки, а не интерпретатора, autoload и харнесса.
 * Корректность проверяется на трудных словах реальными вызовами. Пишет
 * var/comparison/results.json.
 *
 * @internal инструмент разработки
 */

require __DIR__ . '/../vendor/autoload.php';

use CloudCastle\Inflector\Inflector;
use Cake\Utility\Inflector as CakeInflector;
use Doctrine\Inflector\InflectorFactory;
use ICanBoogie\Inflector as IcanInflector;
use Illuminate\Support\Str;
use Symfony\Component\String\Inflector\EnglishInflector;

const ITERATIONS = 40000;
const RUNS = 4;

/** Прогревочные прогоны до baseline: аллокации харнесса не входят в замер памяти. */
const WARMUP_ITERATIONS = 200;

/** Уникальных слов в каждой из двух волн теста утечек памяти. */
const LEAK_ITERATIONS = 20000;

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
    'cakephp/utility' => static fn (): callable => CakeInflector::pluralize(...),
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
$leakTarget = null;

foreach ($argv as $index => $arg) {
    if ($arg === '--memory' && isset($argv[$index + 1])) {
        $memoryTarget = $argv[$index + 1];
    }

    if ($arg === '--leak' && isset($argv[$index + 1])) {
        $leakTarget = $argv[$index + 1];
    }
}

if ($leakTarget !== null) {
    $make = $makePluralizer[$leakTarget] ?? null;

    if ($make === null) {
        fwrite(STDERR, "Неизвестный аналог: {$leakTarget}\n");
        exit(1);
    }

    $pluralize = $make();

    // Первая волна уникальных слов прогревает библиотеку: классы загружены,
    // внутренние таблицы построены, кэши заполнены до своего потолка.
    for ($i = 0; $i < LEAK_ITERATIONS; $i++) {
        $pluralize('leakword' . $i);
    }

    gc_collect_cycles();
    $afterWarmup = memory_get_usage(false);

    // Вторая волна — столько же НОВЫХ уникальных слов. Библиотека без утечки
    // держит память на прежнем уровне (кэш ограничен либо отсутствует);
    // неограниченный внутренний кэш растёт линейно и виден как утечка.
    for ($i = LEAK_ITERATIONS; $i < LEAK_ITERATIONS * 2; $i++) {
        $pluralize('leakword' . $i);
    }

    gc_collect_cycles();

    echo (int) round(max(memory_get_usage(false) - $afterWarmup, 0) / 1024);
    exit(0);
}

if ($memoryTarget !== null) {
    $make = $makePluralizer[$memoryTarget] ?? null;

    if ($make === null) {
        fwrite(STDERR, "Неизвестный аналог: {$memoryTarget}\n");
        exit(1);
    }

    // Прогрев на встроенной функции: буфер результатов, внутренние структуры
    // цикла и строковый интернинг аллоцируются ДО baseline, поэтому в замер
    // попадает только то, что добавила сама библиотека, а не харнесс.
    $warmup = static fn (string $word): string => $word . 's';

    for ($i = 0; $i < WARMUP_ITERATIONS; $i++) {
        $runLoop($warmup);
    }

    gc_collect_cycles();

    // Baseline: PHP-процесс с автозагрузчиком, данными и прогретым циклом,
    // но БЕЗ единого класса целевой библиотеки (фабрики ленивые).
    $baselineResident = memory_get_usage(false);
    $baselinePeak = memory_get_peak_usage(false);

    // Только здесь автозагрузчик подтягивает классы аналога.
    $pluralize = $make();

    for ($i = 0; $i < ITERATIONS; $i++) {
        $runLoop($pluralize);
    }

    // Потребление библиотеки = прирост над baseline: резидентный след (классы,
    // таблицы правил, кэши) либо пиковый, если при работе он оказался выше.
    $footprint = max(
        memory_get_usage(false) - $baselineResident,
        memory_get_peak_usage(false) - $baselinePeak,
        0,
    );

    echo (int) round($footprint / 1024);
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
$leaks = [];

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

    $isolated = static fn (string $mode): string => trim((string) shell_exec(sprintf(
        '%s %s %s %s',
        escapeshellarg(PHP_BINARY),
        escapeshellarg(__FILE__),
        $mode,
        escapeshellarg($name),
    )));

    $memory[$name] = (int) $isolated('--memory');
    $leaks[$name] = (int) $isolated('--leak');
}

/**
 * Объективные признаки качества кода, измеренные по исходникам аналогов.
 *
 * Читаются реальные файлы установленных пакетов, а не заявления авторов:
 * доля файлов со строгой типизацией, типы возвращаемых значений публичных
 * методов, минимальная версия PHP и число сторонних runtime-зависимостей.
 *
 * @param string $packageDir каталог пакета внутри vendor
 *
 * @return array{strict: bool, returnTypes: bool, modernPhp: bool, noThirdParty: bool}
 */
$inspectQuality = static function (string $packageDir): array {
    $root = \dirname(__DIR__) . '/vendor/' . $packageDir;
    $files = [];

    if (is_dir($root . '/src')) {
        /** @var iterable<\SplFileInfo> $iterator */
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src'));

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }
    }

    $total = \count($files);
    $strict = 0;
    $methods = 0;
    $typed = 0;

    foreach ($files as $path) {
        $code = (string) file_get_contents($path);

        if (str_contains($code, 'declare(strict_types=1)')) {
            $strict++;
        }

        // Конструкторы и деструкторы исключены: тип возврата им запрещён
        // синтаксисом, и их учёт занижал бы оценку любому пакету.
        $signature = '/public function (?!__construct|__destruct)\w+\s*\([^)]*\)/u';
        $methods += preg_match_all($signature, $code);
        $typed += preg_match_all(rtrim($signature, '/u') . '\s*:/u', $code);
    }

    $composer = $root . '/composer.json';
    /** @var array{require?: array<string, string>} $manifest */
    $manifest = is_file($composer)
        ? json_decode((string) file_get_contents($composer), true, 512, JSON_THROW_ON_ERROR)
        : [];
    $require = $manifest['require'] ?? [];
    $php = (string) ($require['php'] ?? '');

    $thirdParty = array_filter(
        array_keys($require),
        static fn (string $dep): bool => $dep !== 'php'
            && !str_starts_with($dep, 'ext-')
            && !str_starts_with($dep, 'psr/')
            && !str_starts_with($dep, 'cloud-castle/'),
    );

    return [
        'strict' => $total > 0 && $strict === $total,
        'returnTypes' => $methods > 0 && $typed === $methods,
        'modernPhp' => (bool) preg_match('/8\.[1-9]/', $php),
        'noThirdParty' => $thirdParty === [],
    ];
};

/** Каталоги аналогов в vendor: по ним читаются метрики качества кода. */
$packageDirs = [
    'cloud-castle/inflector' => '../',
    'doctrine/inflector' => 'doctrine/inflector',
    'symfony/string' => 'symfony/string',
    'icanboogie/inflector' => 'icanboogie/inflector',
    'cakephp/utility' => 'cakephp/utility',
    'illuminate/support' => 'illuminate/support',
];

$qualityMatrix = [];

foreach ($packageDirs as $name => $dir) {
    $facts = $inspectQuality($dir);
    $qualityMatrix[$name] = [
        $facts['strict'],
        $facts['returnTypes'],
        $facts['modernPhp'],
        $facts['noThirdParty'],
        $leaks[$name] === 0,
    ];
}

// Наивная реализация — не библиотека: в матрице качества участия не принимает,
// но столбец сохраняется, чтобы таблицы имели одинаковый набор колонок.
$qualityMatrix['native/naive'] = [false, false, false, false, $leaks['native/naive'] === 0];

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
        'cakephp/utility' => 'cakephp',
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
            'cakephp/utility' => [true, true, false, true, false, false, false],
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
        'operation' => 'Собственный след библиотеки на ' . number_format(ITERATIONS, 0, '.', ' ') . ' операций (изолированный процесс, дельта к baseline без библиотеки)',
        'unit' => 'KB',
        'results' => $memory,
    ],
    'leaks' => [
        'operation' => 'Рост памяти на второй волне из ' . number_format(LEAK_ITERATIONS, 0, '.', ' ')
            . ' новых уникальных слов после такой же первой (0 — библиотека не течёт)',
        'unit' => 'KB',
        'results' => $leaks,
        'lowerIsBetter' => true,
    ],
    'quality' => [
        'capabilities' => [
            'Строгая типизация во всех файлах (declare(strict_types=1))',
            'Типы возвращаемых значений у всех публичных методов',
            'Требует современный PHP 8.1+',
            'Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle)',
            'Не течёт на потоке уникальных слов',
        ],
        'matrix' => $qualityMatrix,
    ],
];

@mkdir(__DIR__ . '/../var/comparison', 0o775, true);
file_put_contents(
    __DIR__ . '/../var/comparison/results.json',
    json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
);

echo "Сравнение записано в var/comparison/results.json\n";
