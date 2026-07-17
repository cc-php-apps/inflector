<?php

declare(strict_types=1);

/**
 * Fuzz-таргет мультиязычного инфлектора (формат nikic/php-fuzzer).
 *
 * Прогоняет случайный ввод через число, склонение, спряжение, счётную форму,
 * транслитерацию и определение языка в авто-режиме. Цель — гарантировать, что
 * никакой ввод (битый UTF-8, управляющие символы, смешанные алфавиты) не
 * приводит к падению, зависанию или неконтролируемому росту памяти.
 *
 * Запуск: vendor/bin/php-fuzzer fuzz tests/Fuzz/fuzz_inflector.php tests/Fuzz/corpus/inflector
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use CloudCastle\Inflector\GrammaticalCase;
use CloudCastle\Inflector\GrammaticalNumber;
use CloudCastle\Inflector\Inflector;
use CloudCastle\Inflector\Tense;

$inflector = new Inflector();

/** @var PhpFuzzer\Fuzzer $fuzzer */
$fuzzer->setMaxLen(1024);
$fuzzer->setTarget(static function (string $input) use ($inflector): void {
    $inflector->pluralize($input);
    $inflector->singularize($input);
    $inflector->pluralizeByCount($input, \strlen($input));
    $inflector->decline($input, GrammaticalCase::Genitive);
    $inflector->decline($input, GrammaticalCase::Instrumental, GrammaticalNumber::Plural);
    $inflector->conjugate($input, Tense::Past);
    $inflector->transliterate($input);
    $inflector->detectLanguage($input);
    $inflector->slugify($input);
    $inflector->camelize($input);
    $inflector->underscore($input);
});
