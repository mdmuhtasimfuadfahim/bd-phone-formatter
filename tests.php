<?php

declare(strict_types=1);

// Dependency-free test runner. Usage: php tests.php

require __DIR__ . '/BdPhone.php';

$failures = 0;
$total = 0;

function check(string $name, mixed $expected, mixed $actual): void
{
    global $failures, $total;

    $total++;

    if ($expected === $actual) {
        echo "PASS  {$name}\n";
        return;
    }

    $failures++;
    printf("FAIL  %s: expected %s, got %s\n", $name, var_export($expected, true), var_export($actual, true));
}

// normalize(): accepted formats
check('keeps a national number', '01712345678', BdPhone::normalize('01712345678'));
check('strips +880', '01712345678', BdPhone::normalize('+8801712345678'));
check('strips 880', '01712345678', BdPhone::normalize('8801712345678'));
check('strips 00880', '01712345678', BdPhone::normalize('008801712345678'));
check('strips separators', '01712345678', BdPhone::normalize('+880 (171) 234-5678'));

// normalize(): rejected input
check('rejects an empty string', null, BdPhone::normalize(''));
check('rejects letters', null, BdPhone::normalize('01712abc678'));
check('rejects a short number', null, BdPhone::normalize('0171234567'));
check('rejects a long number', null, BdPhone::normalize('017123456789'));
check('rejects an unused prefix', null, BdPhone::normalize('01212345678'));
check('rejects a landline', null, BdPhone::normalize('029812345'));
check('rejects a trailing newline', null, BdPhone::normalize("01712345678\n"));

// isValid()
check('valid number', true, BdPhone::isValid('01812345678'));
check('invalid number', false, BdPhone::isValid('12345'));

// toInternational()
check('formats as E.164', '+8801912345678', BdPhone::toInternational('01912-345678'));
check('invalid number has no E.164 form', null, BdPhone::toInternational('12345'));

// originalOperator()
$operators = [
    '013' => 'Grameenphone',
    '014' => 'Banglalink',
    '015' => 'Teletalk',
    '016' => 'Airtel',
    '017' => 'Grameenphone',
    '018' => 'Robi',
    '019' => 'Banglalink',
];

foreach ($operators as $prefix => $operator) {
    check("{$prefix} belongs to {$operator}", $operator, BdPhone::originalOperator($prefix . '12345678'));
}

check('finds the operator behind +880', 'Robi', BdPhone::originalOperator('+880 1812-345678'));
check('invalid number has no operator', null, BdPhone::originalOperator('12345'));

echo "\n", $total - $failures, " of {$total} checks passed\n";

exit($failures === 0 ? 0 : 1);
