<?php

$sayHello = function (string $name)
{
    echo "Hello $name" . PHP_EOL;
};

$sayHello("Budi");

function sayGoodbye(string $name, $filter)
{
    $finalName = $filter($name);
    echo "Goodbye $finalName" . PHP_EOL;
}

sayGoodbye("Budi", function (string $name):string
{
    return strtoupper($name);
});

$filterName = function (string $name):string
{
    return strtolower($name);
};

sayGoodbye("JOHNSON", $filterName);

$firstName = "Abdul";
$lastName = "Ghofur";

$sayHelloAbdul = function ()use($firstName,$lastName)
{
    echo "Hello $firstName $lastName" . PHP_EOL;
};

$firstName = "Jamal";
$lastName = "Musiala";

$sayHelloAbdul();