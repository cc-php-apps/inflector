[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · **🇮🇹 Italiano**

# Confronto con le alternative

> **Nota:** i nomi di funzioni e operazioni restano in russo (contenuto di riferimento);
> i numeri e i 🏆 vincitori sono indipendenti dalla lingua.

Tutte le tabelle seguenti sono **generate automaticamente** da
benchmark onesti (`benchmarks/compare.php`) sulla STESSA operazione,
PHP 8.1.34, senza Xdebug.

### 1. Funzionalità

| Funzione | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Totale** | **🏆 7** | 2 | 3 | 3 | 3 | 4 | 0 |

### 2. Sicurezza e correttezza

| Proprietà | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Totale** | **🏆 5** | 4 | 3 | 2 | 3 | 4 | 0 |

### 3. Prestazioni

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Soluzione | Tempo (мс) | Verdetto |
|---|:---:|---|
| 🏆 **CloudCastle** | **49,8** | la più veloce tra le librerie |
| doctrine | 69,8 | alternativa |
| наивно¹ | 106,2 | base (non è una libreria) |
| cakephp | 145,5 | alternativa |
| illuminate | 1 070,4 | alternativa |
| symfony | 2 228,7 | alternativa |
| icanboogie | 3 693,4 | alternativa |

### 4. Uso della memoria

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Soluzione | Memoria di picco (KB) | Verdetto |
|---|:---:|---|
| наивно¹ | 0 | base (non è una libreria) |
| 🏆 **cakephp** | **6** | la più leggera tra le librerie |
| symfony | 86 | alternativa |
| icanboogie | 103 | alternativa |
| doctrine | 360 | alternativa |
| CloudCastle | 392 | alternativa |
| illuminate | 731 | alternativa |

### 5. Perdite di memoria

_Рост памяти на второй волне из 20 000 новых уникальных слов после такой же первой (0 — библиотека не течёт)._

| Soluzione | Crescita memoria (KB) | Verdetto |
|---|:---:|---|
| 🏆 **CloudCastle** | **0** | nessuna perdita (crescita zero) |
| symfony | 0 | alternativa |
| icanboogie | 0 | alternativa |
| наивно¹ | 0 | base (non è una libreria) |
| doctrine | 2 843 | alternativa |
| cakephp | 2 843 | alternativa |
| illuminate | 2 843 | alternativa |

### 6. Qualità del codice

| Criterio | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Строгая типизация во всех файлах (declare(strict_types=1)) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Типы возвращаемых значений у всех публичных методов | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Требует современный PHP 8.1+ | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle) | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Не течёт на потоке уникальных слов | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ✅ |
| **Totale** | **🏆 5** | 3 | 2 | 2 | 1 | 1 | 1 |

¹ La base (chiamate native senza soluzione completa) è mostrata per contesto
e non rivendica la vittoria tra le librerie.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · [🇪🇸 Español](../es/Comparison.md) · **🇮🇹 Italiano**
