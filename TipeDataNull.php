<?php

// Null

$name = "Ghofur";
$name = null;

$age = 21;

echo "Name: " . $name . "\n"; // Output: Name:
echo "Age: " . $age . "\n"; // Output: Age: 21

// is_null() function
$isNull = is_null($name);
var_dump($isNull); // Output: bool(true)

// Unset dan Isset
$address = "Indonesia";
unset($address); // Menghapus variabel $address

$isSet = isset($address); // Mengecek apakah variabel $address masih ada
var_dump($isSet); // Output: bool(false)