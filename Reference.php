<?php

$name = "John Doe";

$otherName = &$name;
$otherName = "Budi";

echo $name . PHP_EOL;

function increment(int &$value)
{
    $value++;
}

$increment = 1;
increment($increment);
echo $increment . PHP_EOL;

function &getValue()
{
    static $value = 1;
    return $value;
}

$a = &getValue();
$a = 200;

$b = &getValue();
echo $a . $b . PHP_EOL;