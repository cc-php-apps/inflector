[🇷🇺 Русский](../ru/Date-Formatting.md) · **🇬🇧 English** · [🇩🇪 Deutsch](../de/Date-Formatting.md) · [🇫🇷 Français](../fr/Date-Formatting.md) · [🇪🇸 Español](../es/Date-Formatting.md) · [🇮🇹 Italiano](../it/Date-Formatting.md)

# Date formatting

> **Note:** documentation is maintained in Russian and updated during
> development. For the current, authoritative version of this page see the
> [Russian original](../ru/Date-Formatting.md).

`formatDate(day, month, year?, case)` and `formatDateTime(DateTimeInterface, case)`
render dates in eight languages: «5 марта 2024 года» (ru, month and «год»
declined by case), «5. März 2024» (de), «5 de marzo de 2024» (es), «5 marca 2024»
(pl), «1er janvier 2024» (fr). Default case is genitive; a month number outside
1–12 throws `InvalidArgumentException`.

See the [Russian original](../ru/Date-Formatting.md) for full examples, the
mermaid diagram and the comparison table.

---

[🇷🇺 Русский](../ru/Date-Formatting.md) · **🇬🇧 English**

## Month and weekday names

Sometimes only the month or weekday name is needed — for a chart label, a report
filter or a dropdown. `monthName()` and `weekdayName()` return them directly.

```php
$ru = new Inflector(Language::Russian);
$ru->monthName(3);                              // «март»
$ru->monthName(3, GrammaticalCase::Genitive);   // «марта»
$ru->weekdayName(1);                            // «понедельник»
```

Weekdays follow **ISO-8601** numbering (1 — Monday, 7 — Sunday), matching the `N`
format of `date()`. The default case is **nominative** (the dictionary form),
unlike `formatDate()`, which uses the form required inside a date: in Polish
`monthName(3)` yields «marzec» while the date reads «5 marca 2024».

A number outside the range (month outside 1–12, weekday outside 1–7) raises
`InvalidArgumentException`.

### Comparison with alternatives

| Capability | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate |
|---|---|---|---|---|---|
| Month names in 8 languages | ✅ | ❌ | ❌ | ❌ | ❌ |
| Weekday names in 8 languages | ✅ | ❌ | ❌ | ❌ | ❌ |
| Grammatical case of the name | ✅ | ❌ | ❌ | ❌ | ❌ |
| No `intl` extension required | ✅ | ✅ | ❌ | ✅ | ✅ |
| **Total** | **🏆 4/4** | 1/4 | 0/4 | 1/4 | 1/4 |

---

[🇷🇺 Русский](../ru/Date-Formatting.md) · **🇬🇧 English** · [🇩🇪 Deutsch](../de/Date-Formatting.md) · [🇫🇷 Français](../fr/Date-Formatting.md) · [🇪🇸 Español](../es/Date-Formatting.md) · [🇮🇹 Italiano](../it/Date-Formatting.md)
