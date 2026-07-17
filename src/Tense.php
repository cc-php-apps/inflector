<?php

declare(strict_types=1);

namespace CloudCastle\Inflector;

/**
 * Грамматические времена глагола.
 *
 * Спряжение выполняется по регулярным парадигмам соответствующего языка
 * (для английского дополнительно учитываются частотные нерегулярные глаголы).
 */
enum Tense: string
{
    /** Прошедшее время (Past Simple / Präteritum / Passé composé / Pretérito). */
    case Past = 'past';

    /** Настоящее время (Present Simple / Präsens / Présent / Presente). */
    case Present = 'present';

    /** Будущее время (Future Simple / Futur / Futuro). */
    case Future = 'future';
}
