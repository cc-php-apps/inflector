[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · **🇪🇸 Español** · [🇮🇹 Italiano](../it/Comparison.md)

# Comparación con alternativas

> **Nota:** los nombres de funciones y operaciones se mantienen en ruso (contenido de referencia);
> los números y los 🏆 ganadores son independientes del idioma.

Todas las tablas siguientes se **generan automáticamente** a partir de
benchmarks honestos (`benchmarks/compare.php`) sobre la MISMA operación,
PHP 8.1.34, sin Xdebug.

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
| 🏆 **doctrine** | **69,8** | la más rápida entre las bibliotecas |
| CloudCastle | 81,7 | alternativa |
| наивно¹ | 106,3 | base (no es una biblioteca) |
| illuminate | 748,1 | alternativa |
| symfony | 1 974,1 | alternativa |
| icanboogie | 3 332,3 | alternativa |

### 4. Uso de memoria

_Пик памяти на 40 000 операций (изолированный процесс, только целевая библиотека)._

| Solución | Memoria máxima (KB) | Veredicto |
|---|:---:|---|
| 🏆 **CloudCastle** | **7 036** | la más ligera entre las bibliotecas |
| doctrine | 7 036 | alternativa |
| symfony | 7 036 | alternativa |
| icanboogie | 7 036 | alternativa |
| наивно¹ | 7 036 | base (no es una biblioteca) |
| illuminate | 7 487 | alternativa |

¹ La base (llamadas nativas sin solución completa) se muestra para contexto
y no reclama victoria entre las bibliotecas.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · **🇪🇸 Español** · [🇮🇹 Italiano](../it/Comparison.md)
