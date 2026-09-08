[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · **🇩🇪 Deutsch** · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)

# Vergleich mit Alternativen

> **Hinweis:** Funktions- und Operationsnamen bleiben auf Russisch (maßgeblicher Inhalt);
> die Zahlen und 🏆 Gewinner sind sprachneutral.

Alle Tabellen unten werden **automatisch generiert** aus ehrlichen
Vergleichs-Benchmarks (`benchmarks/compare.php`) über DIESELBE Operation,
PHP 8.3.32, ohne Xdebug.

### 1. Funktionalität

| Funktion | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Gesamt** | **🏆 7** | 2 | 3 | 3 | 4 | 0 |

### 2. Sicherheit und Korrektheit

| Eigenschaft | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| **Gesamt** | **🏆 5** | 4 | 3 | 2 | 4 | 0 |

### 3. Leistung

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Lösung | Zeit (мс) | Ergebnis |
|---|:---:|---|
| 🏆 **CloudCastle** | **157,1** | schnellste unter den Bibliotheken |
| doctrine | 182,2 | Alternative |
| наивно¹ | 245,1 | Basiswert (keine Bibliothek) |
| illuminate | 1 239,1 | Alternative |
| symfony | 5 582,4 | Alternative |
| icanboogie | 9 122,1 | Alternative |

### 4. Speicherverbrauch

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Lösung | Spitzenspeicher (KB) | Ergebnis |
|---|:---:|---|
| наивно¹ | 0 | Basiswert (keine Bibliothek) |
| 🏆 **symfony** | **62** | leichteste unter den Bibliotheken |
| icanboogie | 103 | Alternative |
| doctrine | 292 | Alternative |
| CloudCastle | 322 | Alternative |
| illuminate | 722 | Alternative |

¹ Der Basiswert (native Aufrufe ohne vollständige Lösung) dient dem Kontext
und beansprucht keinen Sieg unter den Bibliotheken.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · **🇩🇪 Deutsch** · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)
