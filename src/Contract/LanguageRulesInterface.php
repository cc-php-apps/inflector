<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Contract;

use CloudCastle\Dictionary\Gender;
use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\Tense;

/**
 * Контракт правил инфлексии одного языка.
 *
 * Каждый язык реализует образование числа существительных, склонение по падежам,
 * спряжение глаголов по временам и счётную форму. Там, где грамматическая
 * категория в языке отсутствует (например, падежи существительных в английском,
 * французском и испанском), реализация возвращает исходную форму слова —
 * поведение безопасно и предсказуемо.
 */
interface LanguageRulesInterface
{
    /**
     * Множественное число слова.
     *
     * @param string $word слово в единственном числе
     *
     * @return string слово во множественном числе
     */
    public function pluralize(string $word): string;

    /**
     * Единственное число слова.
     *
     * @param string $word слово во множественном числе
     *
     * @return string слово в единственном числе
     */
    public function singularize(string $word): string;

    /**
     * Просклонять слово по падежу и числу.
     *
     * @param string $word слово в именительном падеже единственного числа
     * @param GrammaticalCase $case целевой падеж
     * @param GrammaticalNumber $number грамматическое число
     *
     * @return string форма слова в заданном падеже и числе
     */
    public function decline(string $word, GrammaticalCase $case, GrammaticalNumber $number): string;

    /**
     * Проспрягать глагол по времени, лицу и числу.
     *
     * @param string $verb глагол в начальной форме (инфинитив)
     * @param Tense $tense грамматическое время
     * @param Person $person грамматическое лицо
     * @param GrammaticalNumber $number грамматическое число
     *
     * @return string форма глагола в заданном времени, лице и числе
     */
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string;

    /**
     * Счётная форма слова при числительном.
     *
     * Для русского различает три формы (1 товар, 2 товара, 5 товаров);
     * для остальных языков — единственное либо множественное число.
     *
     * @param string $word слово в единственном числе
     * @param int $count количество
     *
     * @return string согласованная с числительным форма слова
     */
    public function pluralizeByCount(string $word, int $count): string;

    /**
     * Определить грамматический род существительного по правилам языка.
     *
     * Языки с продуктивной родовой морфологией (русский) реализуют эвристику
     * по окончанию; остальные возвращают null (род не определяется правилами).
     *
     * @param string $word существительное в именительном падеже
     *
     * @return Gender|null род либо null, если правило не применимо
     */
    public function detectGender(string $word): ?Gender;
}
