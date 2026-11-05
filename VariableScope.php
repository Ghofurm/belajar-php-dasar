<?php

$name = "Ghofur"; // global scope

function sayHello()
{
    global $name; // global keyword
    echo "Hello " . $name . "!" . PHP_EOL; // akan error jika tanpa global

    echo $GLOBALS["name"] . PHP_EOL; // super global
}

sayHello();