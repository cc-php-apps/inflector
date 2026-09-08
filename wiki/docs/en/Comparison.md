[🇷🇺 Русский](../ru/Comparison.md) · **🇬🇧 English** · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)

# Comparison with alternatives

> **Note:** feature and operation names are kept in Russian (authoritative content);
> the numbers and 🏆 winners are language-neutral.

All tables below are **generated automatically** from honest comparative
benchmarks (`benchmarks/compare.php`) over the SAME operation for every alternative,
PHP 8.3.32, without Xdebug.

### 1. Functionality

| Feature | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Total** | **🏆 7** | 2 | 3 | 3 | 4 | 0 |

### 2. Safety and correctness

| Property | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| **Total** | **🏆 5** | 4 | 3 | 2 | 4 | 0 |

### 3. Performance

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Solution | Time (мс) | Verdict |
|---|:---:|---|
| 🏆 **CloudCastle** | **157,7** | fastest among libraries |
| doctrine | 208,5 | alternative |
| наивно¹ | 274,5 | baseline (not a library) |
| illuminate | 1 290,1 | alternative |
| symfony | 5 009,3 | alternative |
| icanboogie | 9 361,7 | alternative |

### 4. Memory usage

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Solution | Peak memory (KB) | Verdict |
|---|:---:|---|
| наивно¹ | 0 | baseline (not a library) |
| 🏆 **symfony** | **62** | lightest among libraries |
| icanboogie | 103 | alternative |
| doctrine | 292 | alternative |
| CloudCastle | 322 | alternative |
| illuminate | 722 | alternative |

¹ The baseline (native calls/primitives without a complete solution) is shown
for context and does not claim a win among library alternatives.

---

[🇷🇺 Русский](../ru/Comparison.md) · **🇬🇧 English** · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)
