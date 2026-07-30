[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · **🇮🇹 Italiano**

# Confronto con le alternative

> **Nota:** i nomi di funzioni e operazioni restano in russo (contenuto di riferimento);
> i numeri e i 🏆 vincitori sono indipendenti dalla lingua.

Tutte le tabelle seguenti sono **generate automaticamente** da
benchmark onesti (`benchmarks/compare.php`) sulla STESSA operazione,
PHP 8.1.34, senza Xdebug.

### 1. Funzionalità

| Funzione | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Totale** | **🏆 7** | 2 | 3 | 3 | 4 | 0 |

### 2. Sicurezza e correttezza

| Proprietà | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| **Totale** | **🏆 5** | 4 | 3 | 2 | 4 | 0 |

### 3. Prestazioni

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Soluzione | Tempo (мс) | Verdetto |
|---|:---:|---|
| 🏆 **doctrine** | **69,8** | la più veloce tra le librerie |
| CloudCastle | 81,7 | alternativa |
| наивно¹ | 106,3 | base (non è una libreria) |
| illuminate | 748,1 | alternativa |
| symfony | 1 974,1 | alternativa |
| icanboogie | 3 332,3 | alternativa |

### 4. Uso della memoria

_Пик памяти на 40 000 операций (изолированный процесс, только целевая библиотека)._

| Soluzione | Memoria di picco (KB) | Verdetto |
|---|:---:|---|
| 🏆 **CloudCastle** | **7 036** | la più leggera tra le librerie |
| doctrine | 7 036 | alternativa |
| symfony | 7 036 | alternativa |
| icanboogie | 7 036 | alternativa |
| наивно¹ | 7 036 | base (non è una libreria) |
| illuminate | 7 487 | alternativa |

¹ La base (chiamate native senza soluzione completa) è mostrata per contesto
e non rivendica la vittoria tra le librerie.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · **🇮🇹 Italiano**
