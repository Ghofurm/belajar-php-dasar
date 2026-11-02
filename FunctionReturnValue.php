<?php

function sum(int $a, int $b): int
{
    $total = $a + $b;
    return $total;
}

$result = sum(100, 1000);
var_dump($result);

$result = sum(2000, 300);
var_dump($result);

function getFinalValue(int $value): string
{
    if ($value >= 90){
        return "A";
    } else if ($value >= 80){
        return "B";
    } else if ($value >= 70) {
        return "C";
    } else if ($value >= 60) {
        return "D";
    } else {
        return "E";
    }

    echo "BLALBALBLABLA" . PHP_EOL;
}

$value = getFinalValue(100);
var_dump($value);

$value = getFinalValue(60);
var_dump($value);

$value = getFinalValue(20);
var_dump($value);