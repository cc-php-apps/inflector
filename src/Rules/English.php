<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии английского языка.
 *
 * Число существительных: регулярные правила, нерегулярные пары (person → people)
 * и неисчисляемые слова (sheep, news). Спряжение глаголов: Present Simple
 * (окончание -s в 3-м лице ед. числа, формы be/have), Past Simple (частотные
 * нерегулярные глаголы + регулярное -ed с удвоением согласной), Future Simple
 * (will + инфинитив). Падежной морфологии существительных нет — склонение
 * возвращает форму нужного числа.
 */
final class English extends AbstractRules
{
    /**
     * Частотные нерегулярные глаголы: инфинитив → форма Past Simple.
     */
    private const IRREGULAR_PAST = [
        'be' => 'was', 'have' => 'had', 'do' => 'did', 'go' => 'went', 'say' => 'said',
        'get' => 'got', 'make' => 'made', 'know' => 'knew', 'think' => 'thought', 'take' => 'took',
        'see' => 'saw', 'come' => 'came', 'want' => 'wanted', 'find' => 'found', 'give' => 'gave',
        'tell' => 'told', 'work' => 'worked', 'call' => 'called', 'feel' => 'felt', 'leave' => 'left',
        'put' => 'put', 'mean' => 'meant', 'keep' => 'kept', 'let' => 'let', 'begin' => 'began',
        'run' => 'ran', 'write' => 'wrote', 'read' => 'read', 'eat' => 'ate', 'buy' => 'bought',
        'send' => 'sent', 'build' => 'built', 'speak' => 'spoke', 'pay' => 'paid', 'grow' => 'grew',
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/(quiz)$/i' => '$1zes',
            '/^(oxen)$/i' => '$1',
            '/^(ox)$/i' => '$1en',
            '/(m|l)ice$/i' => '$1ice',
            '/(m|l)ouse$/i' => '$1ice',
            '/(matr|vert|ind)(?:ix|ex)$/i' => '$1ices',
            '/(x|ch|ss|sh)$/i' => '$1es',
            '/([^aeiouy]|qu)y$/i' => '$1ies',
            '/(hive)$/i' => '$1s',
            '/(?:([^f])fe|([lr])f)$/i' => '$1$2ves',
            '/sis$/i' => 'ses',
            '/([ti])um$/i' => '$1a',
            '/([ti])a$/i' => '$1a',
            '/(buffal|tomat|potat|her|ech|embarg|torped|volcan|mosquit)o$/i' => '$1oes',
            '/(bu)s$/i' => '$1ses',
            '/(alias|status)$/i' => '$1es',
            '/(octop|vir)us$/i' => '$1i',
            '/(octop|vir)i$/i' => '$1i',
            '/(ax|test)is$/i' => '$1es',
            '/s$/i' => 's',
            '/$/' => 's',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/(database)s$/i' => '$1',
            '/(quiz)zes$/i' => '$1',
            '/(matr)ices$/i' => '$1ix',
            '/(vert|ind)ices$/i' => '$1ex',
            '/^(ox)en/i' => '$1',
            '/(alias|status)(es)?$/i' => '$1',
            '/(octop|vir)(us|i)$/i' => '$1us',
            '/(cris|ax|test)es$/i' => '$1is',
            '/(shoe)s$/i' => '$1',
            '/(o)es$/i' => '$1',
            '/(bus)(es)?$/i' => '$1',
            '/(m|l)ice$/i' => '$1ouse',
            '/(x|ch|ss|sh)es$/i' => '$1',
            '/(m)ovies$/i' => '$1ovie',
            '/(s)eries$/i' => '$1eries',
            '/([^aeiouy]|qu)ies$/i' => '$1y',
            '/([lr])ves$/i' => '$1f',
            '/(tive)s$/i' => '$1',
            '/(hive)s$/i' => '$1',
            '/(li|wi|kni)ves$/i' => '$1fe',
            '/(shea|loa|lea|thie)ves$/i' => '$1f',
            '/(^analy)ses$/i' => '$1sis',
            '/((a)naly|(b)a|(d)iagno|(p)arenthe|(p)rogno|(s)ynop|(t)he)ses$/i' => '$1$2sis',
            '/([ti])a$/i' => '$1um',
            '/(n)ews$/i' => '$1ews',
            '/(ss)$/i' => '$1',
            '/s$/i' => '',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'person' => 'people',
            'man' => 'men',
            'woman' => 'women',
            'child' => 'children',
            'sex' => 'sexes',
            'move' => 'moves',
            'foot' => 'feet',
            'tooth' => 'teeth',
            'goose' => 'geese',
            'mouse' => 'mice',
            'louse' => 'lice',
            'ox' => 'oxen',
            'zombie' => 'zombies',
            'human' => 'humans',
            'genus' => 'genera',
            'cactus' => 'cacti',
            'nucleus' => 'nuclei',
            'focus' => 'foci',
            'fungus' => 'fungi',
            'radius' => 'radii',
            'syllabus' => 'syllabi',
            'stimulus' => 'stimuli',
            'alumnus' => 'alumni',
            'die' => 'dice',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return [
            'equipment', 'information', 'rice', 'money', 'species', 'series',
            'fish', 'sheep', 'deer', 'aircraft', 'jeans', 'news',
            'furniture', 'luggage', 'advice', 'evidence', 'knowledge', 'staff',
            'traffic', 'water', 'sugar', 'salt', 'music', 'love', 'weather',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        // Английский — ASCII, поэтому байтовые строковые функции эквивалентны mb_*.
        $lower = strtolower($verb);

        return match ($tense) {
            Tense::Future => 'will ' . $lower,
            Tense::Past => $this->pastForm($lower, $person, $number),
            Tense::Present => $this->presentForm($lower, $person, $number),
        };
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
     * Форма Past Simple: нерегулярный словарь либо регулярное -ed.
     */
    private function pastForm(string $verb, Person $person, GrammaticalNumber $number): string
    {
        if ($verb === 'be') {
            // be — единственный глагол с изменением по числу и лицу в прошедшем.
            return $number === GrammaticalNumber::Plural || $person === Person::Second ? 'were' : 'was';
        }

        if (isset(self::IRREGULAR_PAST[$verb])) {
            return self::IRREGULAR_PAST[$verb];
        }

        if (str_ends_with($verb, 'e')) {
            return $verb . 'd';
        }

        if (preg_match('/[^aeiou]y$/', $verb) === 1) {
            return substr($verb, 0, -1) . 'ied';
        }

        // Удвоение конечной согласной по схеме «согласный-гласный-согласный»
        // только у коротких (односложных) глаголов: stop → stopped, но visit → visited.
        if (strlen($verb) <= 4 && preg_match('/[^aeiou][aeiou]([bdgmnprt])$/', $verb, $matches) === 1) {
            return $verb . $matches[1] . 'ed';
        }

        return $verb . 'ed';
    }

    /**
     * Форма Present Simple: -s/-es в 3-м лице единственного числа, формы be/have.
     */
    private function presentForm(string $verb, Person $person, GrammaticalNumber $number): string
    {
        if ($verb === 'be') {
            if ($number === GrammaticalNumber::Plural || $person === Person::Second) {
                return 'are';
            }

            return $person === Person::First ? 'am' : 'is';
        }

        if ($person !== Person::Third || $number !== GrammaticalNumber::Singular) {
            return $verb;
        }

        if ($verb === 'have') {
            return 'has';
        }

        if (preg_match('/(s|x|z|ch|sh|o)$/', $verb) === 1) {
            return $verb . 'es';
        }

        if (preg_match('/[^aeiou]y$/', $verb) === 1) {
            return substr($verb, 0, -1) . 'ies';
        }

        return $verb . 's';
    }
}
