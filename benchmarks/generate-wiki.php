<?php

declare(strict_types=1);

/**
 * Генератор структуры мультиязычной wiki.
 *
 * Приводит wiki к обязательной структуре пакета:
 *   - корневые `Home.md` (хаб выбора языка), `_Sidebar.md`, `_Footer.md`;
 *   - переключатель языка на все шесть версий — первой и последней строкой
 *     КАЖДОЙ страницы `wiki/docs/<код>/*.md`;
 *   - для языков без рукописного перевода (de/fr/es/it) — заготовки страниц
 *     с локализованной плашкой и ссылкой на русский оригинал.
 *
 * Русский — авторитетный контент; страницы других языков создаются только
 * там, где их ещё нет (готовый перевод никогда не затирается).
 *
 * @internal инструмент разработки
 */

$root = dirname(__DIR__);
$wiki = $root . '/wiki';
$docs = $wiki . '/docs';

/** Языки в порядке отображения: код → подпись в переключателе. */
const LANGUAGES = [
    'ru' => '🇷🇺 Русский',
    'en' => '🇬🇧 English',
    'de' => '🇩🇪 Deutsch',
    'fr' => '🇫🇷 Français',
    'es' => '🇪🇸 Español',
    'it' => '🇮🇹 Italiano',
];

/**
 * Страницы wiki: файл → заголовок на каждом языке.
 *
 * Порядок задаёт и навигацию в `_Sidebar.md`.
 */
const PAGES = [
    'Home' => [
        'ru' => 'Обзор', 'en' => 'Overview', 'de' => 'Überblick',
        'fr' => 'Aperçu', 'es' => 'Resumen', 'it' => 'Panoramica',
    ],
    'Pluralization' => [
        'ru' => 'Число существительных', 'en' => 'Pluralization', 'de' => 'Pluralbildung',
        'fr' => 'Pluralisation', 'es' => 'Pluralización', 'it' => 'Pluralizzazione',
    ],
    'Declension' => [
        'ru' => 'Склонение по падежам', 'en' => 'Declension', 'de' => 'Deklination',
        'fr' => 'Déclinaison', 'es' => 'Declinación', 'it' => 'Declinazione',
    ],
    'Conjugation' => [
        'ru' => 'Спряжение глаголов', 'en' => 'Conjugation', 'de' => 'Konjugation',
        'fr' => 'Conjugaison', 'es' => 'Conjugación', 'it' => 'Coniugazione',
    ],
    'Numerals' => [
        'ru' => 'Числа прописью', 'en' => 'Numerals', 'de' => 'Zahlwörter',
        'fr' => 'Nombres en lettres', 'es' => 'Números en palabras', 'it' => 'Numeri in lettere',
    ],
    'Date-Formatting' => [
        'ru' => 'Форматирование дат', 'en' => 'Date formatting', 'de' => 'Datumsformatierung',
        'fr' => 'Formatage des dates', 'es' => 'Formato de fechas', 'it' => 'Formattazione date',
    ],
    'Transliteration' => [
        'ru' => 'Транслитерация и слаги', 'en' => 'Transliteration and slugs',
        'de' => 'Transliteration und Slugs', 'fr' => 'Translittération et slugs',
        'es' => 'Transliteración y slugs', 'it' => 'Traslitterazione e slug',
    ],
    'Naming' => [
        'ru' => 'Преобразования имён', 'en' => 'Name conversions', 'de' => 'Namenskonvertierung',
        'fr' => 'Conversions de noms', 'es' => 'Conversiones de nombres', 'it' => 'Conversioni di nomi',
    ],
    'Detection' => [
        'ru' => 'Определение рода и языка', 'en' => 'Gender and language detection',
        'de' => 'Genus- und Spracherkennung', 'fr' => 'Détection du genre et de la langue',
        'es' => 'Detección de género e idioma', 'it' => 'Rilevamento di genere e lingua',
    ],
    'Custom-Rules' => [
        'ru' => 'Пользовательские правила', 'en' => 'Custom rules', 'de' => 'Eigene Regeln',
        'fr' => 'Règles personnalisées', 'es' => 'Reglas personalizadas', 'it' => 'Regole personalizzate',
    ],
    'Architecture' => [
        'ru' => 'Архитектура и жизненный цикл', 'en' => 'Architecture and lifecycle',
        'de' => 'Architektur und Lebenszyklus', 'fr' => 'Architecture et cycle de vie',
        'es' => 'Arquitectura y ciclo de vida', 'it' => 'Architettura e ciclo di vita',
    ],
    'Comparison' => [
        'ru' => 'Сравнение с аналогами', 'en' => 'Comparison', 'de' => 'Vergleich',
        'fr' => 'Comparaison', 'es' => 'Comparación', 'it' => 'Confronto',
    ],
];

/** Плашка «перевод в работе» для языков без рукописного контента. */
const NOTICE = [
    'en' => 'This page is not translated yet. The authoritative content is the [Russian version](../ru/%s.md).',
    'de' => 'Diese Seite ist noch nicht übersetzt. Maßgeblich ist die [russische Fassung](../ru/%s.md).',
    'fr' => "Cette page n'est pas encore traduite. La version faisant foi est la [version russe](../ru/%s.md).",
    'es' => 'Esta página aún no está traducida. El contenido autorizado es la [versión rusa](../ru/%s.md).',
    'it' => 'Questa pagina non è ancora tradotta. Il contenuto autorevole è la [versione russa](../ru/%s.md).',
];

/**
 * Переключатель языка для страницы: текущий язык жирным, остальные — ссылками.
 *
 * @param string $current код текущего языка
 * @param string $page имя страницы без расширения
 *
 * @return string строка переключателя
 */
function switcher(string $current, string $page): string
{
    $parts = [];

    foreach (LANGUAGES as $code => $name) {
        $parts[] = $code === $current
            ? '**' . $name . '**'
            : '[' . $name . '](../' . $code . '/' . $page . '.md)';
    }

    return implode(' · ', $parts);
}

/**
 * Переписать переключатели языка в готовой странице.
 *
 * Первая строка и последняя строка приводятся к полному списку из шести
 * языков; содержимое между ними не трогается.
 *
 * @param string $body текст страницы
 * @param string $code код языка страницы
 * @param string $page имя страницы без расширения
 *
 * @return string страница с корректными переключателями
 */
function refreshSwitchers(string $body, string $code, string $page): string
{
    $bar = switcher($code, $page);
    // Строго по «\n»: PCRE-класс \R в байтовом режиме совпадает и с 0x85,
    // который в UTF-8 является вторым байтом кириллических букв («х» = D1 85),
    // и разрезал бы символ пополам, разрушая файл.
    $lines = explode("\n", str_replace("\r\n", "\n", rtrim($body)));

    // Первая строка — переключатель (заменяем либо вставляем).
    if (isset($lines[0]) && str_contains($lines[0], '🇷🇺')) {
        $lines[0] = $bar;
    } else {
        array_unshift($lines, $bar, '');
    }

    // Последняя строка — переключатель под горизонтальной чертой.
    $last = count($lines) - 1;

    if ($last > 0 && str_contains($lines[$last], '🇷🇺')) {
        $lines[$last] = $bar;
    } else {
        $lines[] = '';
        $lines[] = '---';
        $lines[] = '';
        $lines[] = $bar;
    }

    return implode("\n", $lines) . "\n";
}

/**
 * Заготовка непереведённой страницы с плашкой и ссылкой на оригинал.
 *
 * @param string $code код языка
 * @param string $page имя страницы без расширения
 * @param string $title заголовок страницы на этом языке
 *
 * @return string содержимое заготовки
 */
function stub(string $code, string $page, string $title): string
{
    $bar = switcher($code, $page);
    $notice = sprintf(NOTICE[$code], $page);

    return $bar . "\n\n"
        . '# ' . $title . "\n\n"
        . '> ' . $notice . "\n\n"
        . "```bash\ncomposer require cloud-castle/inflector\n```\n\n"
        . "---\n\n" . $bar . "\n";
}

$created = 0;
$updated = 0;

foreach (PAGES as $page => $titles) {
    foreach (LANGUAGES as $code => $name) {
        $dir = $docs . '/' . $code;

        if (!is_dir($dir)) {
            mkdir($dir, 0o775, true);
        }

        $path = $dir . '/' . $page . '.md';

        if (is_file($path)) {
            $body = (string) file_get_contents($path);
            $fixed = refreshSwitchers($body, $code, $page);

            if ($fixed !== $body) {
                file_put_contents($path, $fixed);
                $updated++;
            }

            continue;
        }

        // Русской страницы нет — её пишет человек, заглушку не создаём.
        if ($code === 'ru') {
            fwrite(STDERR, "Нет русской страницы wiki/docs/ru/{$page}.md — напишите её.\n");

            continue;
        }

        file_put_contents($path, stub($code, $page, $titles[$code]));
        $created++;
    }
}

/**
 * Корневые документы: файл → заголовок перевода по языкам.
 *
 * Русский оригинал лежит в корне репозитория, переводы — в `docs/<код>/`.
 */
const ROOT_DOCS = [
    'SUPPORT' => [
        'en' => 'Support', 'de' => 'Unterstützung', 'fr' => 'Assistance',
        'es' => 'Soporte', 'it' => 'Supporto',
    ],
    'GOVERNANCE' => [
        'en' => 'Governance', 'de' => 'Projektsteuerung', 'fr' => 'Gouvernance',
        'es' => 'Gobernanza', 'it' => 'Governance',
    ],
    'UPGRADING' => [
        'en' => 'Upgrade guide', 'de' => 'Upgrade-Leitfaden', 'fr' => 'Guide de mise à niveau',
        'es' => 'Guía de actualización', 'it' => 'Guida agli aggiornamenti',
    ],
];

/** Плашка «перевод в работе» для корневых документов: оригинал лежит в корне. */
const ROOT_NOTICE = [
    'en' => 'This page is not translated yet. The authoritative content is the [Russian version](../../%s.md).',
    'de' => 'Diese Seite ist noch nicht übersetzt. Maßgeblich ist die [russische Fassung](../../%s.md).',
    'fr' => "Cette page n'est pas encore traduite. La version faisant foi est la [version russe](../../%s.md).",
    'es' => 'Esta página aún no está traducida. El contenido autorizado es la [versión rusa](../../%s.md).',
    'it' => 'Questa pagina non è ancora tradotta. Il contenuto autorevole è la [versione russa](../../%s.md).',
];

/**
 * Переключатель языка для корневого документа.
 *
 * Пути отличаются от wiki: русский оригинал лежит в корне, переводы — на
 * уровень ниже в `docs/<код>/`, поэтому ссылки строятся от места файла.
 *
 * @param string $current код языка текущего файла
 * @param string $doc имя документа без расширения
 *
 * @return string строка переключателя
 */
function rootSwitcher(string $current, string $doc): string
{
    $parts = [];

    foreach (LANGUAGES as $code => $name) {
        if ($code === $current) {
            $parts[] = '**' . $name . '**';

            continue;
        }

        // Из корня в перевод: docs/<код>/; из перевода в корень: ../../.
        $href = $code === 'ru'
            ? ($current === 'ru' ? $doc . '.md' : '../../' . $doc . '.md')
            : ($current === 'ru' ? 'docs/' . $code . '/' . $doc . '.md' : '../' . $code . '/' . $doc . '.md');

        $parts[] = '[' . $name . '](' . $href . ')';
    }

    return implode(' · ', $parts);
}

foreach (ROOT_DOCS as $doc => $titles) {
    // Русский оригинал: дописываем переключатель сверху и снизу.
    $originPath = $root . '/' . $doc . '.md';

    if (is_file($originPath)) {
        $body = (string) file_get_contents($originPath);
        $bar = rootSwitcher('ru', $doc);
        $lines = explode("\n", str_replace("\r\n", "\n", rtrim($body)));

        if (str_contains($lines[0], '🇷🇺')) {
            $lines[0] = $bar;
        } else {
            array_unshift($lines, $bar, '');
        }

        $last = count($lines) - 1;

        if (str_contains($lines[$last], '🇷🇺')) {
            $lines[$last] = $bar;
        } else {
            $lines[] = '';
            $lines[] = '---';
            $lines[] = '';
            $lines[] = $bar;
        }

        $fixed = implode("\n", $lines) . "\n";

        if ($fixed !== $body) {
            file_put_contents($originPath, $fixed);
            $updated++;
        }
    }

    // Переводы-заготовки со ссылкой на русский оригинал.
    foreach ($titles as $code => $title) {
        $path = $root . '/docs/' . $code . '/' . $doc . '.md';

        if (is_file($path)) {
            continue;
        }

        $bar = rootSwitcher($code, $doc);
        file_put_contents(
            $path,
            $bar . "\n\n# " . $title . "\n\n"
            . '> ' . sprintf(ROOT_NOTICE[$code], $doc) . "\n\n"
            . "---\n\n" . $bar . "\n",
        );
        $created++;
    }
}

// Корневой хаб выбора языка.
$hub = "# CloudCastle Inflector — Wiki\n\n"
    . "Многоязычный морфологический инфлектор для PHP 8.1+.\nВыберите язык документации:\n\n";

foreach (LANGUAGES as $code => $name) {
    $hub .= '- [' . $name . '](docs/' . $code . "/Home.md)\n";
}

file_put_contents($wiki . '/Home.md', $hub);

// Боковая навигация: страницы русской версии в порядке PAGES.
$sidebar = "### CloudCastle Inflector\n\n";

foreach (PAGES as $page => $titles) {
    $sidebar .= '- [' . $titles['ru'] . '](docs/ru/' . $page . ".md)\n";
}

$sidebar .= "\n### Языки\n\n";

foreach (LANGUAGES as $code => $name) {
    $sidebar .= '- [' . $name . '](docs/' . $code . "/Home.md)\n";
}

file_put_contents($wiki . '/_Sidebar.md', $sidebar);

file_put_contents(
    $wiki . '/_Footer.md',
    "[Репозиторий](https://gitverse.ru/cloud-castle/inflector) · "
    . "[Packagist](https://packagist.org/packages/cloud-castle/inflector) · "
    . "[Лицензия MIT](https://gitverse.ru/cloud-castle/inflector/content/main/LICENSE)\n",
);

echo "Wiki: создано заготовок {$created}, обновлено переключателей {$updated}.\n";
echo "Корневые Home.md, _Sidebar.md, _Footer.md обновлены.\n";
