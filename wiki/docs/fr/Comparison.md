[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · **🇫🇷 Français** · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)

# Comparaison avec les alternatives

> **Note :** les noms des fonctions et opérations restent en russe (contenu de référence) ;
> les chiffres et les 🏆 gagnants sont indépendants de la langue.

Tous les tableaux ci-dessous sont **générés automatiquement** à partir de
benchmarks honnêtes (`benchmarks/compare.php`) sur la MÊME opération,
PHP 8.1.34, sans Xdebug.

### 1. Fonctionnalité

| Fonction | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Total** | **🏆 7** | 2 | 3 | 3 | 3 | 4 | 0 |

### 2. Sûreté et exactitude

| Propriété | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Total** | **🏆 5** | 4 | 3 | 2 | 3 | 4 | 0 |

### 3. Performance

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Solution | Temps (мс) | Verdict |
|---|:---:|---|
| 🏆 **CloudCastle** | **49,8** | la plus rapide parmi les bibliothèques |
| doctrine | 69,8 | alternative |
| наивно¹ | 106,2 | référence (pas une bibliothèque) |
| cakephp | 145,5 | alternative |
| illuminate | 1 070,4 | alternative |
| symfony | 2 228,7 | alternative |
| icanboogie | 3 693,4 | alternative |

### 4. Utilisation mémoire

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Solution | Mémoire de pointe (KB) | Verdict |
|---|:---:|---|
| наивно¹ | 0 | référence (pas une bibliothèque) |
| 🏆 **cakephp** | **6** | la plus légère parmi les bibliothèques |
| symfony | 86 | alternative |
| icanboogie | 103 | alternative |
| doctrine | 360 | alternative |
| CloudCastle | 392 | alternative |
| illuminate | 731 | alternative |

### 5. Fuites de mémoire

_Рост памяти на второй волне из 20 000 новых уникальных слов после такой же первой (0 — библиотека не течёт)._

| Solution | Croissance mémoire (KB) | Verdict |
|---|:---:|---|
| 🏆 **CloudCastle** | **0** | aucune fuite (croissance nulle) |
| symfony | 0 | alternative |
| icanboogie | 0 | alternative |
| наивно¹ | 0 | référence (pas une bibliothèque) |
| doctrine | 2 843 | alternative |
| cakephp | 2 843 | alternative |
| illuminate | 2 843 | alternative |

### 6. Qualité du code

| Critère | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Строгая типизация во всех файлах (declare(strict_types=1)) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Типы возвращаемых значений у всех публичных методов | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Требует современный PHP 8.1+ | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle) | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Не течёт на потоке уникальных слов | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ✅ |
| **Total** | **🏆 5** | 3 | 2 | 2 | 1 | 1 | 1 |

¹ La référence (appels natifs sans solution complète) est montrée pour le contexte
et ne prétend pas gagner parmi les bibliothèques.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · **🇫🇷 Français** · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)
