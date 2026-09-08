[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · **🇫🇷 Français** · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)

# Comparaison avec les alternatives

> **Note :** les noms des fonctions et opérations restent en russe (contenu de référence) ;
> les chiffres et les 🏆 gagnants sont indépendants de la langue.

Tous les tableaux ci-dessous sont **générés automatiquement** à partir de
benchmarks honnêtes (`benchmarks/compare.php`) sur la MÊME opération,
PHP 8.3.32, sans Xdebug.

### 1. Fonctionnalité

| Fonction | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Total** | **🏆 7** | 2 | 3 | 3 | 4 | 0 |

### 2. Sûreté et exactitude

| Propriété | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| **Total** | **🏆 5** | 4 | 3 | 2 | 4 | 0 |

### 3. Performance

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Solution | Temps (мс) | Verdict |
|---|:---:|---|
| 🏆 **CloudCastle** | **157,7** | la plus rapide parmi les bibliothèques |
| doctrine | 208,5 | alternative |
| наивно¹ | 274,5 | référence (pas une bibliothèque) |
| illuminate | 1 290,1 | alternative |
| symfony | 5 009,3 | alternative |
| icanboogie | 9 361,7 | alternative |

### 4. Utilisation mémoire

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Solution | Mémoire de pointe (KB) | Verdict |
|---|:---:|---|
| наивно¹ | 0 | référence (pas une bibliothèque) |
| 🏆 **symfony** | **62** | la plus légère parmi les bibliothèques |
| icanboogie | 103 | alternative |
| doctrine | 292 | alternative |
| CloudCastle | 322 | alternative |
| illuminate | 722 | alternative |

¹ La référence (appels natifs sans solution complète) est montrée pour le contexte
et ne prétend pas gagner parmi les bibliothèques.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · **🇫🇷 Français** · [🇪🇸 Español](../es/Comparison.md) · [🇮🇹 Italiano](../it/Comparison.md)
