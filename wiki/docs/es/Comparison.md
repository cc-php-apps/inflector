[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · **🇪🇸 Español** · [🇮🇹 Italiano](../it/Comparison.md)

# Comparación con alternativas

> **Nota:** los nombres de funciones y operaciones se mantienen en ruso (contenido de referencia);
> los números y los 🏆 ganadores son independientes del idioma.

Todas las tablas siguientes se **generan automáticamente** a partir de
benchmarks honestos (`benchmarks/compare.php`) sobre la MISMA operación,
PHP 8.3.32, sin Xdebug.

### 1. Funcionalidad

| Función | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Total** | **🏆 7** | 2 | 3 | 3 | 4 | 0 |

### 2. Seguridad y corrección

| Propiedad | 🏆 CloudCastle | doctrine | symfony | icanboogie | illuminate | наивно¹ |
|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ❌ |
| **Total** | **🏆 5** | 4 | 3 | 2 | 4 | 0 |

### 3. Rendimiento

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Solución | Tiempo (мс) | Veredicto |
|---|:---:|---|
| 🏆 **CloudCastle** | **157,7** | la más rápida entre las bibliotecas |
| doctrine | 208,5 | alternativa |
| наивно¹ | 274,5 | base (no es una biblioteca) |
| illuminate | 1 290,1 | alternativa |
| symfony | 5 009,3 | alternativa |
| icanboogie | 9 361,7 | alternativa |

### 4. Uso de memoria

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Solución | Memoria máxima (KB) | Veredicto |
|---|:---:|---|
| наивно¹ | 0 | base (no es una biblioteca) |
| 🏆 **symfony** | **62** | la más ligera entre las bibliotecas |
| icanboogie | 103 | alternativa |
| doctrine | 292 | alternativa |
| CloudCastle | 322 | alternativa |
| illuminate | 722 | alternativa |

¹ La base (llamadas nativas sin solución completa) se muestra para contexto
y no reclama victoria entre las bibliotecas.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · **🇪🇸 Español** · [🇮🇹 Italiano](../it/Comparison.md)
