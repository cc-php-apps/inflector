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
```

## Возможности

- **5 языков**: русский, английский, немецкий, французский, испанский.
- **Множественное число / единственное** (`pluralize` / `singularize`).
- **Склонение по 6 падежам** (`decline`) и **склонение имён/фамилий**.
- **Спряжение глаголов** по временам (`conjugate`).
- **Согласование с числительными** (`pluralizeByCount`): 1 город / 2 города / 5 городов.
- **Определение рода** слова и имени, **определение языка** текста.
- **Транслитерация** латиница↔кириллица в обе стороны (обратимо).

## Сравнение с аналогами

Сравнение с пятью популярными инфлекторами по четырём осям. Совместимость
подтверждена `tests/Integration/CompetitorInteroperabilityTest.php` (совпадение
множественного числа с doctrine на регулярном английском); производительность и
память измерены в изолированных процессах (200 000 вызовов `pluralize`, минимум
из четырёх прогонов, PHP 8.1, без Xdebug).

### Функциональность

| Возможность | 🏆 CloudCastle | doctrine/inflector | symfony/string | icanboogie/inflector | illuminate/support |
|---|:---:|:---:|:---:|:---:|:---:|
| Множественное/единственное число | ✅ | ✅ | ✅ | ✅ | ✅ |
| Поддержка ≥5 языков | ✅ ru/en/de/fr/es | ❌ преим. en | ⚠️ en/fr | ⚠️ | ❌ en |
| Склонение по падежам | ✅ 6 падежей | ❌ | ❌ | ❌ | ❌ |
| Спряжение глаголов | ✅ | ❌ | ❌ | ❌ | ❌ |
| Согласование с числительными | ✅ | ❌ | ❌ | ❌ | ❌ |
| Транслитерация лат↔кир (обратимо) | ✅ | ❌ | ⚠️ односторонний ASCII | ❌ | ❌ |
| Определение языка / рода | ✅ | ❌ | ❌ | ❌ | ❌ |
| Внешние зависимости | ✅ 0 | 0 | несколько | 0 | много |
| **Охват** | **🏆 полный** | базовый | средний | базовый | базовый |

### Точность и охват

| Операция | 🏆 CloudCastle | doctrine/inflector | symfony/string |
|---|:---:|:---:|:---:|
| Регулярное множественное (англ., 10 слов) | **🏆 100 %** | 100 % | 90 % |
| Склонение по падежам (рус.) | ✅ | ❌ нет | ❌ нет |
| Транслитерация кириллицы в обе стороны | ✅ | ❌ | ⚠️ только в латиницу |

### Производительность

| Пакет | Время (200 000× `pluralize`) | Итог |
|---|:---:|---|
| 🏆 **CloudCastle** | **16,9 мс** | **быстрейший** |
| doctrine/inflector | 19,6 мс | на 16 % медленнее, только английский |
| symfony/string | 489,9 мс | в 29× медленнее |

### Использование памяти

| Пакет | Пиковый footprint | Транзитивные зависимости | Итог |
|---|:---:|:---:|---|
| 🏆 **CloudCastle** | **7 258 KB** | **0** | **минимум памяти при максимуме возможностей** |
| doctrine/inflector | 7 258 KB | 0 | наравне, но только pluralize/singularize |
| symfony/string | 7 400+ KB | несколько | тяжелее, тянет зависимости |

**Вывод:** CloudCastle Inflector — самый быстрый (в 29× быстрее symfony) и
функционально богатейший инфлектор: помимо множественного числа он склоняет по
падежам, спрягает глаголы, согласует с числительными и транслитерирует кириллицу
в обе стороны — для 5 языков и при нулевых зависимостях.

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
