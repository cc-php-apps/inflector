<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

use CloudCastle\Dictionary\Dictionary;
use CloudCastle\Dictionary\Exception\UnknownDictionaryException;
use CloudCastle\Dictionary\Gender;
use CloudCastle\Dictionary\WordClass;

/**
 * Словарный слой поверх правил: точные формы из cloudcastle/dictionary.
 *
 * Инфлектор сначала спрашивает словарь (нерегулярная лексика со словарной
 * точностью) и лишь затем применяет правила языка. Словари загружаются
 * лениво и кэшируются пакетом словарей на процесс.
 *
 * @internal деталь реализации {@see Inflector}
 */
final class Lexicon
{
    /**
     * Ключи падежей словаря по enum падежа инфлектора.
     */
    private const CASE_KEYS = [
        'nominative' => 'nom',
        'genitive' => 'gen',
        'dative' => 'dat',
        'accusative' => 'acc',
        'instrumental' => 'ins',
        'prepositional' => 'prep',
    ];

    /**
     * Падежная форма слова из словаря либо null (слово регулярное).
     *
     * @param Language $language язык словаря
     * @param string $word слово в начальной форме
     * @param GrammaticalCase $case падеж
     * @param GrammaticalNumber $number число (единственное или множественное)
     *
     * @return string|null форма из словаря либо null, если слово регулярное
     */
    public static function caseForm(
        Language $language,
        string $word,
        GrammaticalCase $case,
        GrammaticalNumber $number,
    ): ?string {
        $key = self::CASE_KEYS[$case->value]
            . ':' . ($number === GrammaticalNumber::Plural ? 'pl' : 'sg');

        return self::lookup($language, WordClass::Noun)?->formOf($word, $key);
    }

    /**
     * Множественное число из словаря либо null.
     *
     * @param Language $language язык словаря
     * @param string $word слово в начальной форме
     *
     * @return string|null форма множественного числа либо null
     */
    public static function pluralForm(Language $language, string $word): ?string
    {
        return self::lookup($language, WordClass::Noun)?->formOf($word, 'nom:pl');
    }

    /**
     * Единственное число из словаря либо null.
     *
     * @param Language $language язык словаря
     * @param string $word слово во множественном числе
     *
     * @return string|null форма единственного числа либо null
     */
    public static function singularForm(Language $language, string $word): ?string
    {
        return self::lookup($language, WordClass::Noun)?->formOf($word, 'nom:sg');
    }

    /**
     * Счётная форма при числительных ≥ 5 из словаря либо null.
     *
     * Ключ `cnt` (особые счётные формы: «пять человек») приоритетнее
     * родительного множественного.
     *
     * @param Language $language язык словаря
     * @param string $word слово в начальной форме
     *
     * @return string|null счётная форма либо null
     */
    public static function countForm(Language $language, string $word): ?string
    {
        $nouns = self::lookup($language, WordClass::Noun);

        return $nouns?->formOf($word, 'cnt') ?? $nouns?->formOf($word, 'gen:pl');
    }

    /**
     * Род существительного из словаря либо null.
     *
     * @param Language $language язык словаря
     * @param string $word слово в любой словоформе
     *
     * @return Gender|null род слова либо null, если слова нет в словаре
     */
    public static function nounGender(Language $language, string $word): ?Gender
    {
        return self::lookup($language, WordClass::Noun)?->find($word)?->gender;
    }

    /**
     * Пол по личному имени (в любой словоформе) либо null.
     *
     * @param Language $language язык словаря
     * @param string $name личное имя в любой словоформе
     *
     * @return Gender|null пол по имени либо null, если имени нет в словаре
     */
    public static function nameGender(Language $language, string $name): ?Gender
    {
        return self::lookup($language, WordClass::GivenName)?->find($name)?->gender;
    }

    /**
     * Падежная форма личного имени из словаря либо null.
     *
     * @param Language $language язык словаря
     * @param string $name личное имя (в любой словоформе)
     * @param GrammaticalCase $case падеж
     *
     * @return string|null форма имени в указанном падеже либо null
     */
    public static function nameCaseForm(Language $language, string $name, GrammaticalCase $case): ?string
    {
        $names = self::lookup($language, WordClass::GivenName);

        if (!$names instanceof Dictionary) {
            return null;
        }

        $lemma = $names->find($name)?->lemma;

        if ($lemma === null) {
            return null;
        }

        return $names->formOf($lemma, self::CASE_KEYS[$case->value] . ':sg');
    }

    /**
     * Форма глагола из словаря либо null (глагол регулярный).
     *
     * Прошедшее время русского выбирается по роду («шёл/шла/шло»);
     * прочие времена — по лицу и числу.
     *
     * @param Language $language язык словаря
     * @param string $verb глагол в инфинитиве
     * @param Tense $tense время
     * @param Person $person лицо
     * @param GrammaticalNumber $number число (единственное или множественное)
     * @param Gender|null $gender род (для прошедшего времени) либо null
     *
     * @return string|null форма глагола либо null, если глагол регулярный или словаря нет
     */
    public static function verbForm(
        Language $language,
        string $verb,
        Tense $tense,
        Person $person,
        GrammaticalNumber $number,
        ?Gender $gender = null,
    ): ?string {
        // Словарь глаголов есть не для каждого языка (напр. pl/bg/ro): при его
        // отсутствии возвращаем null — спряжение выполнят правила языка.
        $verbs = self::lookup($language, WordClass::Verb);

        if (!$verbs instanceof Dictionary) {
            return null;
        }

        $isPlural = $number === GrammaticalNumber::Plural;

        if ($tense === Tense::Past) {
            return self::pastVerbForm($verbs, $language, $verb, $person, $isPlural, $gender);
        }

        $prefix = $tense === Tense::Future ? 'fut' : 'pres';
        $personNumber = $person->value . ($isPlural ? 'pl' : 'sg');

        return $verbs->formOf($verb, $prefix . ':' . $personNumber);
    }

    /**
     * Форма прошедшего времени: русское — по роду, прочие — по числу/лицу.
     */
    private static function pastVerbForm(
        Dictionary $verbs,
        Language $language,
        string $verb,
        Person $person,
        bool $isPlural,
        ?Gender $gender,
    ): ?string {
        if ($language === Language::Russian) {
            $suffix = $isPlural ? 'pl' : match ($gender) {
                Gender::Feminine => 'f',
                Gender::Neuter => 'n',
                default => 'm',
            };

            return $verbs->formOf($verb, 'past:' . $suffix);
        }

        // «you were»: множественная форма прошедшего и для 2-го лица
        if ($isPlural || $person === Person::Second) {
            return $verbs->formOf($verb, 'past:pl') ?? $verbs->formOf($verb, 'past');
        }

        return $verbs->formOf($verb, 'past');
    }

    /**
     * Словарь языка и класса либо null, если такого нет в поставке.
     */
    private static function lookup(Language $language, WordClass $class): ?Dictionary
    {
        try {
            return Dictionary::load($language->value, $class);
        } catch (UnknownDictionaryException) {
            return null;
        }
    }
}
