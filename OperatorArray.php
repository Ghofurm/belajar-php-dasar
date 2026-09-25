<?php

// Operator Array

$arrayA = [
    "id" => 101,
    "name" => "Joko",
    "age" => 21
];

$arrayAA = [
    "id" => 101,
    "age" => 21,
    "name" => "Joko"
];

$arrayB = [
    "age" => 21
];

var_dump($arrayA + $arrayB);
var_dump($arrayA == $arrayAA);
var_dump($arrayA === $arrayAA);
var_dump($arrayA != $arrayAA);
var_dump($arrayA !== $arrayAA);
