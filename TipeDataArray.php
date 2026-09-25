<?php

// Array

$buah = array("Jambu", "Mangga", "Belimbing");
var_dump($buah);

$sayur = ["Sawi", "Selada", "Kangkung"];
var_dump($sayur);

// Index Array
var_dump($buah[2]);

// Menambah Data di Array
$buah[] = "Tomat";
var_dump($buah);

// Menghapus Data dan Index Pada Array
unset($sayur[0]);
var_dump($sayur);

// Mengambil Total Data Array
var_dump(count($buah));

// Array Sebagai Map
$user = [
    "Id" => "user001",
    "Nama" => "Agung",
    "Usia" => 27
];
var_dump($user);
var_dump($user["Nama"]);

// Array didalam Array (Nested Array)
$user2 = [
    "Id" => "user001",
    "Nama" => "Agung",
    "Usia" => 27,
    "Alamat" => [
        "Kota" => "Semarang",
        "Provinsi" => "Jawa Tengah"
    ]
];
var_dump($user2);
var_dump($user2["Alamat"]["Provinsi"]);
