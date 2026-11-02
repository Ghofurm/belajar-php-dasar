<?php

function sayHello($firstName, $lastName = "Ganteng"){
    echo "Hello $firstName $lastName" . PHP_EOL;
}

sayHello("Mamang");
sayHello("Rudi");

function sum(int $a, int $b)
{
    $total = $a + $b;
    echo "Hasil $a + $b = $total" . PHP_EOL;
}

sum(10, 8);
sum(1209, 7);
sum(true, false);
sum("123" ,"90");

function sumAll(...$values)
{
    $total = 0;
    foreach ($values as $value) {
        $total += $value;
    }
    echo "Total " . implode(",", $values) . " = $total" . PHP_EOL;
}

$values = [1,2,3,4,5,6,7,8,9];

sumAll(1,2,3,4,5,6,7,2);
sumAll(...$values);