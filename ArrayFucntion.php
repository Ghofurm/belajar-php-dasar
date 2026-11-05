<?php

$data = [1, 2, 3, 4, 5, 6, 7, 8, 9];
$dataUser = [
    "ID" => "AB123",
    "Name" => "Sarah",
    "Age" => 20,
    "Address" => "Jalan merpati"
];

var_dump(array_map(fn($value) => $value * 10, $data));

rsort($data);
var_dump($data);

var_dump(array_keys($dataUser));
var_dump(array_values($dataUser));
