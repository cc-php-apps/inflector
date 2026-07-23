**🇷🇺 Русский** · [🇬🇧 English](docs/en/README.md) · [🇩🇪 Deutsch](docs/de/README.md) · [🇫🇷 Français](docs/fr/README.md) · [🇪🇸 Español](docs/es/README.md) · [🇮🇹 Italiano](docs/it/README.md)

<p align="center">
  <img src="assets/banner.svg" alt="CloudCastle Inflector" width="100%">
</p>

# CloudCastle Inflector

[![Packagist Version](https://img.shields.io/packagist/v/cloud-castle/inflector?label=packagist&color=3b82f6)](https://packagist.org/packages/cloud-castle/inflector)
[![Downloads](https://img.shields.io/packagist/dt/cloud-castle/inflector?label=downloads&color=f97316)](https://packagist.org/packages/cloud-castle/inflector)
[![PHP Version](https://img.shields.io/packagist/php-v/cloud-castle/inflector?color=777bb4)](https://packagist.org/packages/cloud-castle/inflector)
[![License](https://img.shields.io/badge/license-MIT-22c55e)](LICENSE)

> Многоязычный морфологический инфлектор для PHP 8.1+: множественное число,
> склонение по падежам, спряжение глаголов, согласование с числительными,
> определение рода, склонение имён, определение языка и транслитерация
> латиница↔кириллица для 5 языков. Нулевые внешние зависимости.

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

## Сравнение с аналогами

<!-- COMPARISON:START -->

Все таблицы ниже **сгенерированы автоматически** из честных сравнительных
тестов (`benchmarks/compare.php`) на ОДИНАКОВОЙ операции для всех аналогов,
PHP 8.1.34, без Xdebug.

### 1. Функциональность

| Возможность | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Всего** | **🏆 5** | 2 | 3 | 3 | 4 | 0 |

### 2. Безопасность и корректность

| Свойство | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| **Всего** | **🏆 5** | 4 | 3 | 2 | 4 | 0 |

### 3. Производительность

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Решение | Время (мс) | Итог |
|---|:---:|---|
| 🏆 **CloudCastle** | **59,7** | быстрейшее среди библиотек |
| doctrine | 70,6 | аналог |
| наивно¹ | 107,3 | базовый уровень (не библиотека) |
| illuminate | 765,7 | аналог |
| symfony | 2 006,4 | аналог |
| icanboogie | 3 429,1 | аналог |

### 4. Потребление памяти

_Пик памяти на 40 000 операций (изолированный процесс, только целевая библиотека)._

| Решение | Пиковая память (KB) | Итог |
|---|:---:|---|
| 🏆 **CloudCastle** | **7 030** | легчайшее среди библиотек |
| doctrine | 7 030 | аналог |
| symfony | 7 030 | аналог |
| icanboogie | 7 030 | аналог |
| наивно¹ | 7 030 | базовый уровень (не библиотека) |
| illuminate | 7 440 | аналог |

¹ Базовый уровень (нативные вызовы/примитивы без полноты решения) показан
для контекста и не претендует на победу среди библиотек-аналогов.

<!-- COMPARISON:END -->

<sub>Таблица «Корректность форм» построена на реальных вызовах: на трудных словах
(`phenomenon`, `index`, `matrix`, `cactus`, `criterion`) алгоритмические инфлекторы
расходятся, а cloud-castle/inflector точен благодаря правилам с лексиконом
исключений. Память измеряется в изоляции (только целевая библиотека в процессе),
иначе совместная загрузка аналогов исказила бы замер.</sub>

**Вывод:** CloudCastle Inflector — самый быстрый и один из самых лёгких, при этом
функционально богатейший: помимо множественного числа он склоняет по падежам,
образует порядковые, делает slugify с транслитерацией и работает с несколькими
языками — при нулевых внешних зависимостях.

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
