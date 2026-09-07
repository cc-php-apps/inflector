<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии французского языка.
 *
 * Число существительных: -eau/-au/-eu → +x, -al → -aux, -s/-x/-z без изменений,
 * по умолчанию +s; нерегулярные пары (œil → yeux, travail → travaux). Падежной
 * морфологии существительных нет — склонение возвращает форму нужного числа.
 * Спряжение регулярных глаголов 1-й (-er) и 2-й (-ir) групп: présent,
 * imparfait, futur simple.
 */
final class French extends AbstractRules
{
    /**
     * Présent 1-й группы (-er): [лицо][число] → окончание.
     */
    private const PRESENT_ER = [
        1 => ['singular' => 'e', 'plural' => 'ons'],
        2 => ['singular' => 'es', 'plural' => 'ez'],
        3 => ['singular' => 'e', 'plural' => 'ent'],
    ];

    /**
     * Présent 2-й группы (-ir): [лицо][число] → окончание.
     */
    private const PRESENT_IR = [
        1 => ['singular' => 'is', 'plural' => 'issons'],
        2 => ['singular' => 'is', 'plural' => 'issez'],
        3 => ['singular' => 'it', 'plural' => 'issent'],
    ];

    /**
     * Imparfait: [лицо][число] → окончание (к основе; для -ir с интерфиксом -iss-).
     */
    private const IMPERFECT = [
        1 => ['singular' => 'ais', 'plural' => 'ions'],
        2 => ['singular' => 'ais', 'plural' => 'iez'],
        3 => ['singular' => 'ait', 'plural' => 'aient'],
    ];

    /**
     * Futur simple: [лицо][число] → окончание к инфинитиву.
     */
    private const FUTURE = [
        1 => ['singular' => 'ai', 'plural' => 'ons'],
        2 => ['singular' => 'as', 'plural' => 'ez'],
        3 => ['singular' => 'a', 'plural' => 'ont'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/(s|x|z)$/u' => '$1',
            '/(eau|au|eu)$/u' => '$1x',
            '/al$/u' => 'aux',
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
            '/(eau|eu)x$/u' => '$1',
            '/aux$/u' => 'al',
            '/s$/u' => '',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            // «oeil» идёт раньше «œil»: при обратном отображении (array_flip)
            // выигрывает последняя пара, поэтому yeux → œil (типографская лигатура).
            'oeil' => 'yeux',
            'œil' => 'yeux',
            'travail' => 'travaux',
            'ciel' => 'cieux',
            'monsieur' => 'messieurs',
            'madame' => 'mesdames',
            'festival' => 'festivals',
            'carnaval' => 'carnavals',
            'bijou' => 'bijoux',
            'caillou' => 'cailloux',
            'chou' => 'choux',
            'genou' => 'genoux',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return ['argent', 'eau', 'lait', 'riz', 'temps', 'musique', 'amour'];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'lundi',
            2 => 'mardi',
            3 => 'mercredi',
            4 => 'jeudi',
            5 => 'vendredi',
            6 => 'samedi',
            7 => 'dimanche',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
            5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
            9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * Французская дата: первый день — «1er», прочие — числом («1er janvier 2024»,
     * «5 mars 2024»). Падеж на формат не влияет.
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        unset($case);

        $result = ($day === 1 ? '1er' : $day) . ' ' . $this->monthName($month);

        return $year === null ? $result : $result . ' ' . $year;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);
        $numberKey = $number->value;

        if (str_ends_with($lower, 'er')) {
            // Окончание «er» — ASCII (2 байта), поэтому byte-срез безопасен.
            $stem = substr($lower, 0, -2);

            return match ($tense) {
                Tense::Present => $stem . self::PRESENT_ER[$person->value][$numberKey],
                Tense::Past => $stem . self::IMPERFECT[$person->value][$numberKey],
                Tense::Future => $lower . self::FUTURE[$person->value][$numberKey],
            };
        }

        if (str_ends_with($lower, 'ir')) {
            // Окончание «ir» — ASCII (2 байта), поэтому byte-срез безопасен.
            $stem = substr($lower, 0, -2);

            return match ($tense) {
                Tense::Present => $stem . self::PRESENT_IR[$person->value][$numberKey],
                Tense::Past => $stem . 'iss' . self::IMPERFECT[$person->value][$numberKey],
                Tense::Future => $lower . self::FUTURE[$person->value][$numberKey],
            };
        }

        // Нерегулярные группы (-re и супплетивные) вне регулярной парадигмы.
        return $verb;
    }
}
