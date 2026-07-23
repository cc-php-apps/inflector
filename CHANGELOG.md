**🇷🇺 Русский** · [🇬🇧 English](docs/en/CHANGELOG.md) · [🇩🇪 Deutsch](docs/de/CHANGELOG.md) · [🇫🇷 Français](docs/fr/CHANGELOG.md) · [🇪🇸 Español](docs/es/CHANGELOG.md) · [🇮🇹 Italiano](docs/it/CHANGELOG.md)

<p align="center">
  <img src="assets/banner.svg" alt="CloudCastle Inflector" width="100%">
</p>

# История изменений

Формат — [Keep a Changelog](https://keepachangelog.com/ru/1.1.0/),
версионирование — [SemVer](https://semver.org/lang/ru/).

## [Unreleased]

## [1.2.0] - 2026-07-23

### Добавлено

- **Три языка**: польский (`Language::Polish`), болгарский (`Language::Bulgarian`),
  румынский (`Language::Romanian`) — образование числа, счётная форма, спряжение
  I группы, порядковые числительные (полные `Rules\Polish/Bulgarian/Romanian`).
- **`PluralRules`** — публичные правила выбора формы множественного числа по
  локали и количеству: `index()` (0-based индекс формы для строк `один|мало|много`)
  и `category()` (категория CLDR). Единый источник правды: русская счётная форма
  инфлектора переведена на него.
- **`PluralCategory`** — enum категорий CLDR (`zero`/`one`/`two`/`few`/`many`/`other`).

### Изменено

- `Lexicon::verbForm()` устойчив к отсутствию словаря глаголов: для языков без
  словаря возвращает `null` (спряжение выполняют правила), а не бросает исключение.

## [1.1.0] - 2026-07-19

### Добавлено

- Система честных сравнительных тестов (`benchmarks/compare.php`): образование мн.
  числа шестью решениями (doctrine, symfony/string, icanboogie, illuminate +
  наивное правило) на одной операции, отдельная проверка корректности на трудных
  словах реальными вызовами, замер производительности и памяти в ИЗОЛЯЦИИ (в
  процесс попадает только целевая библиотека).
- Автогенерация четырёх сравнительных таблиц (возможности, корректность форм,
  производительность, память) в README, wiki и `doc/guide` (`composer docs:build`);
  воркфлоу `Comparison` перегенерирует их после успешного прохождения Quality.
- Корневые файлы `CITATION.cff`, `GOVERNANCE.md`, `SUPPORT.md`, `UPGRADING.md`, `CNAME`.

### Изменено

- Осмысленное `description` в `composer.json` вместо шаблонной заглушки.

## [1.0.5] - 2026-07-18

### Добавлено

- Честные сравнительные таблицы против пяти популярных аналогов по четырём осям
  (функциональность, производительность, безопасность, потребление памяти).
- Интеграционные интероп-тесты совместимости с конкурентами.

### Изменено

- Переработанный README с примерами использования и выводами сравнения.

## [0.1.0] - 2026-07-17

### Добавлено

- Первоначальный скелет пакета: структура каталогов, стек качества, CI/CD GitVerse.

---

**🇷🇺 Русский** · [🇬🇧 English](docs/en/CHANGELOG.md) · [🇩🇪 Deutsch](docs/de/CHANGELOG.md) · [🇫🇷 Français](docs/fr/CHANGELOG.md) · [🇪🇸 Español](docs/es/CHANGELOG.md) · [🇮🇹 Italiano](docs/it/CHANGELOG.md)
