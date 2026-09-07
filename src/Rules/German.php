<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии немецкого языка.
 *
 * Число существительных: регулярные эвристики по суффиксам (-ung/-heit/-keit →
 * +en, -in → +nen, -e → +n, гласные заимствований → +s, по умолчанию +e) и
 * словарь umlaut-форм (Mann → Männer, Buch → Bücher). Склонение затрагивает
 * форму слова в родительном единственного (+s/+es у мужского и среднего рода)
 * и дательном множественного (+n) — изменения артиклей вне области пакета.
 * Спряжение слабых глаголов: Präsens, Präteritum (-te), Futur (werden + инфинитив).
 */
final class German extends AbstractRules
{
    /**
     * Формы Präsens: [лицо][число] → окончание к основе.
     */
    private const PRESENT = [
        1 => ['singular' => 'e', 'plural' => 'en'],
        2 => ['singular' => 'st', 'plural' => 't'],
        3 => ['singular' => 't', 'plural' => 'en'],
    ];

    /**
     * Формы Präteritum: [лицо][число] → окончание к основе с «-te».
     */
    private const PAST = [
        1 => ['singular' => 'te', 'plural' => 'ten'],
        2 => ['singular' => 'test', 'plural' => 'tet'],
        3 => ['singular' => 'te', 'plural' => 'ten'],
    ];

    /**
     * Формы вспомогательного werden для Futur I: [лицо][число].
     */
    private const FUTURE_WERDEN = [
        1 => ['singular' => 'werde', 'plural' => 'werden'],
        2 => ['singular' => 'wirst', 'plural' => 'werdet'],
        3 => ['singular' => 'wird', 'plural' => 'werden'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/(ung|heit|keit|schaft|ion|tät)$/u' => '$1en',
            '/in$/u' => 'innen',
            '/(e)$/u' => '$1n',
            '/(er|el|en)$/u' => '$1',
            '/([aiou])$/u' => '$1s',
            '/$/' => 'e',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/innen$/u' => 'in',
            '/(ung|heit|keit|schaft|ion|tät)en$/u' => '$1',
            '/(e)n$/u' => '$1',
            '/([aiou])s$/u' => '$1',
            '/e$/u' => '',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'mann' => 'männer',
            'frau' => 'frauen',
            'kind' => 'kinder',
            'haus' => 'häuser',
            'buch' => 'bücher',
            'stadt' => 'städte',
            'land' => 'länder',
            'apfel' => 'äpfel',
            'mutter' => 'mütter',
            'vater' => 'väter',
            'bruder' => 'brüder',
            'tochter' => 'töchter',
            'baum' => 'bäume',
            'hand' => 'hände',
            'nacht' => 'nächte',
            'wort' => 'wörter',
            'auto' => 'autos',
            'hotel' => 'hotels',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return ['geld', 'wasser', 'milch', 'obst', 'gemüse', 'wetter', 'musik', 'liebe'];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'Montag',
            2 => 'Dienstag',
            3 => 'Mittwoch',
            4 => 'Donnerstag',
            5 => 'Freitag',
            6 => 'Samstag',
            7 => 'Sonntag',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April',
            5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * Немецкая дата: день с порядковой точкой, месяц в именительном —
     * «5. März 2024». Падеж не влияет на общепринятый числовой формат.
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        unset($case);

        $result = $day . '. ' . $this->monthName($month);

        return $year === null ? $result : $result . ' ' . $year;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function decline(string $word, GrammaticalCase $case, GrammaticalNumber $number): string
    {
        if ($word === '') {
            return '';
        }

        if ($number === GrammaticalNumber::Plural) {
            $plural = $this->pluralize($word);

            // Dativ Plural получает «-n», если форма ещё не оканчивается на -n/-s.
            if ($case === GrammaticalCase::Dative && !str_ends_with($plural, 'n') && !str_ends_with($plural, 's')) {
                return $plural . 'n';
            }

            return $plural;
        }

        // Genitiv Singular мужского/среднего рода: +es обязательно после s/ß/x/z
        // (des Hauses), в остальных случаях допустимая краткая форма +s (des Manns).
        if ($case === GrammaticalCase::Genitive) {
            $needsEs = str_ends_with($word, 's')
                || str_ends_with($word, 'ß')
                || str_ends_with($word, 'x')
                || str_ends_with($word, 'z');

            return $word . ($needsEs ? 'es' : 's');
        }

        return $word;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);

        // Регулярное (слабое) спряжение поддерживается для инфинитивов на «-en».
        if (!str_ends_with($lower, 'en')) {
            return $verb;
        }

        // Инфинитив завершается ASCII-«en» (проверено выше) — byte-срез безопасен.
        $stem = substr($lower, 0, -2);
        $numberKey = $number->value;

        return match ($tense) {
            Tense::Future => self::FUTURE_WERDEN[$person->value][$numberKey] . ' ' . $lower,
            Tense::Past => $stem . self::PAST[$person->value][$numberKey],
            Tense::Present => $stem . self::PRESENT[$person->value][$numberKey],
        };
    }
}
