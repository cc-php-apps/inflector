<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии испанского языка.
 *
 * Число существительных: гласный (включая ударные á/é/ó, напр. sofá → sofás) → +s,
 * -z → -ces, согласный или ударный í/ú → +es; слова на безударный -s
 * (lunes, análisis) не меняются.
 * Падежной морфологии существительных нет — склонение возвращает форму нужного
 * числа. Спряжение регулярных глаголов трёх групп (-ar/-er/-ir): presente,
 * pretérito indefinido, futuro simple.
 */
final class Spanish extends AbstractRules
{
    /**
     * Presente: [группа][лицо][число] → окончание.
     */
    private const PRESENT = [
        'ar' => [
            1 => ['singular' => 'o', 'plural' => 'amos'],
            2 => ['singular' => 'as', 'plural' => 'áis'],
            3 => ['singular' => 'a', 'plural' => 'an'],
        ],
        'er' => [
            1 => ['singular' => 'o', 'plural' => 'emos'],
            2 => ['singular' => 'es', 'plural' => 'éis'],
            3 => ['singular' => 'e', 'plural' => 'en'],
        ],
        'ir' => [
            1 => ['singular' => 'o', 'plural' => 'imos'],
            2 => ['singular' => 'es', 'plural' => 'ís'],
            3 => ['singular' => 'e', 'plural' => 'en'],
        ],
    ];

    /**
     * Pretérito indefinido: [группа][лицо][число] → окончание.
     */
    private const PAST = [
        'ar' => [
            1 => ['singular' => 'é', 'plural' => 'amos'],
            2 => ['singular' => 'aste', 'plural' => 'asteis'],
            3 => ['singular' => 'ó', 'plural' => 'aron'],
        ],
        'er' => [
            1 => ['singular' => 'í', 'plural' => 'imos'],
            2 => ['singular' => 'iste', 'plural' => 'isteis'],
            3 => ['singular' => 'ió', 'plural' => 'ieron'],
        ],
        'ir' => [
            1 => ['singular' => 'í', 'plural' => 'imos'],
            2 => ['singular' => 'iste', 'plural' => 'isteis'],
            3 => ['singular' => 'ió', 'plural' => 'ieron'],
        ],
    ];

    /**
     * Futuro simple: [лицо][число] → окончание к инфинитиву (одинаково для групп).
     */
    private const FUTURE = [
        1 => ['singular' => 'é', 'plural' => 'emos'],
        2 => ['singular' => 'ás', 'plural' => 'éis'],
        3 => ['singular' => 'á', 'plural' => 'án'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/z$/u' => 'ces',
            '/([íú])$/u' => '$1es',
            '/([aeiouáéó])$/u' => '$1s',
            '/(is)$/u' => '$1',
            '/$/' => 'es',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/ces$/u' => 'z',
            '/([íú])es$/u' => '$1',
            '/([dlrnj])es$/u' => '$1',
            '/([aeiouáéó])s$/u' => '$1',
            '/es$/u' => '',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'el' => 'los',
            'la' => 'las',
            'régimen' => 'regímenes',
            'carácter' => 'caracteres',
            'espécimen' => 'especímenes',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return [
            'dinero', 'agua', 'leche', 'arroz', 'tiempo', 'música', 'amor',
            'lunes', 'martes', 'análisis', 'crisis',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'lunes',
            2 => 'martes',
            3 => 'miércoles',
            4 => 'jueves',
            5 => 'viernes',
            6 => 'sábado',
            7 => 'domingo',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * Испанская дата с предлогами: «5 de marzo de 2024». Падеж на формат не влияет.
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        unset($case);

        $result = $day . ' de ' . $this->monthName($month);

        return $year === null ? $result : $result . ' de ' . $year;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);
        // Окончания -ar/-er/-ir — ASCII (2 байта), поэтому byte-срезы безопасны.
        $group = substr($lower, -2);

        // Регулярное спряжение поддерживается для инфинитивов на -ar/-er/-ir.
        if (!isset(self::PRESENT[$group])) {
            return $verb;
        }

        $stem = substr($lower, 0, -2);
        $numberKey = $number->value;

        return match ($tense) {
            Tense::Present => $stem . self::PRESENT[$group][$person->value][$numberKey],
            Tense::Past => $stem . self::PAST[$group][$person->value][$numberKey],
            Tense::Future => $lower . self::FUTURE[$person->value][$numberKey],
        };
    }
}
