[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · **🇮🇹 Italiano**

# Confronto con le alternative

> **Nota:** i nomi di funzioni e operazioni restano in russo (contenuto di riferimento);
> i numeri e i 🏆 vincitori sono indipendenti dalla lingua.

Tutte le tabelle seguenti sono **generate automaticamente** da
benchmark onesti (`benchmarks/compare.php`) sulla STESSA operazione,
PHP 8.3.32, senza Xdebug.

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
| 🏆 **CloudCastle** | **157,7** | la più veloce tra le librerie |
| doctrine | 208,5 | alternativa |
| наивно¹ | 274,5 | base (non è una libreria) |
| illuminate | 1 290,1 | alternativa |
| symfony | 5 009,3 | alternativa |
| icanboogie | 9 361,7 | alternativa |

### 4. Uso della memoria

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Soluzione | Memoria di picco (KB) | Verdetto |
|---|:---:|---|
| наивно¹ | 0 | base (non è una libreria) |
| 🏆 **symfony** | **62** | la più leggera tra le librerie |
| icanboogie | 103 | alternativa |
| doctrine | 292 | alternativa |
| CloudCastle | 322 | alternativa |
| illuminate | 722 | alternativa |

¹ La base (chiamate native senza soluzione completa) è mostrata per contesto
e non rivendica la vittoria tra le librerie.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · **🇮🇹 Italiano**
