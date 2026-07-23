<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Numerals;

/**
 * Разбиение списка токенов по слову-разделителю (для отделения целой части
 * числа от дробной при разборе). Обход без арифметики индексов делает границу
 * наблюдаемой в тестах: подмена условия или флага сразу ломает разбиение.
 *
 * @internal используется числительными пакета
 */
trait TokenPartitioning
{
    /**
     * Разделить токены на части до и после первого вхождения разделителя.
     * Сам разделитель отбрасывается; если он отсутствует — вторая часть пуста.
     *
     * @param list<string> $tokens токены
     * @param string $delimiter слово-разделитель
     *
     * @return array{list<string>, list<string>} [до разделителя, после разделителя]
     */
    private function partitionAtToken(array $tokens, string $delimiter): array
    {
        $before = [];
        $after = [];
        $seen = false;

        foreach ($tokens as $token) {
            if ($token === $delimiter) {
                $seen = true;

                continue;
            }

            if ($seen) {
                $after[] = $token;

                continue;
            }

            $before[] = $token;
        }

        return [$before, $after];
    }
}
