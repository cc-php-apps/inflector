[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · **🇩🇪 Deutsch** · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)

# Vergleich mit Alternativen

> **Hinweis:** Funktions- und Operationsnamen bleiben auf Russisch (maßgeblicher Inhalt);
> die Zahlen und 🏆 Gewinner sind sprachneutral.

Alle Tabellen unten werden **automatisch generiert** aus ehrlichen
Vergleichs-Benchmarks (`benchmarks/compare.php`) über DIESELBE Operation,
PHP 8.1.34, ohne Xdebug.

### 1. Funktionalität

| Funktion | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Gesamt** | **🏆 7** | 2 | 3 | 3 | 3 | 4 | 0 |

### 2. Sicherheit und Korrektheit

| Eigenschaft | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Gesamt** | **🏆 5** | 4 | 3 | 2 | 3 | 4 | 0 |

### 3. Leistung

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Lösung | Zeit (мс) | Ergebnis |
|---|:---:|---|
| 🏆 **CloudCastle** | **49,8** | schnellste unter den Bibliotheken |
| doctrine | 69,8 | Alternative |
| наивно¹ | 106,2 | Basiswert (keine Bibliothek) |
| cakephp | 145,5 | Alternative |
| illuminate | 1 070,4 | Alternative |
| symfony | 2 228,7 | Alternative |
| icanboogie | 3 693,4 | Alternative |

### 4. Speicherverbrauch

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Lösung | Spitzenspeicher (KB) | Ergebnis |
|---|:---:|---|
| наивно¹ | 0 | Basiswert (keine Bibliothek) |
| 🏆 **cakephp** | **6** | leichteste unter den Bibliotheken |
| symfony | 86 | Alternative |
| icanboogie | 103 | Alternative |
| doctrine | 360 | Alternative |
| CloudCastle | 392 | Alternative |
| illuminate | 731 | Alternative |

### 5. Speicherlecks

_Рост памяти на второй волне из 20 000 новых уникальных слов после такой же первой (0 — библиотека не течёт)._

| Lösung | Speicherwachstum (KB) | Ergebnis |
|---|:---:|---|
| 🏆 **CloudCastle** | **0** | kein Leck (kein Wachstum) |
| symfony | 0 | Alternative |
| icanboogie | 0 | Alternative |
| наивно¹ | 0 | Basiswert (keine Bibliothek) |
| doctrine | 2 843 | Alternative |
| cakephp | 2 843 | Alternative |
| illuminate | 2 843 | Alternative |

### 6. Codequalität

| Kriterium | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Строгая типизация во всех файлах (declare(strict_types=1)) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Типы возвращаемых значений у всех публичных методов | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Требует современный PHP 8.1+ | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle) | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Не течёт на потоке уникальных слов | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ✅ |
| **Gesamt** | **🏆 5** | 3 | 2 | 2 | 1 | 1 | 1 |

¹ Der Basiswert (native Aufrufe ohne vollständige Lösung) dient dem Kontext
und beansprucht keinen Sieg unter den Bibliotheken.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · **🇩🇪 Deutsch** · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)
