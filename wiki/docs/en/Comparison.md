[🇷🇺 Русский](../ru/Comparison.md) · **🇬🇧 English** · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)

# Comparison with alternatives

> **Note:** feature and operation names are kept in Russian (authoritative content);
> the numbers and 🏆 winners are language-neutral.

All tables below are **generated automatically** from honest comparative
benchmarks (`benchmarks/compare.php`) over the SAME operation for every alternative,
PHP 8.3.32, without Xdebug.

### 1. Functionality

| Feature | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Total** | **🏆 7** | 2 | 3 | 3 | 3 | 4 | 0 |

### 2. Safety and correctness

| Property | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Total** | **🏆 5** | 4 | 3 | 2 | 3 | 4 | 0 |

### 3. Performance

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Solution | Time (мс) | Verdict |
|---|:---:|---|
| 🏆 **CloudCastle** | **160,1** | fastest among libraries |
| doctrine | 208,4 | alternative |
| наивно¹ | 274 | baseline (not a library) |
| cakephp | 314,9 | alternative |
| illuminate | 1 242 | alternative |
| symfony | 4 806,8 | alternative |
| icanboogie | 9 388,6 | alternative |

### 4. Memory usage

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Solution | Peak memory (KB) | Verdict |
|---|:---:|---|
| наивно¹ | 0 | baseline (not a library) |
| 🏆 **cakephp** | **6** | lightest among libraries |
| symfony | 62 | alternative |
| icanboogie | 103 | alternative |
| CloudCastle | 386 | alternative |
| doctrine | 452 | alternative |
| illuminate | 722 | alternative |

### 5. Memory leaks

_Рост памяти на второй волне из 20 000 новых уникальных слов после такой же первой (0 — библиотека не течёт)._

| Solution | Memory growth (KB) | Verdict |
|---|:---:|---|
| 🏆 **CloudCastle** | **0** | no leak (zero growth) |
| symfony | 0 | alternative |
| icanboogie | 0 | alternative |
| наивно¹ | 0 | baseline (not a library) |
| doctrine | 2 843 | alternative |
| cakephp | 2 843 | alternative |
| illuminate | 2 843 | alternative |

### 6. Code quality

| Criterion | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Строгая типизация во всех файлах (declare(strict_types=1)) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Типы возвращаемых значений у всех публичных методов | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Требует современный PHP 8.1+ | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle) | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Не течёт на потоке уникальных слов | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ✅ |
| **Total** | **🏆 5** | 3 | 2 | 2 | 1 | 1 | 1 |

¹ The baseline (native calls/primitives without a complete solution) is shown
for context and does not claim a win among library alternatives.

---

[🇷🇺 Русский](../ru/Comparison.md) · **🇬🇧 English** · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)
