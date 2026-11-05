<?php

function sayHello(string $name,  callable $filter)
{
    $finalName = call_user_func($filter, $name);
    echo "Hello $finalName" . PHP_EOL;
}

sayHello("Budi", "strtolower");
sayHello("Budi", "strtoupper");
sayHello("Budi", function (string $name):string {
    return strtoupper($name);
});

sayHello("Budi", fn($name) => strtoupper($name));
