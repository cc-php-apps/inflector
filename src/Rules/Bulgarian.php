<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\PluralRules;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии болгарского языка.
 *
 * Болгарский — аналитический славянский язык без падежной морфологии
 * существительных (падежи выражаются предлогами), поэтому склонение возвращает
 * форму нужного числа. Число существительных: регулярные эвристики по окончанию
 * (-о → -а, -е → -ета, -а/-я → -и, согласный → -и) и словарь частотных форм
 * (дете → деца, човек → хора). Счётная форма — категория one/other. Спряжение
 * настоящего реализовано для а-спряжения (словарная форма 1-го лица на «-м»):
 * Present по лицам и числам, Future (частица «ще»), Past (аорист «-х»).
 */
final class Bulgarian extends AbstractRules
{
    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/о$/u' => 'а',
            '/е$/u' => 'ета',
            '/[ая]$/u' => 'и',
            '/$/' => 'и',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/ове$/u' => '',
            '/ета$/u' => 'е',
            '/а$/u' => 'о',
            '/и$/u' => 'а',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'дете' => 'деца',
            'човек' => 'хора',
            'стол' => 'столове',
            'град' => 'градове',
            'мост' => 'мостове',
            'син' => 'синове',
            'ден' => 'дни',
            'брат' => 'братя',
            'око' => 'очи',
            'ухо' => 'уши',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return ['мляко', 'ориз', 'захар', 'сол', 'музика', 'любов', 'време', 'злато'];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'понеделник',
            2 => 'вторник',
            3 => 'сряда',
            4 => 'четвъртък',
            5 => 'петък',
            6 => 'събота',
            7 => 'неделя',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'януари', 2 => 'февруари', 3 => 'март', 4 => 'април',
            5 => 'май', 6 => 'юни', 7 => 'юли', 8 => 'август',
            9 => 'септември', 10 => 'октомври', 11 => 'ноември', 12 => 'декември',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * Болгарская дата: «5 март 2024 г.». Существительные не склоняются;
     * при указании года добавляется сокращение «г.».
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        unset($case);

        $result = $day . ' ' . $this->monthName($month);

        return $year === null ? $result : $result . ' ' . $year . ' г.';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function pluralizeByCount(string $word, int $count): string
    {
        // Болгарский различает лишь единственное и множественное (one/other).
        return PluralRules::index('bg', $count) === 0 ? $word : $this->pluralize($word);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);

        // Словарная форма болгарского глагола — 1-е лицо ед. числа настоящего на «-м».
        if (!str_ends_with($lower, 'м')) {
            return $verb;
        }

        $stem = mb_substr($lower, 0, -1);

        return match ($tense) {
            Tense::Future => 'ще ' . $this->presentForm($stem, $person, $number),
            Tense::Past => $this->pastForm($stem, $person, $number),
            Tense::Present => $this->presentForm($stem, $person, $number),
        };
    }

    /**
     * Форма настоящего времени а-спряжения по лицу и числу.
     *
     * @param string $stem основа (словарная форма без «-м»)
     * @param Person $person лицо
     * @param GrammaticalNumber $number число
     *
     * @return string спрягаемая форма
     */
    private function presentForm(string $stem, Person $person, GrammaticalNumber $number): string
    {
        if ($number === GrammaticalNumber::Plural) {
            return match ($person) {
                Person::First => $stem . 'ме',
                Person::Second => $stem . 'те',
                Person::Third => $stem . 'т',
            };
        }

        return match ($person) {
            Person::First => $stem . 'м',
            Person::Second => $stem . 'ш',
            Person::Third => $stem,
        };
    }

    /**
     * Форма аориста (прошедшего) а-спряжения по лицу и числу.
     *
     * @param string $stem основа (словарная форма без «-м»)
     * @param Person $person лицо
     * @param GrammaticalNumber $number число
     *
     * @return string спрягаемая форма
     */
    private function pastForm(string $stem, Person $person, GrammaticalNumber $number): string
    {
        if ($number === GrammaticalNumber::Plural) {
            return match ($person) {
                Person::First => $stem . 'хме',
                Person::Second => $stem . 'хте',
                Person::Third => $stem . 'ха',
            };
        }

        return $person === Person::First ? $stem . 'х' : $stem;
    }
}
