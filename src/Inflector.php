<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

use CloudCastle\Dictionary\Gender;
use CloudCastle\Inflector\Rules\AbstractRules;
use CloudCastle\Inflector\Rules\Bulgarian;
use CloudCastle\Inflector\Rules\English;
use CloudCastle\Inflector\Rules\French;
use CloudCastle\Inflector\Rules\German;
use CloudCastle\Inflector\Rules\Polish;
use CloudCastle\Inflector\Rules\Romanian;
use CloudCastle\Inflector\Rules\Russian;
use CloudCastle\Inflector\Rules\Spanish;

/**
 * Мультиязычный инфлектор с единственной зависимостью — словарём выверенных
 * словоформ `cloud-castle/dictionary`.
 *
 * Поддерживает восемь языков (русский, английский, немецкий, французский,
 * испанский, польский, болгарский, румынский): число существительных, склонение
 * по падежам и числам, спряжение глаголов по временам, лицам и числам, счётную
 * форму при числительных — по правилам соответствующего языка, а также
 * форматирование дат и числа прописью. Язык задаётся в конструкторе либо
 * определяется автоматически по каждому слову (опция `null`).
 *
 * Дополнительно: транслитерация кириллица ↔ латиница, определение языка,
 * преобразования форматов имён (camelize/underscore/tableize и другие),
 * порядковые числительные и слаги с автоматической транслитерацией.
 *
 * Функциональный суперсет `doctrine/inflector`, `symfony/string`
 * (EnglishInflector) и Rails `ActiveSupport::Inflector`. Горячие пути снабжены
 * ограниченными кэшами: на повторяющемся вводе O(1) без роста памяти.
 */
final class Inflector
{
    /**
     * Верхняя граница числа записей в кэшах преобразований имён (защита памяти).
     */
    private const CACHE_LIMIT = 10000;

    /** @var array<string, AbstractRules> реализации правил по коду языка (создаются лениво) */
    private array $rules = [];

    /** @var array<string, array<string, string>> кэши преобразований форматов имён по методу */
    private array $nameCache = [];

    /**
     * Кэш множественного числа отдельным свойством, а не вложенной корзиной
     * {@see $nameCache}: на попадании это один хэш-лукап вместо четырёх
     * (проверка + чтение по двум ключам). Самый горячий путь пакета.
     *
     * @var array<string, string> слово → форма множественного числа
     */
    private array $pluralCache = [];

    /**
     * Кэш единственного числа — по тем же соображениям, что и {@see $pluralCache}.
     *
     * @var array<string, string> слово → форма единственного числа
     */
    private array $singularCache = [];

    /**
     * Правила зафиксированного языка (резолвятся один раз в конструкторе) —
     * убирает выбор языка с горячего пути при заданном языке.
     */
    private readonly ?AbstractRules $fixedRules;

    private readonly LanguageDetector $detector;

    private readonly Transliterator $transliterator;

    /**
     * Создаёт инфлектор.
     *
     * @param Language|null $language язык правил; `null` включает автоматическое
     *                                определение языка по каждому слову
     */
    public function __construct(private readonly ?Language $language = null)
    {
        $this->detector = new LanguageDetector();
        $this->transliterator = new Transliterator();
        $this->fixedRules = $language instanceof Language
            ? $this->rulesForLanguage($language)
            : null;
    }

    /**
     * Множественное число слова по правилам его языка.
     *
     * @param string $word слово в единственном числе
     *
     * @return string слово во множественном числе
     */
    public function pluralize(string $word): string
    {
        // Кэш фасада корректен и в авто-режиме: язык слова детектируется
        // детерминированно, поэтому результат для слова стабилен. `??=` берёт
        // один лукап на попадании — вычисление уходит в холодную ветку.
        return $this->pluralCache[$word] ??= $this->computePlural($word);
    }

    /**
     * Вычислить множественное число (холодная ветка {@see pluralize}).
     *
     * @param string $word слово в единственном числе
     *
     * @return string слово во множественном числе
     */
    private function computePlural(string $word): string
    {
        if (\count($this->pluralCache) >= self::CACHE_LIMIT) {
            $this->pluralCache = [];
        }

        return Lexicon::pluralForm($this->languageFor($word), $word)
            ?? $this->rulesFor($word)->pluralize($word);
    }

    /**
     * Единственное число слова по правилам его языка.
     *
     * @param string $word слово во множественном числе
     *
     * @return string слово в единственном числе
     */
    public function singularize(string $word): string
    {
        return $this->singularCache[$word] ??= $this->computeSingular($word);
    }

    /**
     * Вычислить единственное число (холодная ветка {@see singularize}).
     *
     * @param string $word слово во множественном числе
     *
     * @return string слово в единственном числе
     */
    private function computeSingular(string $word): string
    {
        if (\count($this->singularCache) >= self::CACHE_LIMIT) {
            $this->singularCache = [];
        }

        return Lexicon::singularForm($this->languageFor($word), $word)
            ?? $this->rulesFor($word)->singularize($word);
    }

    /**
     * Просклонять слово по падежу и числу.
     *
     * Русский поддерживает шесть падежей, немецкий — родительный единственного
     * и дательный множественного; английский, французский и испанский
     * существительные по падежам не изменяются (возвращается форма нужного числа).
     *
     * @param string $word слово в именительном падеже единственного числа
     * @param GrammaticalCase $case целевой падеж
     * @param GrammaticalNumber $number грамматическое число (по умолчанию единственное)
     *
     * @return string форма слова в заданном падеже и числе
     */
    public function decline(
        string $word,
        GrammaticalCase $case,
        GrammaticalNumber $number = GrammaticalNumber::Singular,
    ): string {
        return Lexicon::caseForm($this->languageFor($word), $word, $case, $number)
            ?? $this->rulesFor($word)->decline($word, $case, $number);
    }

    /**
     * Отформатировать дату по правилам языка инфлектора.
     *
     * День и год — числами, название месяца берётся и (в языках со склонением)
     * приводится к падежу: русский «5 марта 2024 года» (родительный) или
     * «8 марту» (дательный); немецкий «5. März 2024»; испанский
     * «5 de marzo de 2024». В авторежиме (язык не задан) используется английский.
     *
     * @param int $day день месяца
     * @param int $month номер месяца (1–12)
     * @param int|null $year год либо null, если год не нужен
     * @param GrammaticalCase $case падеж (по умолчанию родительный — обычный для дат)
     *
     * @return string отформатированная дата
     *
     * @throws \InvalidArgumentException при номере месяца вне диапазона 1–12
     */
    public function formatDate(
        int $day,
        int $month,
        ?int $year = null,
        GrammaticalCase $case = GrammaticalCase::Genitive,
    ): string {
        return $this->rulesForLanguage($this->language ?? Language::English)
            ->formatDate($day, $month, $year, $case);
    }

    /**
     * Название месяца на языке инфлектора.
     *
     * Даёт прямой доступ к календарным названиям без сборки полной даты:
     * пригодно для подписей, фильтров и выпадающих списков.
     *
     * @param int $month номер месяца (1–12)
     * @param GrammaticalCase $case падеж (для склоняемых языков)
     *
     * @return string название месяца
     *
     * @throws \InvalidArgumentException при номере месяца вне диапазона 1–12
     */
    public function monthName(int $month, GrammaticalCase $case = GrammaticalCase::Nominative): string
    {
        return $this->rulesForLanguage($this->language ?? Language::English)->monthName($month, $case);
    }

    /**
     * Название дня недели на языке инфлектора.
     *
     * Нумерация по ISO-8601: 1 — понедельник, 7 — воскресенье, что совпадает
     * с форматом `N` функции `date()`.
     *
     * @param int $weekday номер дня недели (1–7)
     * @param GrammaticalCase $case падеж (для склоняемых языков)
     *
     * @return string название дня недели
     *
     * @throws \InvalidArgumentException при номере дня вне диапазона 1–7
     */
    public function weekdayName(int $weekday, GrammaticalCase $case = GrammaticalCase::Nominative): string
    {
        return $this->rulesForLanguage($this->language ?? Language::English)->weekdayName($weekday, $case);
    }

    /**
     * Отформатировать дату из объекта {@see \DateTimeInterface}.
     *
     * Извлекает день, месяц и год и делегирует {@see formatDate()}.
     *
     * @param \DateTimeInterface $date дата
     * @param GrammaticalCase $case падеж (по умолчанию родительный)
     *
     * @return string отформатированная дата
     */
    public function formatDateTime(
        \DateTimeInterface $date,
        GrammaticalCase $case = GrammaticalCase::Genitive,
    ): string {
        return $this->formatDate(
            (int) $date->format('j'),
            (int) $date->format('n'),
            (int) $date->format('Y'),
            $case,
        );
    }

    /**
     * Проспрягать глагол по времени, лицу и числу.
     *
     * Спряжение выполняется по регулярным парадигмам языка глагола; для
     * английского дополнительно учитываются частотные нерегулярные глаголы.
     *
     * @param string $verb глагол в начальной форме (инфинитив)
     * @param Tense $tense грамматическое время
     * @param Person $person грамматическое лицо (по умолчанию третье)
     * @param GrammaticalNumber $number грамматическое число (по умолчанию единственное)
     *
     * @return string форма глагола в заданном времени, лице и числе
     */
    public function conjugate(
        string $verb,
        Tense $tense,
        Person $person = Person::Third,
        GrammaticalNumber $number = GrammaticalNumber::Singular,
        ?Gender $gender = null,
    ): string {
        $language = $this->languageFor($verb);
        $exact = Lexicon::verbForm($language, $verb, $tense, $person, $number, $gender);

        if ($exact !== null) {
            return $exact;
        }

        $form = $this->rulesFor($verb)->conjugate($verb, $tense, $person, $number);

        // Род русского прошедшего для регулярных глаголов: «работал» → «работала/работало».
        if ($this->needsRussianPastGenderSuffix($language, $tense, $number, $gender, $form)) {
            return $form . ($gender === Gender::Feminine ? 'а' : 'о');
        }

        return $form;
    }

    /**
     * Нужен ли русскому прошедшему родовой суффикс.
     *
     * Применяется только к регулярной форме русского прошедшего единственного
     * числа женского/среднего рода, оканчивающейся на «-л» (работал → работала).
     *
     * @param Language $language язык глагола
     * @param Tense $tense время
     * @param GrammaticalNumber $number число
     * @param Gender|null $gender род
     * @param string $form форма из правил
     *
     * @return bool `true`, если требуется дописать родовой суффикс
     */
    private function needsRussianPastGenderSuffix(
        Language $language,
        Tense $tense,
        GrammaticalNumber $number,
        ?Gender $gender,
        string $form,
    ): bool {
        return $tense === Tense::Past
            && $language === Language::Russian
            && $number === GrammaticalNumber::Singular
            && ($gender === Gender::Feminine || $gender === Gender::Neuter)
            && str_ends_with($form, 'л');
    }

    /**
     * Счётная форма слова при числительном.
     *
     * Для русского различает три формы (1 товар, 2 товара, 5 товаров);
     * для остальных языков — единственное либо множественное число.
     *
     * @param string $word слово в единственном числе
     * @param int $count количество
     *
     * @return string согласованная с числительным форма слова
     */
    public function pluralizeByCount(string $word, int $count): string
    {
        $language = $this->languageFor($word);
        $abs = abs($count);

        if ($language === Language::Russian) {
            // Категорию формы даёт единый PluralRules::index('ru'):
            // 2 (many) → счётная форма словаря (5 человек); 1 (few) → родительный
            // единственного (2 человека); 0 (one) → именительный (1 человек).
            $index = PluralRules::index('ru', $count);

            if ($index === 2) {
                $exact = Lexicon::countForm($language, $word);

                if ($exact !== null) {
                    return $exact;
                }
            } elseif ($index === 1) {
                $exact = Lexicon::caseForm($language, $word, GrammaticalCase::Genitive, GrammaticalNumber::Singular);

                if ($exact !== null) {
                    return $exact;
                }
            }
        } elseif ($abs !== 1) {
            $exact = Lexicon::pluralForm($language, $word);

            if ($exact !== null) {
                return $exact;
            }
        }

        return $this->rulesFor($word)->pluralizeByCount($word, $count);
    }

    /**
     * Род существительного: сначала словарь (нерегулярная лексика), затем
     * эвристика правил языка по окончанию.
     *
     * @param string $word существительное в именительном падеже
     *
     * @return Gender|null род либо null, если определить не удалось
     */
    public function gender(string $word): ?Gender
    {
        $language = $this->languageFor($word);

        return Lexicon::nounGender($language, $word)
            ?? $this->rulesForLanguage($language)->detectGender($word);
    }

    /**
     * Пол по личному имени — в любой падежной форме.
     *
     * Gender::Common — имя-унисекс (Саша, Kim, Camille, Guadalupe).
     *
     * @param string $name личное имя («Александра», «Петре», «Camille»)
     *
     * @return Gender|null пол либо null, если имени нет в словаре
     */
    public function genderOfName(string $name): ?Gender
    {
        return Lexicon::nameGender($this->languageFor($name), $name);
    }

    /**
     * Просклонять личное имя по падежу со словарной точностью.
     *
     * Имя вне словаря склоняется по правилам языка как обычное слово.
     *
     * @param string $name личное имя в именительном падеже
     * @param GrammaticalCase $case целевой падеж
     *
     * @return string падежная форма имени
     */
    public function declineName(string $name, GrammaticalCase $case): string
    {
        return Lexicon::nameCaseForm($this->languageFor($name), $name, $case)
            ?? $this->rulesFor($name)->decline($name, $case, GrammaticalNumber::Singular);
    }

    /**
     * Определить язык текста.
     *
     * @param string $text слово или фраза
     *
     * @return Language распознанный язык
     */
    public function detectLanguage(string $text): Language
    {
        return $this->detector->detect($text);
    }

    /**
     * Автоматическая транслитерация: кириллица → латиница, латиница → кириллица.
     *
     * @param string $text исходный текст
     *
     * @return string транслитерированный текст
     */
    public function transliterate(string $text): string
    {
        return $this->transliterator->transliterate($text);
    }

    /**
     * Транслитерировать текст в латиницу.
     *
     * @param string $text исходный текст (кириллица или смешанный)
     *
     * @return string текст латиницей
     */
    public function toLatin(string $text): string
    {
        return $this->transliterator->toLatin($text);
    }

    /**
     * Транслитерировать текст в кириллицу.
     *
     * @param string $text исходный текст (латиница или смешанный)
     *
     * @return string текст кириллицей
     */
    public function toCyrillic(string $text): string
    {
        return $this->transliterator->toCyrillic($text);
    }

    /**
     * Преобразовать в camelCase: `foo_bar` → `fooBar`.
     *
     * @param string $word исходное слово
     *
     * @return string слово в camelCase
     */
    public function camelize(string $word): string
    {
        if (!isset($this->nameCache['camelize'][$word])) {
            $this->store('camelize', $word, lcfirst($this->pascalize($word)));
        }

        return $this->nameCache['camelize'][$word];
    }

    /**
     * Преобразовать в PascalCase (StudlyCase): `foo_bar` → `FooBar`.
     *
     * @param string $word исходное слово
     *
     * @return string слово в PascalCase
     */
    public function pascalize(string $word): string
    {
        if (isset($this->nameCache['pascalize'][$word])) {
            return $this->nameCache['pascalize'][$word];
        }

        $parts = preg_split('/[\s\-_]+/', $word, -1, PREG_SPLIT_NO_EMPTY);

        $result = '';

        foreach (\is_array($parts) ? $parts : [] as $part) {
            $result .= ucfirst(strtolower($part));
        }

        return $this->store('pascalize', $word, $result);
    }

    /**
     * Преобразовать в snake_case: `FooBar` → `foo_bar`.
     *
     * @param string $word исходное слово
     *
     * @return string слово в snake_case
     */
    public function underscore(string $word): string
    {
        if (isset($this->nameCache['underscore'][$word])) {
            return $this->nameCache['underscore'][$word];
        }

        $normalized = preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1_$2', $word) ?? $word;
        $normalized = preg_replace('/([a-z\d])([A-Z])/', '$1_$2', $normalized) ?? $normalized;
        $spaced = preg_replace('/[\s\-]+/', '_', $normalized) ?? $normalized;

        return $this->store('underscore', $word, strtolower($spaced));
    }

    /**
     * Имя таблицы из имени класса: `FooBar` → `foo_bars`.
     *
     * @param string $word имя класса/сущности
     *
     * @return string имя таблицы (snake_case, множественное)
     */
    public function tableize(string $word): string
    {
        if (!isset($this->nameCache['tableize'][$word])) {
            $this->store('tableize', $word, $this->pluralize($this->underscore($word)));
        }

        return $this->nameCache['tableize'][$word];
    }

    /**
     * Имя класса из имени таблицы: `foo_bars` → `FooBar`.
     *
     * @param string $word имя таблицы
     *
     * @return string имя класса (PascalCase, единственное)
     */
    public function classify(string $word): string
    {
        if (!isset($this->nameCache['classify'][$word])) {
            $this->store('classify', $word, $this->pascalize($this->singularize($word)));
        }

        return $this->nameCache['classify'][$word];
    }

    /**
     * Преобразовать в kebab-case: `foo_bar` → `foo-bar`.
     *
     * @param string $word исходное слово
     *
     * @return string слово в kebab-case
     */
    public function dasherize(string $word): string
    {
        return str_replace('_', '-', $this->underscore($word));
    }

    /**
     * Человекочитаемый заголовок: `foo_bar` → `Foo Bar`.
     *
     * @param string $word исходное слово
     *
     * @return string заголовок (каждое слово с заглавной)
     */
    public function titleize(string $word): string
    {
        return ucwords($this->humanize($this->underscore($word)));
    }

    /**
     * Человекочитаемая строка: `foo_bar_id` → `Foo bar`.
     *
     * Убирает суффикс `_id`, заменяет подчёркивания пробелами и делает первую букву заглавной.
     *
     * @param string $word исходное слово
     *
     * @return string человекочитаемая строка
     */
    public function humanize(string $word): string
    {
        $word = preg_replace('/_id$/', '', $word) ?? $word;
        $word = str_replace('_', ' ', $word);

        return ucfirst(trim($word));
    }

    /**
     * Порядковое числительное по правилам языка: `1` → `1st` / `1-й` / `1.` / `1er` / `1.º`.
     *
     * При автоматическом режиме (язык не задан) используется английский:
     * определить язык по числу невозможно.
     *
     * @param int $number число
     *
     * @return string число с порядковым обозначением
     */
    public function ordinalize(int $number): string
    {
        return match ($this->language ?? Language::English) {
            Language::Russian => $number . '-й',
            Language::German, Language::Polish => $number . '.',
            Language::French => $number . ($number === 1 ? 'er' : 'e'),
            Language::Spanish => $number . '.º',
            Language::Bulgarian => $number . '-и',
            Language::Romanian => 'al ' . $number . '-lea',
            Language::English => $number . $this->ordinal($number),
        };
    }

    /**
     * Английский порядковый суффикс числа: `1` → `st`, `2` → `nd`, `11` → `th`.
     *
     * @param int $number число
     *
     * @return string суффикс (`st`/`nd`/`rd`/`th`)
     */
    public function ordinal(int $number): string
    {
        $abs = abs($number);
        $mod100 = $abs % 100;

        if ($mod100 >= 11 && $mod100 <= 13) {
            return 'th';
        }

        return match ($abs % 10) {
            1 => 'st',
            2 => 'nd',
            3 => 'rd',
            default => 'th',
        };
    }

    /**
     * Записать число словами по правилам языка инфлектора.
     *
     * Поддерживает целые и десятичные дроби; дроби надёжнее передавать строкой.
     * В автоматическом режиме (язык не задан) используется английский.
     *
     * @param int|float|string $number число
     *
     * @return string число словами
     */
    public function numberToWords(int|float|string $number): string
    {
        return (new NumberConverter($this->language ?? Language::English))->toWords($number);
    }

    /**
     * Разобрать число, записанное словами, в числовое значение.
     *
     * @param string $words число словами
     *
     * @return int|float целое или дробное значение
     */
    public function wordsToNumber(string $words): int|float
    {
        return (new NumberConverter($this->language ?? Language::English))->toNumber($words);
    }

    /**
     * URL-совместимый слаг: `Foo Bar!` → `foo-bar`, `Привет мир` → `privet-mir`.
     *
     * Кириллица предварительно транслитерируется в латиницу.
     *
     * @param string $word исходная строка
     * @param string $separator разделитель слов (по умолчанию `-`)
     *
     * @return string слаг в нижнем регистре
     */
    public function slugify(string $word, string $separator = '-'): string
    {
        if (preg_match('/\p{Cyrillic}/u', $word) === 1) {
            $word = $this->transliterator->toLatin($word);
        }

        // Квантор «+» уже сворачивает последовательности разделителей в один,
        // поэтому дополнительная схлопка не нужна.
        $word = preg_replace('/[^\p{L}\p{Nd}]+/u', $separator, $word) ?? $word;

        return strtolower(trim($word, $separator));
    }

    /**
     * Сделать первую букву заглавной: `foo` → `Foo`.
     *
     * @param string $word исходное слово
     *
     * @return string слово с заглавной первой буквой
     */
    public function capitalize(string $word): string
    {
        return ucfirst($word);
    }

    /**
     * Добавить пользовательскую нерегулярную пару в правила языка слова.
     *
     * @param string $singular форма единственного числа
     * @param string $plural форма множественного числа
     *
     * @return self текущий инфлектор для цепочки вызовов
     */
    public function addIrregular(string $singular, string $plural): self
    {
        $this->rulesFor($singular)->addIrregular($singular, $plural);
        $this->resetCaches();

        return $this;
    }

    /**
     * Отметить слово неисчисляемым в правилах его языка.
     *
     * @param string $word неисчисляемое слово
     *
     * @return self текущий инфлектор для цепочки вызовов
     */
    public function addUncountable(string $word): self
    {
        $this->rulesFor($word)->addUncountable($word);
        $this->resetCaches();

        return $this;
    }

    /**
     * Добавить пользовательское правило множественного числа.
     *
     * При автоматическом режиме правило добавляется в английские правила;
     * для другого языка задайте его в конструкторе.
     *
     * @param string $pattern регулярное выражение
     * @param string $replacement строка замены
     *
     * @return self текущий инфлектор для цепочки вызовов
     */
    public function addPluralRule(string $pattern, string $replacement): self
    {
        $this->rulesForLanguage($this->language ?? Language::English)->addPluralRule($pattern, $replacement);
        $this->resetCaches();

        return $this;
    }

    /**
     * Добавить пользовательское правило единственного числа.
     *
     * При автоматическом режиме правило добавляется в английские правила;
     * для другого языка задайте его в конструкторе.
     *
     * @param string $pattern регулярное выражение
     * @param string $replacement строка замены
     *
     * @return self текущий инфлектор для цепочки вызовов
     */
    public function addSingularRule(string $pattern, string $replacement): self
    {
        $this->rulesForLanguage($this->language ?? Language::English)->addSingularRule($pattern, $replacement);
        $this->resetCaches();

        return $this;
    }

    /**
     * Правила языка для конкретного слова (заданный язык или автоопределение).
     */
    private function languageFor(string $word): Language
    {
        return $this->language ?? $this->detector->detect($word);
    }

    /**
     * Правила словоизменения для слова: заданный язык либо автоопределение.
     *
     * @param string $word слово, для которого выбираются правила
     *
     * @return AbstractRules правила языка (фиксированного или определённого)
     */
    private function rulesFor(string $word): AbstractRules
    {
        return $this->fixedRules ?? $this->rulesForLanguage($this->detector->detect($word));
    }

    /**
     * Ленивая реализация правил по языку.
     */
    private function rulesForLanguage(Language $language): AbstractRules
    {
        return $this->rules[$language->value] ??= match ($language) {
            Language::Russian => new Russian(),
            Language::English => new English(),
            Language::German => new German(),
            Language::French => new French(),
            Language::Spanish => new Spanish(),
            Language::Polish => new Polish(),
            Language::Bulgarian => new Bulgarian(),
            Language::Romanian => new Romanian(),
        };
    }

    /**
     * Записать результат преобразования имени в ограниченный кэш и вернуть его.
     *
     * Используется в связке с оператором `??`: значение вычисляется только при
     * промахе кэша, без накладных расходов на замыкание.
     *
     * @param string $bucket имя кэша (метода)
     * @param string $key ключ (исходное слово)
     * @param string $result вычисленный результат
     *
     * @return string сохранённый результат
     */
    /**
     * Сбросить все кэши фасада.
     *
     * Вызывается при изменении правил (нерегулярные пары, неисчисляемые,
     * пользовательские шаблоны): прежние результаты перестают быть верными.
     */
    private function resetCaches(): void
    {
        $this->nameCache = [];
        $this->pluralCache = [];
        $this->singularCache = [];
    }

    private function store(string $bucket, string $key, string $result): string
    {
        // Порог сброса задаёт лишь момент очистки кэша, но не результат (кэш
        // прозрачен) — мутации границы эквивалентны, исключены в infection.json.dist.
        if (isset($this->nameCache[$bucket]) && \count($this->nameCache[$bucket]) >= self::CACHE_LIMIT) {
            $this->nameCache[$bucket] = [];
        }

        return $this->nameCache[$bucket][$key] = $result;
    }
}
