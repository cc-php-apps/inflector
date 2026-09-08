[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · **🇪🇸 Español** · [🇮🇹 Italiano](../it/Comparison.md)

# Comparación con alternativas

> **Nota:** los nombres de funciones y operaciones se mantienen en ruso (contenido de referencia);
> los números y los 🏆 ganadores son independientes del idioma.

Todas las tablas siguientes se **generan automáticamente** a partir de
benchmarks honestos (`benchmarks/compare.php`) sobre la MISMA operación,
PHP 8.1.34, sin Xdebug.

### 1. Funcionalidad

| Función | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Число: pluralize + singularize | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Регистр: camelize/classify/tableize/underscore | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Порядковые числительные (ordinalize) | ✅ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Slugify с транслитерацией (Unicode → ASCII) | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Многоязычность с грамматическими падежами | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Склонение с беглой гласной (отец → отца) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Форматирование дат с падежом месяца (8 языков) | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Total** | **🏆 7** | 2 | 3 | 3 | 3 | 4 | 0 |

### 2. Seguridad y corrección

| Propiedad | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Правильная форма: phenomenon → phenomena | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Правильная форма: index → indices | ✅ | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| Правильная форма: matrix → matrices | ✅ | ✅ | ❌ | ✅ | ✅ | ✅ | ❌ |
| Правильная форма: cactus → cacti | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Правильная форма: criterion → criteria | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Total** | **🏆 5** | 4 | 3 | 2 | 3 | 4 | 0 |

### 3. Rendimiento

_Образование мн. числа 20 слов, 40 000 раз (минимум из 4)._

| Solución | Tiempo (мс) | Veredicto |
|---|:---:|---|
| 🏆 **CloudCastle** | **49,8** | la más rápida entre las bibliotecas |
| doctrine | 69,8 | alternativa |
| наивно¹ | 106,2 | base (no es una biblioteca) |
| cakephp | 145,5 | alternativa |
| illuminate | 1 070,4 | alternativa |
| symfony | 2 228,7 | alternativa |
| icanboogie | 3 693,4 | alternativa |

### 4. Uso de memoria

_Собственный след библиотеки на 40 000 операций (изолированный процесс, дельта к baseline без библиотеки)._

| Solución | Memoria máxima (KB) | Veredicto |
|---|:---:|---|
| наивно¹ | 0 | base (no es una biblioteca) |
| 🏆 **cakephp** | **6** | la más ligera entre las bibliotecas |
| symfony | 86 | alternativa |
| icanboogie | 103 | alternativa |
| doctrine | 360 | alternativa |
| CloudCastle | 392 | alternativa |
| illuminate | 731 | alternativa |

### 5. Fugas de memoria

_Рост памяти на второй волне из 20 000 новых уникальных слов после такой же первой (0 — библиотека не течёт)._

| Solución | Crecimiento de memoria (KB) | Veredicto |
|---|:---:|---|
| 🏆 **CloudCastle** | **0** | sin fugas (crecimiento cero) |
| symfony | 0 | alternativa |
| icanboogie | 0 | alternativa |
| наивно¹ | 0 | base (no es una biblioteca) |
| doctrine | 2 843 | alternativa |
| cakephp | 2 843 | alternativa |
| illuminate | 2 843 | alternativa |

### 6. Calidad del código

| Criterio | 🏆 CloudCastle | doctrine | symfony | icanboogie | cakephp | illuminate | наивно¹ |
|---|---|---|---|---|---|---|---|
| Строгая типизация во всех файлах (declare(strict_types=1)) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Типы возвращаемых значений у всех публичных методов | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Требует современный PHP 8.1+ | ✅ | ❌ | ✅ | ❌ | ✅ | ✅ | ❌ |
| Без сторонних runtime-зависимостей (кроме PSR/ext/cloud-castle) | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Не течёт на потоке уникальных слов | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ✅ |
| **Total** | **🏆 5** | 3 | 2 | 2 | 1 | 1 | 1 |

¹ La base (llamadas nativas sin solución completa) se muestra para contexto
y no reclama victoria entre las bibliotecas.

---

[🇷🇺 Русский](../ru/Comparison.md) · [🇬🇧 English](../en/Comparison.md) · [🇩🇪 Deutsch](../de/Comparison.md) · [🇫🇷 Français](../fr/Comparison.md) · **🇪🇸 Español** · [🇮🇹 Italiano](../it/Comparison.md)
