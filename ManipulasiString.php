<?php

// Manipulasi String

// Dot operator + Variable Parsing
$name = "Budi";
$age = 21;

echo "Hallo nama saya $name" . "\n";

echo "Hallo nama saya " . $name . ", usia saya " . $age . "\n";

echo "Semua bisa ditulis dengan $name dan juga $age" . PHP_EOL;

// Konversi
$valueString = 100;
var_dump((string)$valueString);

$valueInteger = "1000";
var_dump((int)$valueInteger);

$valueFloat = "2.2309";
var_dump((float)$valueFloat);

// Mengakses Karakter
$joko = "joko";
echo $joko[0] . PHP_EOL;
echo $joko[1] . PHP_EOL;
echo $joko[2] . PHP_EOL;
echo $joko[3] . PHP_EOL;

// Curly Brace
$book = "Book";

echo "This is {$book}s";
