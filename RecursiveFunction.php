<?php

function factorial(int $value)
{
    $total = 1;
    for ($i = 1; $i <= $value; $i++) {
        $total *= $i;
    }
    return $total;
}

var_dump(factorial(5));

function recursiveFunction(int $value)
{
    if ($value == 1){
        return 1;
    } else {
        return $value * recursiveFunction($value - 1);
    }
}

var_dump(recursiveFunction(5));

// Out of Memory

function loop(int $value)
{
    if ($value == 0){
        echo "End Loop" . PHP_EOL;
    } else {
        echo "Loop ke-$value" . PHP_EOL;
        loop($value - 1);
    }
}

loop(4);
