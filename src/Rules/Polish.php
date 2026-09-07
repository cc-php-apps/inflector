<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\PluralRules;
use CloudCastle\Inflector\Tense;
use InvalidArgumentException;

/**
 * Правила инфлексии польского языка.
 *
 * Число существительных: регулярные эвристики по окончанию (-ka/-ga → -ki/-gi,
 * -a → -y, -o/-e → -a, согласный → -y) и словарь частотных форм (człowiek →
 * ludzie, dziecko → dzieci). Счётная форма — три категории one/few/many: few —
 * именительный множественного (2 koty), many — родительный множественного
 * (5 kotów). Родительный множественного образуется эвристикой (согласный → -ów,
 * -a/-o/-e → нулевое окончание) — честное приближение без полной падежной
 * парадигмы. Спряжение реализовано для I группы (инфинитив на «-ać»): Present по
 * лицам и числам, Future (będę + инфинитив), Past (мужской род «-ał»).
 */
final class Polish extends AbstractRules
{
    /**
     * Вспомогательный глагол будущего времени: [лицо][число].
     */
    private const FUTURE_AUX = [
        1 => ['singular' => 'będę', 'plural' => 'będziemy'],
        2 => ['singular' => 'będziesz', 'plural' => 'będziecie'],
        3 => ['singular' => 'będzie', 'plural' => 'będą'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/ka$/u' => 'ki',
            '/ga$/u' => 'gi',
            '/a$/u' => 'y',
            '/[oe]$/u' => 'a',
            '/$/' => 'y',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/ki$/u' => 'ka',
            '/gi$/u' => 'ga',
            '/a$/u' => 'o',
            '/y$/u' => '',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'człowiek' => 'ludzie',
            'dziecko' => 'dzieci',
            'ręka' => 'ręce',
            'oko' => 'oczy',
            'ucho' => 'uszy',
            'pies' => 'psy',
            'brat' => 'bracia',
            'tydzień' => 'tygodnie',
            'przyjaciel' => 'przyjaciele',
            'rok' => 'lata',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        return ['mleko', 'ryż', 'cukier', 'sól', 'złoto', 'miłość', 'powietrze', 'muzyka'];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'poniedziałek',
            2 => 'wtorek',
            3 => 'środa',
            4 => 'czwartek',
            5 => 'piątek',
            6 => 'sobota',
            7 => 'niedziela',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * Польские даты используют родительный падеж месяца («5 marca», «1 stycznia»),
     * поэтому названия приводятся сразу в родительном — базовый {@see formatDate}
     * подставляет их без изменений.
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'styczeń', 2 => 'luty', 3 => 'marzec', 4 => 'kwiecień',
            5 => 'maj', 6 => 'czerwiec', 7 => 'lipiec', 8 => 'sierpień',
            9 => 'wrzesień', 10 => 'październik', 11 => 'listopad', 12 => 'grudzień',
        ];
    }

    /**
     * Польская дата ставит месяц в родительный падеж: «5 marca 2024».
     *
     * Именительные названия из {@see self::monthNames()} для этого не годятся,
     * поэтому форма даты берётся из отдельной таблицы.
     *
     * {@inheritDoc}
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        unset($case);

        $genitive = [
            1 => 'stycznia', 2 => 'lutego', 3 => 'marca', 4 => 'kwietnia',
            5 => 'maja', 6 => 'czerwca', 7 => 'lipca', 8 => 'sierpnia',
            9 => 'września', 10 => 'października', 11 => 'listopada', 12 => 'grudnia',
        ];

        $name = $genitive[$month]
            ?? throw new InvalidArgumentException(\sprintf('Недопустимый номер месяца: %d.', $month));
        $result = $day . ' ' . $name;

        return $year === null ? $result : $result . ' ' . $year;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function pluralizeByCount(string $word, int $count): string
    {
        return match (PluralRules::index('pl', $count)) {
            0 => $word,
            1 => $this->pluralize($word),
            default => $this->genitivePlural($word),
        };
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);

        // Регулярно спрягается I группа — инфинитив на «-ać» (czytać, pisać).
        if (!str_ends_with($lower, 'ać')) {
            return $verb;
        }

        $stem = mb_substr($lower, 0, -2);
        $numberKey = $number->value;

        return match ($tense) {
            Tense::Future => self::FUTURE_AUX[$person->value][$numberKey] . ' ' . $lower,
            Tense::Past => $this->pastForm($stem, $person, $number),
            Tense::Present => $this->presentForm($stem, $person, $number),
        };
    }

    /**
     * Родительный множественного (счётная форма «5 …»).
     *
     * Эвристика: слова на -a/-o/-e теряют окончание (kobieta → kobiet), слова на
     * согласный получают -ów (kot → kotów). Честное приближение — полная падежная
     * парадигма польского выходит за рамки регулярных правил.
     *
     * @param string $word слово в именительном единственного
     *
     * @return string приближённая форма родительного множественного
     */
    private function genitivePlural(string $word): string
    {
        if ($word === '') {
            return '';
        }

        $lower = mb_strtolower($word);
        $last = substr($lower, -1);

        // Гласные a/o/e — односимвольные ASCII; в UTF-8 последний байт
        // многобайтовой буквы не совпадёт с ними, поэтому byte-срез безопасен.
        if (\in_array($last, ['a', 'o', 'e'], true)) {
            return $this->preserveCase($word, substr($lower, 0, -1));
        }

        return $this->preserveCase($word, $lower . 'ów');
    }

    /**
     * Форма настоящего времени I группы по лицу и числу.
     *
     * @param string $stem основа (инфинитив без «-ać»)
     * @param Person $person лицо
     * @param GrammaticalNumber $number число
     *
     * @return string спрягаемая форма
     */
    private function presentForm(string $stem, Person $person, GrammaticalNumber $number): string
    {
        if ($number === GrammaticalNumber::Plural) {
            return match ($person) {
                Person::First => $stem . 'amy',
                Person::Second => $stem . 'acie',
                Person::Third => $stem . 'ają',
            };
        }

        return match ($person) {
            Person::First => $stem . 'am',
            Person::Second => $stem . 'asz',
            Person::Third => $stem . 'a',
        };
    }

    /**
     * Форма прошедшего времени I группы (мужской род) по лицу и числу.
     *
     * @param string $stem основа (инфинитив без «-ać»)
     * @param Person $person лицо
     * @param GrammaticalNumber $number число
     *
     * @return string спрягаемая форма
     */
    private function pastForm(string $stem, Person $person, GrammaticalNumber $number): string
    {
        if ($number === GrammaticalNumber::Plural) {
            return match ($person) {
                Person::First => $stem . 'aliśmy',
                Person::Second => $stem . 'aliście',
                Person::Third => $stem . 'ali',
            };
        }

        return match ($person) {
            Person::First => $stem . 'ałem',
            Person::Second => $stem . 'ałeś',
            Person::Third => $stem . 'ał',
        };
    }
}
