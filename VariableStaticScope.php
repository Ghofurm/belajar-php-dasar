<?php

function increment()
{
    static $value = 1; // static scope

    echo "Value = $value" . PHP_EOL;

    $value++;
}

increment();
increment();
increment();
increment();