<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Dictionary\Gender;
use CloudCastle\Inflector\Contract\LanguageRulesInterface;
use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use InvalidArgumentException;

/**
 * Базовая реализация правил языка на регулярных выражениях.
 *
 * Алгоритм числа: неисчисляемое слово возвращается как есть; нерегулярная пара
 * берётся из словаря; иначе применяется первое совпавшее регулярное правило
 * (пользовательские правила имеют приоритет над встроенными). Результаты
 * кэшируются ограниченным кэшем (сброс при переполнении) — на повторяющемся
 * вводе O(1) без неограниченного роста памяти.
 *
 * Склонение по падежам по умолчанию возвращает форму нужного числа без
 * падежных изменений — это честное поведение для языков без падежной
 * морфологии существительных (английский, французский, испанский); русский
 * и немецкий переопределяют метод.
 */
abstract class AbstractRules implements LanguageRulesInterface
{
    /**
     * Верхняя граница числа записей в кэшах (защита памяти).
     */
    protected const CACHE_LIMIT = 10000;

    /** @var array<string, string> кэш множественного числа */
    private array $pluralCache = [];

    /** @var array<string, string> кэш единственного числа */
    private array $singularCache = [];

    /** @var array<string, string> пользовательские нерегулярные пары: ед. → мн. */
    private array $customIrregular = [];

    /** @var array<string, true> пользовательские неисчисляемые слова */
    private array $customUncountable = [];

    /** @var array<non-empty-string, string> пользовательские правила множественного числа */
    private array $customPluralRules = [];

    /** @var array<non-empty-string, string> пользовательские правила единственного числа */
    private array $customSingularRules = [];

    /**
     * Регулярные правила множественного числа: шаблон → замена.
     *
     * @return array<non-empty-string, string>
     */
    abstract protected function pluralRules(): array;

    /**
     * Регулярные правила единственного числа: шаблон → замена.
     *
     * @return array<non-empty-string, string>
     */
    abstract protected function singularRules(): array;

    /**
     * Нерегулярные пары: единственное → множественное (в нижнем регистре).
     *
     * @return array<string, string>
     */
    abstract protected function irregular(): array;

    /**
     * Неисчисляемые слова (форма не меняется), в нижнем регистре.
     *
     * @return list<string>
     */
    abstract protected function uncountable(): array;

    /**
     * Названия месяцев языка в именительном падеже, индекс 1..12.
     *
     * @return array<int, string> названия месяцев по номеру
     */
    abstract protected function monthNames(): array;

    /**
     * Названия дней недели языка в именительном падеже, индекс 1..7.
     *
     * Нумерация по ISO-8601: 1 — понедельник, 7 — воскресенье.
     *
     * @return array<int, string> названия дней недели по номеру
     */
    abstract protected function weekdayNames(): array;

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function pluralize(string $word): string
    {
        if ($word === '') {
            return '';
        }

        if (!isset($this->pluralCache[$word])) {
            $this->storePlural($word, $this->inflect(
                $word,
                $this->customPluralRules + $this->pluralRules(),
                $this->customIrregular + $this->irregular(),
            ));
        }

        return $this->pluralCache[$word];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function singularize(string $word): string
    {
        if ($word === '') {
            return '';
        }

        if (!isset($this->singularCache[$word])) {
            $this->storeSingular($word, $this->inflect(
                $word,
                $this->customSingularRules + $this->singularRules(),
                array_flip($this->customIrregular + $this->irregular()),
            ));
        }

        return $this->singularCache[$word];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function decline(string $word, GrammaticalCase $case, GrammaticalNumber $number): string
    {
        // По умолчанию падежная морфология существительных отсутствует:
        // возвращается форма нужного числа без падежных изменений.
        return $number === GrammaticalNumber::Plural ? $this->pluralize($word) : $word;
    }

    /**
     * {@inheritDoc}
     *
     * Базовый формат «день месяц [год]» — для языков без падежной морфологии
     * существительных (английский, французский, румынский); падеж игнорируется.
     * Языки со склонением месяца/года (русский, немецкий, испанский, польский)
     * переопределяют метод.
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        unset($case);

        $result = $day . ' ' . $this->monthName($month);

        return $year === null ? $result : $result . ' ' . $year;
    }

    /**
     * Название месяца по номеру (1–12) в именительном падеже.
     *
     * @param int $month номер месяца
     *
     * @return string название месяца
     *
     * @throws \InvalidArgumentException при номере месяца вне диапазона 1–12
     */
    #[\Override]
    public function monthName(int $month, GrammaticalCase $case = GrammaticalCase::Nominative): string
    {
        $name = $this->monthNames()[$month]
            ?? throw new InvalidArgumentException(\sprintf('Недопустимый номер месяца: %d.', $month));

        return $this->decline($name, $case, GrammaticalNumber::Singular);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function weekdayName(int $weekday, GrammaticalCase $case = GrammaticalCase::Nominative): string
    {
        $name = $this->weekdayNames()[$weekday]
            ?? throw new InvalidArgumentException(\sprintf('Недопустимый номер дня недели: %d.', $weekday));

        return $this->decline($name, $case, GrammaticalNumber::Singular);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function pluralizeByCount(string $word, int $count): string
    {
        return abs($count) === 1 ? $word : $this->pluralize($word);
    }

    /**
     * Определить род существительного по правилам языка (эвристика окончаний).
     *
     * По умолчанию язык не предоставляет эвристики рода и возвращает null;
     * языки с продуктивной родовой морфологией (например, русский) переопределяют.
     *
     * @param string $word существительное в именительном падеже
     *
     * @return Gender|null род либо null, если правило не применимо
     */
    #[\Override]
    public function detectGender(string $word): ?Gender
    {
        unset($word);

        return null;
    }

    /**
     * Добавить пользовательскую нерегулярную пару и сбросить кэши.
     *
     * @param string $singular форма единственного числа
     * @param string $plural форма множественного числа
     */
    public function addIrregular(string $singular, string $plural): void
    {
        $this->customIrregular[mb_strtolower($singular)] = mb_strtolower($plural);
        $this->resetCaches();
    }

    /**
     * Отметить слово неисчисляемым и сбросить кэши.
     *
     * @param string $word неисчисляемое слово
     */
    public function addUncountable(string $word): void
    {
        $this->customUncountable[mb_strtolower($word)] = true;
        $this->resetCaches();
    }

    /**
     * Добавить пользовательское правило множественного числа (приоритет над встроенными).
     *
     * @param string $pattern регулярное выражение
     * @param string $replacement строка замены
     */
    public function addPluralRule(string $pattern, string $replacement): void
    {
        if ($pattern === '') {
            return;
        }

        $this->customPluralRules = [$pattern => $replacement] + $this->customPluralRules;
        $this->resetCaches();
    }

    /**
     * Добавить пользовательское правило единственного числа (приоритет над встроенными).
     *
     * @param string $pattern регулярное выражение
     * @param string $replacement строка замены
     */
    public function addSingularRule(string $pattern, string $replacement): void
    {
        if ($pattern === '') {
            return;
        }

        $this->customSingularRules = [$pattern => $replacement] + $this->customSingularRules;
        $this->resetCaches();
    }

    /**
     * Применить инфлексию числа: неисчисляемое → как есть, нерегулярное → по карте,
     * иначе — первое совпавшее регулярное правило.
     *
     * @param non-empty-string $word исходное слово
     * @param array<non-empty-string, string> $rules регулярные правила
     * @param array<string, string> $irregular карта нерегулярных форм
     *
     * @return string результат с сохранением регистра первой буквы
     */
    private function inflect(string $word, array $rules, array $irregular): string
    {
        $lower = mb_strtolower($word);

        if (($this->customUncountable[$lower] ?? false) || \in_array($lower, $this->uncountable(), true)) {
            return $word;
        }

        if (isset($irregular[$lower])) {
            return $this->preserveCase($word, $irregular[$lower]);
        }

        foreach ($rules as $pattern => $replacement) {
            if (preg_match($pattern, $word) === 1) {
                // preg_replace на уже совпавшем статическом шаблоне даёт строку;
                // `?? $word` страхует сигнатуру от теоретического null без каста.
                $result = preg_replace($pattern, $replacement, $word);

                return $result ?? $word;
            }
        }

        return $word;
    }

    /**
     * Перенести регистр первой буквы исходного слова на результат.
     *
     * Пустое исходное слово оставляет результат без изменений.
     *
     * @param string $source исходное слово
     * @param string $result результат в нижнем регистре
     *
     * @return string результат с согласованным регистром первой буквы
     */
    protected function preserveCase(string $source, string $result): string
    {
        $first = mb_substr($source, 0, 1);

        return $first !== mb_strtolower($first)
            ? mb_strtoupper(mb_substr($result, 0, 1)) . mb_substr($result, 1)
            : $result;
    }

    /**
     * Сбросить кэши числа (после изменения правил).
     */
    private function resetCaches(): void
    {
        $this->pluralCache = [];
        $this->singularCache = [];
    }

    /**
     * Записать результат в ограниченный кэш множественного числа.
     *
     * Порог сброса задаёт лишь момент очистки кэша, но не результат: кэш
     * прозрачен для вызывающего.
     */
    private function storePlural(string $word, string $result): void
    {
        if (\count($this->pluralCache) >= self::CACHE_LIMIT) {
            $this->pluralCache = [];
        }

        $this->pluralCache[$word] = $result;
    }

    /**
     * Записать результат в ограниченный кэш единственного числа.
     *
     * Порог сброса задаёт лишь момент очистки кэша, но не результат: кэш
     * прозрачен для вызывающего.
     */
    private function storeSingular(string $word, string $result): void
    {
        if (\count($this->singularCache) >= self::CACHE_LIMIT) {
            $this->singularCache = [];
        }

        $this->singularCache[$word] = $result;
    }
}
