**🇷🇺 Русский** · [🇬🇧 English](../en/Naming.md) · [🇩🇪 Deutsch](../de/Naming.md) · [🇫🇷 Français](../fr/Naming.md) · [🇪🇸 Español](../es/Naming.md) · [🇮🇹 Italiano](../it/Naming.md)

# Преобразования имён

**Для чего.** Перевод идентификаторов между принятыми в коде форматами:
`foo_bar`, `fooBar`, `FooBar`, `foo-bar`, а также порождение имён таблиц и
классов. Основа кодогенерации, ORM-маппинга и разбора конфигураций.

## Как применять

```php
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Language;

$en = new Inflector(Language::English);

// Форматы идентификаторов.
$en->camelize('foo_bar');    // «fooBar»
$en->pascalize('foo_bar');   // «FooBar»
$en->underscore('FooBar');   // «foo_bar»
$en->dasherize('foo_bar');   // «foo-bar»

// Соглашения ORM: класс и таблица.
$en->tableize('FooBar');     // «foo_bars» — snake_case во множественном числе
$en->classify('foo_bars');   // «FooBar» — обратно, в единственном

// Человекочитаемые подписи.
$en->titleize('foo_bar');    // «Foo Bar»
$en->humanize('foo_bar_id'); // «Foo bar» — служебный суффикс отброшен
$en->capitalize('foo');      // «Foo»
```

## Как это работает

```mermaid
flowchart TD
    A["tableize(FooBar)"] --> B["underscore: вставить<br>разделитель на границе регистра"]
    B --> C["foo_bar"]
    C --> D["pluralize последнего слова"]
    D --> E["foo_bars"]

    F["classify(foo_bars)"] --> G["singularize"]
    G --> H["foo_bar"]
    H --> I["pascalize: убрать разделители,<br>поднять регистр"]
    I --> J["FooBar"]
```

Преобразования разложены на элементарные шаги и переиспользуют друг друга:
`tableize` — это `underscore` плюс `pluralize`, а `classify` — обратная пара
`singularize` и `pascalize`. Результаты кэшируются по методам, поэтому
повторный вызов на том же идентификаторе не пересчитывается.

## Сравнение с аналогами

| Возможность | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate |
|---|---|---|---|---|---|---|
| camelize / pascalize / underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| dasherize | ✅ | ❌ | ❌ | ✅ | ✅ | ✅ |
| tableize / classify | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| titleize / humanize | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ |
| Кэш горячего пути | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ |
| **Итог** | **🏆 5/5** | 2/5 | 1/5 | 4/5 | 4/5 | 3/5 |

Ближе всего набор у icanboogie и cakephp, но icanboogie заметно медленнее на
горячем пути, а кэш cakephp не ограничен сверху и растёт на потоке уникальных
слов (см. [Сравнение](Comparison.md)); symfony ограничивается числом.

## Рекомендации

- **Подходит**: кодогенерация, маппинг класса на таблицу, разбор ключей
  конфигурации и полей API, подписи в административных интерфейсах.
- **Анти-паттерн**: применять `humanize()` к пользовательскому вводу и выводить
  в HTML без экранирования — метод меняет регистр и разделители, но функцией
  безопасности не является.
- **Совет**: имена таблиц фиксируйте явно в маппинге ORM, а `tableize()`
  используйте как значение по умолчанию — тогда переименование класса не
  ломает схему базы данных.

---

**🇷🇺 Русский** · [🇬🇧 English](../en/Naming.md) · [🇩🇪 Deutsch](../de/Naming.md) · [🇫🇷 Français](../fr/Naming.md) · [🇪🇸 Español](../es/Naming.md) · [🇮🇹 Italiano](../it/Naming.md)
