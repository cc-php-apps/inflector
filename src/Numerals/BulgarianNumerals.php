<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

use CloudCastle\Inflector\PluralRules;

/**
 * Числительные болгарского языка.
 *
 * Компоненты числа соединяются союзом «и» перед последним («сто двадесет и пет»,
 * «сто и пет»). Масштабы имеют форму one/other (хиляда/хиляди), перед ними единица
 * опускается. Единицы согласуются по роду: тысячи — женский (две хиляди), миллионы
 * и выше — мужской (два милиона). Дробь читается поразрядно после «запетая».
 *
 * @internal используется {@see \CloudCastle\Inflector\NumberConverter}
 */
final class BulgarianNumerals extends AbstractNumerals
{
    /** Единицы 1–2 мужского рода (для миллионов и выше). */
    private const MASCULINE = [1 => 'един', 2 => 'два'];

    /** Формы масштабов one/other по номеру триады. */
    private const SCALE_FORMS = [
        1 => ['хиляда', 'хиляди'],
        2 => ['милион', 'милиона'],
        3 => ['милиард', 'милиарда'],
        4 => ['трилион', 'трилиона'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function negativeWord(): string
    {
        return 'минус';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function units(): array
    {
        return [
            1 => 'едно', 2 => 'две', 3 => 'три', 4 => 'четири', 5 => 'пет',
            6 => 'шест', 7 => 'седем', 8 => 'осем', 9 => 'девет',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function teens(): array
    {
        return [
            10 => 'десет', 11 => 'единадесет', 12 => 'дванадесет', 13 => 'тринадесет',
            14 => 'четиринадесет', 15 => 'петнадесет', 16 => 'шестнадесет',
            17 => 'седемнадесет', 18 => 'осемнадесет', 19 => 'деветнадесет',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function tensWords(): array
    {
        return [
            2 => 'двадесет', 3 => 'тридесет', 4 => 'четиридесет', 5 => 'петдесет',
            6 => 'шестдесет', 7 => 'седемдесет', 8 => 'осемдесет', 9 => 'деветдесет',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function hundreds(): array
    {
        return [
            1 => 'сто', 2 => 'двеста', 3 => 'триста', 4 => 'четиристотин', 5 => 'петстотин',
            6 => 'шестстотин', 7 => 'седемстотин', 8 => 'осемстотин', 9 => 'деветстотин',
        ];
    }


    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function zero(): string
    {
        return 'нула';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pointWord(): string
    {
        return 'запетая';
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function groupBeforeScale(int $group, int $index): string
    {
        // Перед масштабом единица не произносится: «хиляда», «милион».
        if ($group === 1 && $index >= 1) {
            return '';
        }

        // Миллионы и выше — мужской род единиц (два милиона), тысячи — женский.
        return $this->buildGroup($group, $index >= 2);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleWord(int $index, int $groupValue): string
    {
        $forms = self::SCALE_FORMS[$index] ?? null;

        return $forms === null ? '' : $forms[PluralRules::index('bg', $groupValue)];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function scaleMultipliers(): array
    {
        $map = [];

        foreach (self::SCALE_FORMS as $index => $forms) {
            foreach ($forms as $form) {
                $map[$form] = 1000 ** $index;
            }
        }

        return $map;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function valueMap(): array
    {
        return parent::valueMap() + ['един' => 1, 'два' => 2];
    }

    /**
     * Собрать триаду с союзом «и» перед последним компонентом.
     *
     * @param int $value значение триады (0–999)
     * @param bool $masculine мужской род единиц
     *
     * @return string триада словами
     */
    private function buildGroup(int $value, bool $masculine): string
    {
        $components = [];
        $hundreds = intdiv($value, 100);
        $remainder = $value % 100;

        if (isset($this->hundreds()[$hundreds])) {
            $components[] = $this->hundreds()[$hundreds];
        }

        if (isset($this->teens()[$remainder])) {
            return $this->joinWithAnd([...$components, $this->teens()[$remainder]]);
        }

        $tens = $this->tensWords()[intdiv($remainder, 10)] ?? '';

        if ($tens !== '') {
            $components[] = $tens;
        }

        $units = $remainder % 10;

        if ($units > 0) {
            $components[] = $masculine && isset(self::MASCULINE[$units])
                ? self::MASCULINE[$units]
                : ($this->units()[$units] ?? '');
        }

        return $this->joinWithAnd($components);
    }

    /**
     * Соединить компоненты, поставив «и» перед последним.
     *
     * @param list<string> $components компоненты
     *
     * @return string соединённая строка
     */
    private function joinWithAnd(array $components): string
    {
        if (\count($components) <= 1) {
            return implode(' ', $components);
        }

        $last = array_pop($components);

        return implode(' ', $components) . ' и ' . $last;
    }
}
