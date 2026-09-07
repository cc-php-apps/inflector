<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\PluralRules;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии румынского языка.
 *
 * Число существительных: регулярные эвристики по окончанию (-ă → -e, -e → -i,
 * согласный → -uri) и словарь частотных форм (om → oameni, copil → copii).
 * Падежная система румынского аналитическая (родительный/дательный выражаются
 * артиклем), поэтому склонение возвращает форму нужного числа. Счётная форма —
 * три категории one/few/other (few — 0 и остаток сотни 2–19). Спряжение
 * реализовано для I группы (инфинитив на «-a»): Present по лицам и числам,
 * Future (вспомогательное voi/vei/va…), Past (perfect compus: am/ai/a… + причастие).
 */
final class Romanian extends AbstractRules
{
    /**
     * Вспомогательный глагол будущего времени: [лицо][число].
     */
    private const FUTURE_AUX = [
        1 => ['singular' => 'voi', 'plural' => 'vom'],
        2 => ['singular' => 'vei', 'plural' => 'veți'],
        3 => ['singular' => 'va', 'plural' => 'vor'],
    ];

    /**
     * Вспомогательный глагол perfect compus (прошедшего): [лицо][число].
     */
    private const PAST_AUX = [
        1 => ['singular' => 'am', 'plural' => 'am'],
        2 => ['singular' => 'ai', 'plural' => 'ați'],
        3 => ['singular' => 'a', 'plural' => 'au'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/ă$/u' => 'e',
            '/e$/u' => 'i',
            '/$/' => 'uri',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/uri$/u' => '',
            '/e$/u' => 'ă',
            '/i$/u' => 'e',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'om' => 'oameni',
            'copil' => 'copii',
            'băiat' => 'băieți',
            'zi' => 'zile',
            'floare' => 'flori',
            'carte' => 'cărți',
            'masă' => 'mese',
            'oraș' => 'orașe',
            'frate' => 'frați',
            'timp' => 'timpuri',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return ['lapte', 'orez', 'zahăr', 'sare', 'aur', 'miere', 'muzică', 'iubire'];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'luni',
            2 => 'marți',
            3 => 'miercuri',
            4 => 'joi',
            5 => 'vineri',
            6 => 'sâmbătă',
            7 => 'duminică',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'ianuarie', 2 => 'februarie', 3 => 'martie', 4 => 'aprilie',
            5 => 'mai', 6 => 'iunie', 7 => 'iulie', 8 => 'august',
            9 => 'septembrie', 10 => 'octombrie', 11 => 'noiembrie', 12 => 'decembrie',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function pluralizeByCount(string $word, int $count): string
    {
        // Множественное существительного едино для few и other — различается
        // лишь грамматическая категория (см. PluralRules::category).
        return PluralRules::index('ro', $count) === 0 ? $word : $this->pluralize($word);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);

        // Регулярно спрягается I группа — инфинитив на «-a» (a cânta, a lucra).
        if (!str_ends_with($lower, 'a')) {
            return $verb;
        }

        // Инфинитив завершается ASCII-«a» (проверено выше) — byte-срез безопасен.
        $stem = substr($lower, 0, -1);
        $numberKey = $number->value;

        return match ($tense) {
            Tense::Future => self::FUTURE_AUX[$person->value][$numberKey] . ' ' . $lower,
            Tense::Past => self::PAST_AUX[$person->value][$numberKey] . ' ' . $stem . 'at',
            Tense::Present => $this->presentForm($stem, $person, $number),
        };
    }

    /**
     * Форма настоящего времени I группы по лицу и числу.
     *
     * @param string $stem основа (инфинитив без «-a»)
     * @param Person $person лицо
     * @param GrammaticalNumber $number число
     *
     * @return string спрягаемая форма
     */
    private function presentForm(string $stem, Person $person, GrammaticalNumber $number): string
    {
        if ($number === GrammaticalNumber::Plural) {
            return match ($person) {
                Person::First => $stem . 'ăm',
                Person::Second => $stem . 'ați',
                Person::Third => $stem . 'ă',
            };
        }

        return match ($person) {
            Person::First => $stem,
            Person::Second => $stem . 'i',
            Person::Third => $stem . 'ă',
        };
    }
}
