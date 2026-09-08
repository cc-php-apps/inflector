**🇷🇺 Русский** · [🇬🇧 English](docs/en/README.md) · [🇩🇪 Deutsch](docs/de/README.md) · [🇫🇷 Français](docs/fr/README.md) · [🇪🇸 Español](docs/es/README.md) · [🇮🇹 Italiano](docs/it/README.md)

<p align="center">
  <img src="assets/banner.svg" alt="CloudCastle Inflector" width="100%">
</p>

# CloudCastle Inflector

[![Packagist Version](https://img.shields.io/packagist/v/cloud-castle/inflector?label=packagist&color=3b82f6)](https://packagist.org/packages/cloud-castle/inflector)
[![PHP Version](https://img.shields.io/packagist/dependency-v/cloud-castle/inflector/php?label=php&color=777bb4)](https://packagist.org/packages/cloud-castle/inflector)
[![License](https://img.shields.io/packagist/l/cloud-castle/inflector?color=22c55e)](LICENSE)
[![Downloads](https://img.shields.io/packagist/dt/cloud-castle/inflector?label=downloads&color=f97316)](https://packagist.org/packages/cloud-castle/inflector)
[![Monthly](https://img.shields.io/packagist/dm/cloud-castle/inflector?label=per%20month&color=f59e0b)](https://packagist.org/packages/cloud-castle/inflector)
[![Packagist Stars](https://img.shields.io/packagist/stars/cloud-castle/inflector?label=packagist%20stars&color=eab308)](https://packagist.org/packages/cloud-castle/inflector)
[![Advisories](https://img.shields.io/badge/security%20advisories-0-22c55e)](SECURITY.md)

[![Quality](https://img.shields.io/badge/CI-quality%20%C2%B7%20PHP%208.1--8.5-2563eb)](https://gitverse.ru/cloud-castle/inflector/actions)
[![Docs](https://img.shields.io/badge/CI-docs%20%C2%B7%20phpDocumentor-0ea5e9)](https://gitverse.ru/cloud-castle/inflector/actions)
[![Release](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fgitverse.ru%2Fapi%2Frepos%2Fcloud-castle%2Finflector&query=%24.last_release.tagName&label=release&color=6366f1)](https://gitverse.ru/cloud-castle/inflector/releases)
[![Stars](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fgitverse.ru%2Fapi%2Frepos%2Fcloud-castle%2Finflector&query=%24.stars_count&label=stars&color=eab308)](https://gitverse.ru/cloud-castle/inflector)
[![Forks](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fgitverse.ru%2Fapi%2Frepos%2Fcloud-castle%2Finflector&query=%24.forks_count&label=forks&color=64748b)](https://gitverse.ru/cloud-castle/inflector)
[![Issues](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fgitverse.ru%2Fapi%2Frepos%2Fcloud-castle%2Finflector&query=%24.open_issues_count&label=issues&color=f97316)](https://gitverse.ru/cloud-castle/inflector/issues)

[![PHPStan](https://img.shields.io/badge/PHPStan-max%20%2B%20strict-2563eb)](phpstan.neon)
[![Psalm](https://img.shields.io/badge/Psalm-errorLevel%201-6d28d9)](psalm.xml)
[![PHPMD](https://img.shields.io/badge/PHPMD-clean-16a34a)](phpmd.xml)
[![PHPCS](https://img.shields.io/badge/code%20style-PSR--12-8b5cf6)](phpcs.xml.dist)
[![Rector](https://img.shields.io/badge/Rector-clean-14b8a6)](rector.php)
[![Deptrac](https://img.shields.io/badge/Deptrac-0%20violations-0891b2)](deptrac.yaml)
[![Coverage](https://img.shields.io/badge/coverage-100%25-22c55e)](#разработка)
[![Infection MSI](https://img.shields.io/badge/Infection%20MSI-100%25-16a34a)](#разработка)
[![OpenSSF Scorecard](https://img.shields.io/badge/OpenSSF%20Scorecard-practices%20applied-3b82f6)](SECURITY.md)

> Многоязычный морфологический инфлектор для PHP 8.1+ с **единственной
> зависимостью** — словарём выверенных словоформ `cloud-castle/dictionary`.
> Работает с **восемью языками** (русский, английский, немецкий,
> французский, испанский, польский, болгарский, румынский): образование
> множественного/единственного числа, склонение по 6 падежам, спряжение глаголов,
> согласование с числительными, определение рода и языка, склонение имён и фамилий,
> **числа прописью и обратно** (целые и дроби) и обратимая транслитерация
> латиница↔кириллица.

## Установка

```bash
composer require cloud-castle/inflector
```

Требуется PHP **8.1+**.

## Быстрый старт

```php
<?php

use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;
use CloudCastle\Inflector\GrammaticalCase;

$en = new Inflector(Language::English);
echo $en->pluralize('category');            // «categories»
echo $en->singularize('mice');              // «mouse»

$ru = new Inflector(Language::Russian);
echo $ru->decline('город', GrammaticalCase::Genitive);   // «города»
echo $ru->pluralizeByCount('город', 5);                  // «городов» (согласование с числом)

// Транслитерация в обе стороны.
echo $ru->toLatin('Москва');                // «Moskva»
echo $ru->toCyrillic('Moskva');             // «Москва»

// Числа прописью и обратно (все 8 языков, целые со знаком и десятичные дроби).
echo $ru->numberToWords(125);               // «сто двадцать пять»
echo $ru->numberToWords(378.56);            // «триста семьдесят восемь целых пятьдесят шесть сотых»
echo $ru->wordsToNumber('тысяча двадцать');  // 1020
```

## Возможности

На каждую возможность есть отдельная страница с диаграммой работы, таблицей
сравнения с пятью аналогами и рекомендациями по применению:

| Страница | О чём |
|---|---|
| [Число существительных](wiki/docs/ru/Pluralization.md) | множественное и единственное число, согласование с числительным |
| [Склонение по падежам](wiki/docs/ru/Declension.md) | 6 падежей обоих чисел, беглые гласные |
| [Спряжение глаголов](wiki/docs/ru/Conjugation.md) | время, лицо, число, родовые формы прошедшего |
| [Числа прописью](wiki/docs/ru/Numerals.md) | число словами и обратный разбор, дроби |
| [Форматирование дат](wiki/docs/ru/Date-Formatting.md) | даты и календарные названия на 8 языках |
| [Транслитерация и слаги](wiki/docs/ru/Transliteration.md) | обратимая пара кириллица ↔ латиница, URL-слаги |
| [Преобразования имён](wiki/docs/ru/Naming.md) | camelize, underscore, tableize, classify |
| [Определение рода и языка](wiki/docs/ru/Detection.md) | род слова и имени, язык текста |
| [Пользовательские правила](wiki/docs/ru/Custom-Rules.md) | свои нерегулярные пары и правила-регулярки |
| [Архитектура](wiki/docs/ru/Architecture.md) | слои, порядок источников форм, кэши |
| [Сравнение с аналогами](wiki/docs/ru/Comparison.md) | автогенерируемые таблицы по шести срезам |

- **8 языков**: русский, английский, немецкий, французский, испанский, польский,
  болгарский, румынский.
- **Множественное число / единственное** (`pluralize` / `singularize`).
- **Склонение по 6 падежам** (`decline`) и **склонение имён/фамилий**.
- **Спряжение глаголов** по временам (`conjugate`).
- **Согласование с числительными** (`pluralizeByCount`): 1 город / 2 города / 5 городов.
- **Правила формы множественного числа** (`PluralRules`): по локали и количеству —
  индекс формы для строк вида `один|несколько|много` и CLDR-категория
  (`PluralCategory`: one/few/many/other). Единый источник правды для инфлексии
  и внешних потребителей (например, переводчика сообщений).
- **Числа прописью и обратно** (`numberToWords` / `wordsToNumber`): целые со знаком
  и десятичные дроби на всех 8 языках, с учётом рода и падежей (русский), немецкого
  словослияния, французской вигезимальной системы, испанских стяжений и множественных
  форм масштабов (польский/болгарский/румынский). Отдельный публичный `NumberConverter`.
- **Определение рода** слова и имени, **определение языка** текста.
- **Транслитерация** латиница↔кириллица в обе стороны (обратимо).
- **Форматирование дат** (`formatDate` / `formatDateTime`) на всех 8 языках: локальный
  порядок и падеж месяца — «5 марта 2024 года», «5. März 2024», «5 de marzo de 2024».
- **Календарные названия** (`monthName` / `weekdayName`) — месяцы и дни недели языка
  напрямую, в любом падеже; нумерация дней по ISO-8601, как формат `N` у `date()`.

## Примеры по возможностям

### Множественное и единственное число

```php
$en = new Inflector(Language::English);
$en->pluralize('analysis');     // «analyses»
$en->pluralize('child');        // «children»
$en->singularize('geese');      // «goose»

$ru = new Inflector(Language::Russian);
$ru->pluralize('стол');         // «столы»
$ru->singularize('окна');       // «окно»
```

### Склонение по падежам и согласование с числом

```php
use CloudCastle\Inflector\GrammaticalCase;

$ru = new Inflector(Language::Russian);
$ru->decline('книга', GrammaticalCase::Dative);   // «книге»
$ru->decline('Москва', GrammaticalCase::Prepositional); // «Москве»

// Беглая гласная: словарь для непредсказуемых, эвристика для продуктивного «-ец».
$ru->decline('отец', GrammaticalCase::Genitive);   // «отца» (не «отеца»)
$ru->decline('угол', GrammaticalCase::Genitive);   // «угла»
$ru->decline('любовь', GrammaticalCase::Genitive); // «любви»

// Согласование существительного с количеством.
$ru->pluralizeByCount('город', 1);   // «город»
$ru->pluralizeByCount('город', 3);   // «города»
$ru->pluralizeByCount('город', 12);  // «городов»
```

### Спряжение глаголов

```php
use CloudCastle\Inflector\Tense;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\GrammaticalNumber;

$ru = new Inflector(Language::Russian);
$ru->conjugate('идти', Tense::Past, Person::Third, GrammaticalNumber::Singular); // «шёл»
```

### Правила множественного числа (CLDR)

```php
use CloudCastle\Inflector\PluralRules;
use CloudCastle\Inflector\PluralCategory;

PluralRules::index('ru', 5);            // 2 — форма «много» (пять рублей)
PluralRules::category('ru', 2);         // PluralCategory::Few
PluralRules::category('en', 1);         // PluralCategory::One
```

Единый источник правды: тот же `PluralRules` используют и `pluralizeByCount`,
и внешние потребители — например, [cloud-castle/translator](https://packagist.org/packages/cloud-castle/translator).

### Числа прописью и обратно (8 языков)

```php
$ru = new Inflector(Language::Russian);
$ru->numberToWords(2024);         // «две тысячи двадцать четыре»
$ru->numberToWords(-5);           // «минус пять»
$ru->wordsToNumber('сто двадцать пять'); // 125

$de = new Inflector(Language::German);
$de->numberToWords(125);          // «einhundertfünfundzwanzig»

$fr = new Inflector(Language::French);
$fr->numberToWords(99);           // «quatre-vingt-dix-neuf»
```

### Форматирование дат (8 языков)

```php
use CloudCastle\Inflector\GrammaticalCase;

$ru = new Inflector(Language::Russian);
$ru->formatDate(5, 3, 2024);                          // «5 марта 2024 года»
$ru->formatDate(8, 3, null, GrammaticalCase::Dative); // «8 марту»
$ru->formatDateTime(new DateTimeImmutable('2024-12-31')); // «31 декабря 2024 года»

(new Inflector(Language::German))->formatDate(5, 3, 2024);   // «5. März 2024»
(new Inflector(Language::Spanish))->formatDate(5, 3, 2024);  // «5 de marzo de 2024»
(new Inflector(Language::Polish))->formatDate(5, 3, 2024);   // «5 marca 2024»
(new Inflector(Language::French))->formatDate(1, 1, 2024);   // «1er janvier 2024»
```

### Названия месяцев и дней недели

```php
$ru = new Inflector(Language::Russian);
$ru->monthName(3);                                  // «март»
$ru->monthName(3, GrammaticalCase::Genitive);       // «марта»
$ru->weekdayName(1);                                // «понедельник»
$ru->weekdayName(3, GrammaticalCase::Genitive);     // «среды»

(new Inflector(Language::Polish))->monthName(3);    // «marzec» (в дате — «marca»)
(new Inflector(Language::German))->weekdayName(6);  // «Samstag»
```

### Определение рода, языка и транслитерация

```php
$ru = new Inflector(Language::Russian);

// Род существительного: словарь, затем эвристика по окончанию.
$ru->gender('стол');              // Gender::Masculine
$ru->gender('книга');             // Gender::Feminine
$ru->gender('окно');              // Gender::Neuter
$ru->gender('рубль');             // Gender::Masculine (муж. на «-ь»)

// Пол по личному имени (в любой словоформе).
$ru->genderOfName('Мария');       // Gender::Feminine
$ru->genderOfName('Алексей');     // Gender::Masculine

// Определение языка текста (в авто-режиме, без фиксации языка).
(new Inflector())->detectLanguage('Привет'); // Language::Russian

$ru->toLatin('Щёлково');          // «Shchyolkovo»
$ru->toCyrillic('Shchyolkovo');   // «Щёлково»
```

## Справочник API

Все публичные методы фасада `Inflector`. Подробности и примеры — на страницах
возможностей выше.

| Метод | Что делает |
|---|---|
| `pluralize(string): string` | множественное число |
| `singularize(string): string` | единственное число |
| `pluralizeByCount(string, int): string` | форма, согласованная с числом (1 товар / 2 товара / 5 товаров) |
| `decline(string, GrammaticalCase, GrammaticalNumber): string` | падежная форма слова |
| `declineName(string, GrammaticalCase): string` | падежная форма личного имени |
| `conjugate(string, Tense, Person, GrammaticalNumber, ?Gender): string` | форма глагола |
| `gender(string): ?Gender` | грамматический род слова |
| `genderOfName(string): ?Gender` | грамматический род имени |
| `detectLanguage(string): Language` | язык произвольного текста |
| `formatDate(int, int, ?int, GrammaticalCase): string` | дата по нормам языка |
| `formatDateTime(DateTimeInterface, GrammaticalCase): string` | то же из объекта даты |
| `monthName(int, GrammaticalCase): string` | название месяца |
| `weekdayName(int, GrammaticalCase): string` | название дня недели (ISO-8601) |
| `numberToWords(string\|int\|float): string` | число прописью |
| `wordsToNumber(string): int\|float` | обратный разбор в число |
| `ordinalize(int): string` | порядковое числительное целиком (`3rd`) |
| `ordinal(int): string` | только суффикс порядкового (`rd`) |
| `transliterate(string): string` | транслитерация с автовыбором направления |
| `toLatin(string): string` | кириллица в латиницу |
| `toCyrillic(string): string` | латиница в кириллицу |
| `slugify(string, string): string` | URL-слаг с транслитерацией |
| `camelize(string): string` | `foo_bar` в `fooBar` |
| `pascalize(string): string` | `foo_bar` в `FooBar` |
| `underscore(string): string` | `FooBar` в `foo_bar` |
| `dasherize(string): string` | `foo_bar` в `foo-bar` |
| `tableize(string): string` | класс в имя таблицы (`FooBar` в `foo_bars`) |
| `classify(string): string` | имя таблицы в класс (`foo_bars` в `FooBar`) |
| `titleize(string): string` | `foo_bar` в `Foo Bar` |
| `humanize(string): string` | `foo_bar_id` в `Foo bar` |
| `capitalize(string): string` | первая буква заглавной |
| `addIrregular(string, string): self` | своя нерегулярная пара |
| `addUncountable(string): self` | своё неисчисляемое слово |
| `addPluralRule(string, string): self` | своё правило множественного числа |
| `addSingularRule(string, string): self` | своё правило единственного числа |

Методы `add*` возвращают сам инфлектор — вызовы связываются в цепочку — и
сбрасывают кэши, чтобы форма не пережила замену правил.

## Сравнение с аналогами

<!-- COMPARISON:START -->

Все таблицы ниже **сгенерированы автоматически** из честных сравнительных
тестов (`benchmarks/compare.php`) на ОДИНАКОВОЙ операции для всех аналогов,
PHP 8.1.34, без Xdebug.

### 1. Функциональность

| Возможность | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Всего** | **🏆 7** | 2 | 3 | 3 | 3 | 4 | 0 |

### 2. Безопасность и корректность

| Свойство | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Всего** | **🏆 5** | 4 | 3 | 2 | 3 | 4 | 0 |

### 3. Производительность

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Решение | Время (мс) | Итог |
|---|:---:|---|
| 🏆 **CloudCastle** | **49,8** | быстрейшее среди библиотек |
| doctrine | 69,8 | аналог |
| наивно¹ | 106,2 | базовый уровень (не библиотека) |
| cakephp | 145,5 | аналог |
| illuminate | 1 070,4 | аналог |
| symfony | 2 228,7 | аналог |
| icanboogie | 3 693,4 | аналог |

### 4. Потребление памяти

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Решение | Пиковая память (KB) | Итог |
|---|:---:|---|
| наивно¹ | 0 | базовый уровень (не библиотека) |
| 🏆 **cakephp** | **6** | легчайшее среди библиотек |
| symfony | 86 | аналог |
| icanboogie | 103 | аналог |
| doctrine | 360 | аналог |
| CloudCastle | 392 | аналог |
| illuminate | 731 | аналог |

### 5. Утечки памяти

_Рост памяти на второй волне из 20 000 новых уникальных слов после такой же первой (0 — библиотека не течёт)._

| Решение | Рост памяти (KB) | Итог |
|---|:---:|---|
| 🏆 **CloudCastle** | **0** | не течёт (рост 0) |
| symfony | 0 | аналог |
| icanboogie | 0 | аналог |
| наивно¹ | 0 | базовый уровень (не библиотека) |
| doctrine | 2 843 | аналог |
| cakephp | 2 843 | аналог |
| illuminate | 2 843 | аналог |

### 6. Качество кода

| Критерий | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Строгая типизация во всех файлах (declare(strict_types=1)) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Типы возвращаемых значений у всех публичных методов | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Требует современный PHP 8.1+ | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle) | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Не течёт на потоке уникальных слов | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ✅ |
| **Всего** | **🏆 5** | 3 | 2 | 2 | 1 | 1 | 1 |

¹ Базовый уровень (нативные вызовы/примитивы без полноты решения) показан
для контекста и не претендует на победу среди библиотек-аналогов.

<!-- COMPARISON:END -->

<sub>Таблица «Корректность форм» построена на реальных вызовах: на трудных словах
(`phenomenon`, `index`, `matrix`, `cactus`, `criterion`) алгоритмические инфлекторы
расходятся, а cloud-castle/inflector точен благодаря правилам с лексиконом
исключений. Память измеряется как **собственный след библиотеки**: в изолированном
процессе (только целевая библиотека) из результата вычитается baseline — тот же
процесс с автозагрузчиком, данными и прогретым циклом, но без единого класса
библиотеки. Поэтому в таблице стоит потребление самой библиотеки, а не
интерпретатора PHP и харнесса замера. Утечки проверяются двумя волнами по
20 000 **новых** уникальных слов: библиотека с ограниченным кэшем держит память
на месте, с неограниченным — растёт линейно. Признаки качества кода читаются
из исходников установленных пакетов, а не из заявлений авторов.</sub>

**Вывод:** CloudCastle Inflector — **самый быстрый** среди аналогов и функционально
богатейший: помимо множественного числа он склоняет по падежам, спрягает глаголы,
образует порядковые, делает slugify с транслитерацией и работает с восемью языками —
при единственной зависимости (словарь `cloud-castle/dictionary`).

Плата за это — **собственный след памяти (≈390 KB) выше, чем у англо-центричных
минималистов**: cakephp (6 KB), symfony (86 KB) и icanboogie (103 KB) решают только
английское число, тогда как пакет держит в памяти правила и словари восьми языков.
Против сопоставимого по охвату `illuminate/support` (731 KB) он почти вдвое легче.
Это осознанный компромисс: функциональностью, скоростью, отсутствием утечек и
корректностью мы не жертвуем ради килобайтов.

## Плюсы, минусы и когда применять

**Сильные стороны:**

- Восемь языков в одном пакете с грамматическими падежами, спряжением и числами
  прописью — то, чего нет у англо-центричных аналогов.
- Единственная зависимость (`cloud-castle/dictionary` — словарь выверенных
  словоформ той же экосистемы), PHP 8.1+, строгая типизация, 100 % покрытие и MSI.
- Быстрейший среди аналогов на общей операции — заметно быстрее doctrine,
  cakephp, illuminate, symfony и icanboogie (см. таблицы выше).
- Не течёт: кэши ограничены, поэтому на потоке уникальных слов память стоит
  на месте, тогда как doctrine, cakephp и illuminate растут неограниченно.
- Корректные формы трудных английских слов за счёт лексикона исключений.

**Ограничения (честно):**

- Определение рода (`gender()`) для русского использует словарь + эвристику по
  окончанию и покрывает подавляющее большинство слов; редкие исключения на «-ь»
  (мужской/женский род) разрешаются по встроенному списку, но он не исчерпывающий.
  Для других языков родовой эвристики нет (возвращается `null`).
- Морфология польского/болгарского/румынского покрывает частотные правила, но не
  все нерегулярные случаи (приближения помечены в PHPDoc правил).
- Собственный след памяти (≈390 KB) выше, чем у англо-центричных минималистов —
  cakephp (6 KB), symfony (86 KB), icanboogie (103 KB): пакет держит правила и
  словари восьми языков. Против сопоставимого по охвату `illuminate/support`
  (731 KB) — почти вдвое легче. Компромисс осознанный: функциональностью,
  скоростью, отсутствием утечек и корректностью ради килобайтов не жертвуем.
- Склонение существительных с **беглой гласной** (отец → отца, угол → угла, любовь →
  любви) опирается на словарь `cloud-castle/dictionary`: частотная лексика склоняется
  точно, но словарь не исчерпывающий — редкое слово с беглой гласной вне словаря
  просклоняется по регулярной парадигме, без выпадения гласной. Продуктивный тип
  на «-ец» (юнец → юнца) выводится правилом и работает без словаря.
- Транслитерация рассчитана на пару латиница↔кириллица, а не на любые письменности.

**Когда применять:** генерация человекочитаемых подписей и сообщений (счётчики
«5 товаров»), склонение имён в письмах/документах, число прописью в платёжных
документах, slug-и для URL, мультиязычные интерфейсы. **Когда не стоит:** если нужна
полноценная лемматизация/морфоанализатор научного уровня — возьмите специализированный
NLP-инструмент.

## Разработка

```bash
composer install
composer check    # линтеры + статический анализ + тесты
composer fix      # автоисправления (Rector, PHP CS Fixer, PHPCBF)
composer ci       # полный CI-пайплайн локально
```

Полный список команд с описаниями: `composer run-script --list`.

## Документация

- Репозиторий: <https://gitverse.ru/cloud-castle/inflector>
- История изменений: [CHANGELOG.md](CHANGELOG.md)
- Как внести вклад: [CONTRIBUTING.md](CONTRIBUTING.md)
- Кодекс поведения: [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md)
- Политика безопасности: [SECURITY.md](SECURITY.md)

## Лицензия

[MIT](LICENSE) © CloudCastle (<alex-4-17@yandex.ru>)

---

**🇷🇺 Русский** · [🇬🇧 English](docs/en/README.md) · [🇩🇪 Deutsch](docs/de/README.md) · [🇫🇷 Français](docs/fr/README.md) · [🇪🇸 Español](docs/es/README.md) · [🇮🇹 Italiano](docs/it/README.md)
