<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Contract;

/**
 * Контракт числительных одного языка: число ↔ слова в обе стороны.
 *
 * Реализация оперирует каноническими строками цифр (без знака), а согласование
 * рода/падежа/разрядов инкапсулирует внутри.
 */
interface NumeralsInterface
{
    /**
     * Записать неотрицательное целое число словами.
     *
     * @param string $digits строка цифр
     *
     * @return string число словами
     */
    public function integer(string $digits): string;

    /**
     * Записать десятичную дробь словами.
     *
     * @param string $integerDigits цифры целой части
     * @param string $fractionDigits цифры дробной части
     *
     * @return string дробь словами
     */
    public function fraction(string $integerDigits, string $fractionDigits): string;

    /**
     * Разобрать число, записанное словами, в каноническую строку.
     *
     * @param string $words число словами
     *
     * @return string каноническая строка числа (со знаком, при дроби — с точкой)
     */
    public function parse(string $words): string;

    /**
     * Слово отрицания для записи отрицательных чисел («минус»/«minus»).
     *
     * @return string слово отрицания
     */
    public function negativeWord(): string;
}
