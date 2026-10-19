<?php
//calc

$number_1 = readline("number 1 ");
$number_2 = readline("number 2 ");
$operator = readline("operator ");

if (!is_numeric($number_1) || !is_numeric($number_2)) {
    echo "invalid numeric value";
    exit;
}

if (!in_array ($operator, ['+', '-', '*', ':'], true)) {
    echo "operator isnt an operator";
    exit;
}

$a = (float) $number_1;
$b = (float) $number_2;

$result = match ($operator) {
    '+' => $a + $b,
    '-' => $a - $b,
    '*' => $a * $b,
    ':' => $a / $b,
};

echo "result " . $result . "\n";

//dec -> bin

function dectobinary(float|int $n): string {
    $int = (int) $n;
    return ($int < 0 ? '-' : '') . decbin(abs($int));
}

echo "number 1 in binary " . dectobinary($number_1) . "\n";
echo "number 2 in binary " . dectobinary($number_2) . "\n";
echo "result in binary " . dectobinary($result) . "\n";    