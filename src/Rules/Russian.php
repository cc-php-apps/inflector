<?php

declare(strict_types=1);

namespace CloudCastle\Inflector\Rules;

use CloudCastle\Dictionary\Gender;
use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Person;
use CloudCastle\Inflector\PluralRules;
use CloudCastle\Inflector\Tense;

/**
 * Правила инфлексии русского языка.
 *
 * Число существительных: регулярные правила по окончаниям с учётом чередований
 * после шипящих и заднеязычных (г/к/х/ж/ч/ш/щ), нерегулярные пары
 * (человек → люди) и несклоняемые заимствования (кофе, метро). Склонение по
 * шести падежам обоих чисел выполняется по регулярным парадигмам
 * (1-е/2-е/3-е склонение, средний род); одушевлённость по умолчанию не
 * учитывается (винительный неодушевлённый), слова на «-ь» склоняются по
 * женскому 3-му склонению — ограничения регулярной морфологии без словаря.
 * Спряжение: прошедшее (-л/-ли), настоящее (1-е/2-е спряжение), будущее
 * (буду + инфинитив). Счётная форма: 1 товар / 2 товара / 5 товаров.
 */
final class Russian extends AbstractRules
{
    /**
     * Шипящие и заднеязычные, после которых пишется «и» вместо «ы».
     *
     * @var list<string>
     */
    private const HUSHING = ['г', 'к', 'х', 'ж', 'ч', 'ш', 'щ'];

    /**
     * Шипящие: после них используются твёрдые окончания (ам/ами/ах, ей).
     *
     * @var list<string>
     */
    private const SIBILANTS = ['ж', 'ч', 'ш', 'щ'];

    /**
     * Шипящие и «ц»: в творительном 1-го склонения дают «-ей» (кашей).
     *
     * @var list<string>
     */
    private const SIBILANTS_TS = ['ж', 'ч', 'ш', 'щ', 'ц'];

    /**
     * Согласные (без «й»): признак мужского рода на согласный в родительном мн.
     *
     * @var list<string>
     */
    private const CONSONANTS = [
        'б', 'в', 'г', 'д', 'з', 'к', 'л', 'м',
        'н', 'п', 'р', 'с', 'т', 'ф', 'х', 'ц',
        'ч', 'ш', 'щ', 'ж',
    ];

    /**
     * Существительные мужского рода на «-ь» (2-е склонение, без чередований):
     * родительный на «-я» (рубль → рубля), а не «-и» как у женского 3-го склонения.
     * Слова с беглой гласной (день → дня, огонь → огня) сюда не входят.
     *
     * Названия месяцев на «-ь» — мужского рода (февраль → февраля, а не «феврали»);
     * январь и месяцы на «-брь» распознаются суффиксами {@see MASCULINE_SOFT_SUFFIXES},
     * остальные (февраль, апрель, июнь, июль) перечислены явно, так как их окончания
     * «-аль/-ель/-нь/-ль» неоднозначны по роду (ср. женские сталь, ель, тень).
     *
     * @var list<string>
     */
    private const MASCULINE_SOFT = [
        'рубль', 'конь', 'зверь', 'гость', 'царь', 'гвоздь', 'дождь', 'медведь',
        'олень', 'лось', 'гусь', 'зять', 'тесть', 'лебедь', 'голубь', 'окунь',
        'журавль', 'словарь', 'календарь', 'секретарь', 'вратарь', 'токарь',
        'учитель', 'писатель', 'водитель', 'руководитель', 'преподаватель',
        'февраль', 'апрель', 'июнь', 'июль',
    ];

    /**
     * Суффиксы существительных мужского рода на «-ь» (учитель, словарь, пузырь,
     * сентябрь). Суффикс «-брь» покрывает месяцы сентябрь/октябрь/ноябрь/декабрь —
     * других существительных на «-брь» в русском нет, поэтому он однозначно мужской.
     *
     * @var list<string>
     */
    private const MASCULINE_SOFT_SUFFIXES = ['тель', 'арь', 'ырь', 'брь'];

    /**
     * Существительные мужского рода на «-а/-я» (папа, дядя): исключения к тому,
     * что окончание «-а/-я» обычно указывает на женский род.
     *
     * @var list<string>
     */
    private const MASCULINE_A = [
        'папа', 'дядя', 'дедушка', 'мужчина', 'юноша', 'староста', 'воевода', 'папенька',
    ];

    /**
     * Заднеязычные: определяют беглую гласную «о» (окно → окон).
     */
    private const VELARS = 'гкх';

    /**
     * Гласные: признак беглости перед «-ец». Если основа слова (без «-ец»)
     * содержит гласную у края (отец, боец, палец) — гласная беглая; кластер
     * согласных (мудрец, жрец) её удерживает.
     */
    private const VOWELS = 'аеёиоуыэюя';

    /**
     * Формы настоящего времени 1-го спряжения: [лицо][число] → окончание.
     */
    private const FIRST_CONJUGATION = [
        1 => ['singular' => 'ю', 'plural' => 'ем'],
        2 => ['singular' => 'ешь', 'plural' => 'ете'],
        3 => ['singular' => 'ет', 'plural' => 'ют'],
    ];

    /**
     * Формы настоящего времени 2-го спряжения (-ить): [лицо][число] → окончание.
     */
    private const SECOND_CONJUGATION = [
        1 => ['singular' => 'ю', 'plural' => 'им'],
        2 => ['singular' => 'ишь', 'plural' => 'ите'],
        3 => ['singular' => 'ит', 'plural' => 'ят'],
    ];

    /**
     * Формы глагола «быть» в будущем времени: [лицо][число].
     */
    private const FUTURE_TO_BE = [
        1 => ['singular' => 'буду', 'plural' => 'будем'],
        2 => ['singular' => 'будешь', 'plural' => 'будете'],
        3 => ['singular' => 'будет', 'plural' => 'будут'],
    ];

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function pluralRules(): array
    {
        return [
            '/([гкхжчшщ])а$/u' => '$1и',
            '/а$/u' => 'ы',
            '/я$/u' => 'и',
            '/ий$/u' => 'ии',
            '/й$/u' => 'и',
            '/ь$/u' => 'и',
            '/о$/u' => 'а',
            '/([цгкхжчшщ])е$/u' => '$1а',
            '/ие$/u' => 'ия',
            '/е$/u' => 'я',
            '/([гкхжчшщ])$/u' => '$1и',
            '/([бвдзлмнпрстфц])$/u' => '$1ы',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function singularRules(): array
    {
        return [
            '/ии$/u' => 'ия',
            '/ьи$/u' => 'ья',
            '/([гкх])и$/u' => '$1а',
            '/([жчшщ])и$/u' => '$1ь',
            '/ои$/u' => 'ой',
            '/и$/u' => 'ь',
            '/ы$/u' => '',
            '/([цгкхжчшщ])а$/u' => '$1е',
            '/а$/u' => 'о',
            '/я$/u' => 'е',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function irregular(): array
    {
        return [
            'человек' => 'люди',
            'ребёнок' => 'дети',
            'ребенок' => 'дети',
            'друг' => 'друзья',
            'брат' => 'братья',
            'стул' => 'стулья',
            'дерево' => 'деревья',
            'лист' => 'листья',
            'перо' => 'перья',
            'крыло' => 'крылья',
            'сын' => 'сыновья',
            'дом' => 'дома',
            'город' => 'города',
            'глаз' => 'глаза',
            'поезд' => 'поезда',
            'доктор' => 'доктора',
            'профессор' => 'профессора',
            'директор' => 'директора',
            'край' => 'края',
            'учитель' => 'учителя',
            'имя' => 'имена',
            'время' => 'времена',
            'мать' => 'матери',
            'дочь' => 'дочери',
            'ухо' => 'уши',
            'плечо' => 'плечи',
            'яблоко' => 'яблоки',
            'колено' => 'колени',
            'судно' => 'суда',
            'небо' => 'небеса',
            'чудо' => 'чудеса',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function uncountable(): array
    {
        // Несклоняемые заимствования: не изменяются ни по числу, ни по падежу.
        return [
            'кофе', 'пальто', 'метро', 'кино', 'такси', 'меню', 'шоссе',
            'пианино', 'кенгуру', 'какао', 'радио', 'жюри', 'бюро', 'депо',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function weekdayNames(): array
    {
        return [
            1 => 'понедельник',
            2 => 'вторник',
            3 => 'среда',
            4 => 'четверг',
            5 => 'пятница',
            6 => 'суббота',
            7 => 'воскресенье',
        ];
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    protected function monthNames(): array
    {
        return [
            1 => 'январь', 2 => 'февраль', 3 => 'март', 4 => 'апрель',
            5 => 'май', 6 => 'июнь', 7 => 'июль', 8 => 'август',
            9 => 'сентябрь', 10 => 'октябрь', 11 => 'ноябрь', 12 => 'декабрь',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * Русская дата склоняет название месяца и слово «год» по падежу: «5 марта
     * 2024 года» (родительный), «8 марту 2024 году» (дательный). День и год —
     * числами. Названия месяцев склоняются регулярными правилами (январь →
     * января по суффиксу «-арь», март → марта, май → мая).
     */
    #[\Override]
    public function formatDate(int $day, int $month, ?int $year, GrammaticalCase $case): string
    {
        $monthForm = $this->decline($this->monthName($month), $case, GrammaticalNumber::Singular);
        $result = $day . ' ' . $monthForm;

        return $year === null ? $result : $result . ' ' . $year . ' ' . $this->yearWord($case);
    }

    /**
     * Форма слова «год» в заданном падеже (для года в дате).
     *
     * @param GrammaticalCase $case падеж
     *
     * @return string «год» / «года» / «году» / «годом»
     */
    private function yearWord(GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => 'года',
            GrammaticalCase::Dative, GrammaticalCase::Prepositional => 'году',
            GrammaticalCase::Instrumental => 'годом',
            default => 'год',
        };
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function decline(string $word, GrammaticalCase $case, GrammaticalNumber $number): string
    {
        if ($word === '' || \in_array(mb_strtolower($word), $this->uncountable(), true)) {
            return $word;
        }

        return $number === GrammaticalNumber::Singular
            ? $this->declineSingular($word, $case)
            : $this->declinePlural($word, $case);
    }

    /**
     * {@inheritDoc}
     *
     * Продуктивная беглость перед «-ец» согласуется со склонением
     * (юнец → юнцы, как {@see declinePlural}); прочие слова — базовыми
     * правилами. Словарные формы (отец → отцы) применяет фасад раньше правил.
     */
    #[\Override]
    public function pluralize(string $word): string
    {
        if (str_ends_with($word, 'ец')) {
            $stem = $this->fleetingTsStem($word);

            if ($stem !== null) {
                return $this->preserveCase($word, $stem . 'ы');
            }
        }

        return parent::pluralize($word);
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function conjugate(string $verb, Tense $tense, Person $person, GrammaticalNumber $number): string
    {
        $lower = mb_strtolower($verb);

        // Регулярное спряжение поддерживается для инфинитивов на «-ть».
        if (!str_ends_with($lower, 'ть')) {
            return $verb;
        }

        $numberKey = $number->value;

        return match ($tense) {
            Tense::Future => self::FUTURE_TO_BE[$person->value][$numberKey] . ' ' . $lower,
            Tense::Past => $this->pastForm($lower, $number),
            Tense::Present => $this->presentForm($lower, $person, $numberKey),
        };
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function pluralizeByCount(string $word, int $count): string
    {
        // Единый источник правды о категории формы — PluralRules::index('ru').
        // 0 (one): 1, 21 — именительный единственного (21 товар);
        // 1 (few): 2–4, 22–24 — родительный единственного (2 товара);
        // 2 (many): 0, 5–20 — родительный множественного (5 товаров).
        return match (PluralRules::index('ru', $count)) {
            0 => $word,
            1 => $this->decline($word, GrammaticalCase::Genitive, GrammaticalNumber::Singular),
            default => $this->decline($word, GrammaticalCase::Genitive, GrammaticalNumber::Plural),
        };
    }

    /**
     * Просклонять слово в единственном числе по регулярной парадигме.
     */
    private function declineSingular(string $word, GrammaticalCase $case): string
    {
        // Именительный падеж (как и винительный неодушевлённых парадигм) попадает
        // в default-ветку соответствующего склонения и возвращает исходную форму.
        $last = mb_substr($word, -1);
        $base = mb_substr($word, 0, -1);

        // match(true) не помечается line-coverage Xdebug исполненным —
        // ветвление по окончанию оформлено match'ем по самому символу.
        return match ($last) {
            'а' => $this->declineFirstHard($word, $base, $case),
            'я' => str_ends_with($word, 'мя')
                ? $this->declineNeuterMya($word, $case)
                : $this->declineFirstSoft($word, $base, $case),
            'о' => $this->declineNeuterHard($word, $base, $case),
            'е' => $this->declineNeuterSoft($word, $base, $case),
            'ь' => $this->isMasculineSoft($word)
                ? $this->declineMasculineSoft($word, $base, $case)
                : $this->declineThird($word, $base, $case),
            'й' => $this->declineSecondSoft($word, $base, $case),
            default => $this->declineSecondHardOrFleeting($word, $case),
        };
    }

    /**
     * 2-е склонение твёрдое; при продуктивном беглом «-ец» — с выпадением
     * гласной (отец → отца, боец → бойца, палец → пальца). Точные формы
     * частотных и безударных слов (палец → па́льцем, немец → не́мцев) берутся
     * из словаря раньше правил; здесь — регулярный продуктивный хвост, для
     * которого творительный и родительный мн. приняты ударными (-цо́м/-цо́в).
     *
     * Дешёвый байтовый {@see str_ends_with} отсекает не-«ец» основы (стол,
     * товар) без приведения регистра — приведение выполняет {@see fleetingTsStem}
     * только для слов на «-ец».
     */
    private function declineSecondHardOrFleeting(string $word, GrammaticalCase $case): string
    {
        $stem = str_ends_with($word, 'ец') ? $this->fleetingTsStem($word) : null;

        return $stem === null
            ? $this->declineSecondHard($word, $case)
            : $this->preserveCase($word, $this->fleetingTsSingular($stem, $case, $word));
    }

    /**
     * 2-е склонение, твёрдый вариант (стол): Р стола, Д столу, Т столом, П столе.
     */
    private function declineSecondHard(string $word, GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => $word . 'а',
            GrammaticalCase::Dative => $word . 'у',
            GrammaticalCase::Instrumental => $word . 'ом',
            GrammaticalCase::Prepositional => $word . 'е',
            default => $word,
        };
    }

    /**
     * 2-е склонение, мягкий вариант на «-й» (герой): Р героя, Т героем.
     */
    private function declineSecondSoft(string $word, string $base, GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => $base . 'я',
            GrammaticalCase::Dative => $base . 'ю',
            GrammaticalCase::Instrumental => $base . 'ем',
            GrammaticalCase::Prepositional => $base . 'е',
            default => $word,
        };
    }

    /**
     * 1-е склонение, твёрдый вариант (мама): Р мамы, В маму, Т мамой.
     *
     * После шипящих и заднеязычных в родительном пишется «и» (книга → книги),
     * в творительном после шипящих и «ц» — «ей» (каша → кашей).
     */
    private function declineFirstHard(string $word, string $base, GrammaticalCase $case): string
    {
        $beforeHushing = $this->endsWithAny($base, self::HUSHING);
        $softInstrumental = $this->endsWithAny($base, self::SIBILANTS_TS);

        return match ($case) {
            GrammaticalCase::Genitive => $base . ($beforeHushing ? 'и' : 'ы'),
            GrammaticalCase::Dative, GrammaticalCase::Prepositional => $base . 'е',
            GrammaticalCase::Accusative => $base . 'у',
            GrammaticalCase::Instrumental => $base . ($softInstrumental ? 'ей' : 'ой'),
            default => $word,
        };
    }

    /**
     * 1-е склонение, мягкий вариант (няня, линия): Р няни, Д няне / линии.
     */
    private function declineFirstSoft(string $word, string $base, GrammaticalCase $case): string
    {
        $onIja = str_ends_with($word, 'ия');

        return match ($case) {
            GrammaticalCase::Genitive => $base . 'и',
            GrammaticalCase::Dative, GrammaticalCase::Prepositional => $onIja ? $base . 'и' : $base . 'е',
            GrammaticalCase::Accusative => $base . 'ю',
            GrammaticalCase::Instrumental => $base . 'ей',
            default => $word,
        };
    }

    /**
     * Средний род, твёрдый вариант (окно): Р окна, Д окну, Т окном, П окне.
     */
    private function declineNeuterHard(string $word, string $base, GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => $base . 'а',
            GrammaticalCase::Dative => $base . 'у',
            GrammaticalCase::Instrumental => $base . 'ом',
            GrammaticalCase::Prepositional => $base . 'е',
            default => $word,
        };
    }

    /**
     * Средний род, мягкий вариант (море, здание): Р моря, П море / здании.
     */
    private function declineNeuterSoft(string $word, string $base, GrammaticalCase $case): string
    {
        $onIje = str_ends_with($word, 'ие');

        return match ($case) {
            GrammaticalCase::Genitive => $base . 'я',
            GrammaticalCase::Dative => $base . 'ю',
            GrammaticalCase::Instrumental => $base . 'ем',
            GrammaticalCase::Prepositional => $onIje ? $base . 'и' : $word,
            default => $word,
        };
    }

    /**
     * Разносклоняемые существительные среднего рода на «-мя» (время, знамя, семя):
     * во всех косвенных падежах единственного числа основа наращивается суффиксом
     * «-ен-» (знамя → знамени, творительный знаменем). Именительный и винительный —
     * исходная форма. Точные формы частотных слов (время, имя) берутся из словаря
     * раньше правил; здесь покрываются остальные слова закрытого класса.
     */
    private function declineNeuterMya(string $word, GrammaticalCase $case): string
    {
        $stem = mb_substr($word, 0, -1);

        return match ($case) {
            GrammaticalCase::Genitive,
            GrammaticalCase::Dative,
            GrammaticalCase::Prepositional => $stem . 'ени',
            GrammaticalCase::Instrumental => $stem . 'енем',
            default => $word,
        };
    }

    /**
     * 3-е склонение (ночь): Р/Д/П ночи, Т ночью.
     */
    private function declineThird(string $word, string $base, GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive,
            GrammaticalCase::Dative,
            GrammaticalCase::Prepositional => $base . 'и',
            GrammaticalCase::Instrumental => $base . 'ью',
            default => $word,
        };
    }

    /**
     * 2-е склонение, мягкий вариант на «-ь» мужского рода (рубль): Р рубля,
     * Д рублю, Т рублем, П рубле. Именительный/винительный — исходная форма.
     */
    private function declineMasculineSoft(string $word, string $base, GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => $base . 'я',
            GrammaticalCase::Dative => $base . 'ю',
            GrammaticalCase::Instrumental => $base . 'ем',
            GrammaticalCase::Prepositional => $base . 'е',
            default => $word,
        };
    }

    /**
     * Мужское ли существительное на «-ь» (по списку и продуктивным суффиксам).
     *
     * @param string $word проверяемое слово
     *
     * @return bool true, если слово мужского рода на «-ь»
     */
    private function isMasculineSoft(string $word): bool
    {
        $lower = mb_strtolower($word);

        if (\in_array($lower, self::MASCULINE_SOFT, true)) {
            return true;
        }

        foreach (self::MASCULINE_SOFT_SUFFIXES as $suffix) {
            if (str_ends_with($lower, $suffix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function detectGender(string $word): ?Gender
    {
        if ($word === '') {
            return null;
        }

        $lower = mb_strtolower($word);

        // Существительные на «-мя» — среднего рода (имя, время, знамя).
        if (str_ends_with($lower, 'мя')) {
            return Gender::Neuter;
        }

        if (\in_array($lower, self::MASCULINE_A, true)) {
            return Gender::Masculine;
        }

        // Согласный или «-й» (default) — мужской род (стол, герой).
        return match (mb_substr($lower, -1)) {
            'а', 'я' => Gender::Feminine,
            'о', 'е', 'ё' => Gender::Neuter,
            'ь' => $this->isMasculineSoft($word) ? Gender::Masculine : Gender::Feminine,
            default => Gender::Masculine,
        };
    }

    /**
     * Просклонять слово во множественном числе (от формы именительного мн. ч.).
     */
    private function declinePlural(string $word, GrammaticalCase $case): string
    {
        if (str_ends_with($word, 'ец')) {
            $stem = $this->fleetingTsStem($word);

            if ($stem !== null) {
                return $this->preserveCase($word, $this->fleetingTsPlural($stem, $case));
            }
        }

        $plural = $this->pluralize($word);

        if ($case === GrammaticalCase::Nominative || $case === GrammaticalCase::Accusative) {
            return $plural;
        }

        $last = mb_substr($word, -1);
        $pluralBase = mb_substr($plural, 0, -1);
        $soft = \in_array($last, ['я', 'е', 'ь', 'й'], true);

        if ($case === GrammaticalCase::Genitive) {
            return $this->genitivePlural($word, $pluralBase, $last);
        }

        // После шипящих пишутся твёрдые окончания: ночь → ночам, ножи → ножам.
        $afterHushing = $this->endsWithAny($pluralBase, self::SIBILANTS);
        $useSoft = $soft && !$afterHushing;

        return match ($case) {
            GrammaticalCase::Dative => $pluralBase . ($useSoft ? 'ям' : 'ам'),
            GrammaticalCase::Instrumental => $pluralBase . ($useSoft ? 'ями' : 'ами'),
            default => $pluralBase . ($useSoft ? 'ях' : 'ах'),
        };
    }

    /**
     * Родительный падеж множественного числа.
     *
     * Мужской род: -ов (столов) / -ев (героев) / -ей (ножей, коней);
     * женский на «-а»: нулевое окончание с беглой гласной (сумка → сумок);
     * средний на «-о»: нулевое окончание (окно → окон); мягкие основы: -ей.
     */
    private function genitivePlural(string $word, string $pluralBase, string $last): string
    {
        // Мужской род на согласный или «-й».
        if ($this->endsWithAny($word, self::CONSONANTS)) {
            return \in_array($last, self::SIBILANTS, true) ? $word . 'ей' : $word . 'ов';
        }

        if ($last === 'й') {
            return mb_substr($word, 0, -1) . 'ев';
        }

        if ($last === 'ь') {
            return mb_substr($word, 0, -1) . 'ей';
        }

        if ($last === 'я' || ($last === 'е' && !str_ends_with($word, 'ие'))) {
            return str_ends_with($word, 'ия')
                ? mb_substr($word, 0, -1) . 'й'
                : mb_substr($word, 0, -1) . 'ей';
        }

        if (str_ends_with($word, 'ие')) {
            return mb_substr($word, 0, -1) . 'й';
        }

        // Женский на «-а» и средний на «-о»: нулевое окончание + беглая гласная.
        return $this->insertFleetingVowel($pluralBase);
    }

    /**
     * Вставить беглую гласную в основу с двумя конечными согласными:
     * окн → окон, сумк → сумок, кресл → кресел.
     */
    private function insertFleetingVowel(string $base): string
    {
        if (preg_match('/([бвгджзклмнпрстфхцчшщ])([кнлрм])$/u', $base, $matches) !== 1) {
            return $base;
        }

        $vowel = $matches[2] === 'к' || str_contains(self::VELARS, $matches[1]) ? 'о' : 'е';

        return mb_substr($base, 0, -1) . $vowel . mb_substr($base, -1);
    }

    /**
     * Прошедшее время: работать → работал / работали.
     *
     * Род в единственном числе принимается мужским (без словаря род субъекта
     * неизвестен); лицо на форму прошедшего времени не влияет.
     */
    private function pastForm(string $verb, GrammaticalNumber $number): string
    {
        $stem = mb_substr($verb, 0, -2);

        return $stem . ($number === GrammaticalNumber::Plural ? 'ли' : 'л');
    }

    /**
     * Настоящее время: 2-е спряжение для «-ить», 1-е для остальных.
     */
    private function presentForm(string $verb, Person $person, string $numberKey): string
    {
        if (str_ends_with($verb, 'ить')) {
            return mb_substr($verb, 0, -3) . self::SECOND_CONJUGATION[$person->value][$numberKey];
        }

        return mb_substr($verb, 0, -2) . self::FIRST_CONJUGATION[$person->value][$numberKey];
    }

    /**
     * Беглая основа существительного на «-ец» либо null, если беглости нет.
     *
     * Отсекается «-ец»; беглость признаётся, если у края основы стоит гласная:
     * конечная гласная (боец → «бойц», вставка «й») или один согласный с
     * гласной перед ним (отец → «отц», палец → «пальц» со смягчением «л»).
     * Конечный кластер согласных удерживает гласную (мудрец, жрец → null),
     * и слово склоняется как обычное 2-е склонение (мудреца, жреца).
     *
     * Вызывается только для слов, оканчивающихся на «-ец» (проверку выполняет
     * вызывающий байтовым {@see str_ends_with}); здесь основа приводится к
     * нижнему регистру для анализа гласных.
     *
     * @param string $word существительное на «-ец» в именительном падеже
     *
     * @return string|null беглая основа, оканчивающаяся на «ц», либо null
     */
    private function fleetingTsStem(string $word): ?string
    {
        $core = mb_substr(mb_strtolower($word), 0, -2);

        if ($core === '') {
            return null;
        }

        // Гласная в конце основы → вставка «й» (боец → бойц).
        if (preg_match('/[' . self::VOWELS . ']$/u', $core) === 1) {
            return $core . 'йц';
        }

        // Один согласный с гласной перед ним → беглость (отец, палец);
        // конечный кластер согласных её удерживает (мудрец, жрец).
        if (preg_match('/[' . self::VOWELS . '].$/u', $core) !== 1) {
            return null;
        }

        // После «л» гласная выпадает со смягчением (палец → пальц).
        return str_ends_with($core, 'л')
            ? mb_substr($core, 0, -1) . 'льц'
            : $core . 'ц';
    }

    /**
     * Падеж единственного числа от беглой основы на «ц» (отц → отца, отцу…).
     * Творительный принят ударным «-ом» (продуктивный хвост); именительный и
     * винительный — исходное слово (одушевлённость правилам без словаря неизвестна).
     */
    private function fleetingTsSingular(string $stem, GrammaticalCase $case, string $word): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => $stem . 'а',
            GrammaticalCase::Dative => $stem . 'у',
            GrammaticalCase::Instrumental => $stem . 'ом',
            GrammaticalCase::Prepositional => $stem . 'е',
            default => $word,
        };
    }

    /**
     * Падеж множественного числа от беглой основы на «ц» (отц → отцы, отцов…).
     * Родительный принят ударным «-ов»; именительный и винительный — «-ы».
     */
    private function fleetingTsPlural(string $stem, GrammaticalCase $case): string
    {
        return match ($case) {
            GrammaticalCase::Genitive => $stem . 'ов',
            GrammaticalCase::Dative => $stem . 'ам',
            GrammaticalCase::Instrumental => $stem . 'ами',
            GrammaticalCase::Prepositional => $stem . 'ах',
            default => $stem . 'ы',
        };
    }

    /**
     * Оканчивается ли слово на один из символов набора.
     *
     * Последний символ извлекается посимвольно ({@see mb_substr}) и сравнивается
     * строго — это корректно для кириллицы (байтовый срез дал бы неполный символ,
     * не совпадающий ни с одним элементом набора) и работает за один проход.
     *
     * @param string $word проверяемое слово
     * @param list<string> $chars символы (полные, возможно многобайтовые)
     *
     * @return bool `true`, если слово оканчивается на любой из символов
     */
    private function endsWithAny(string $word, array $chars): bool
    {
        return \in_array(mb_substr($word, -1), $chars, true);
    }
}
