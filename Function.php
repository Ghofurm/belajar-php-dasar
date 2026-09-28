<?php

// Function

function sayHello()
{
    echo "Hello" . PHP_EOL;
}

sayHello();

$buat = true;

if ($buat) {
    function hello()
    {
        echo "Hi";
    }
}

hello();