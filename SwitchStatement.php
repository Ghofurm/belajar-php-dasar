<?php

// Switch Statement

$nilai = "D";

switch ($nilai) {
    case "A":
        echo "Selamat Anda adalah lulusan terbaik" . PHP_EOL;
        break;

    case "B":
        echo "Selamat Anda lulus dengan memuaskan" . PHP_EOL;
        break;

    case "C":
        echo "Selamat Anda lulus dengan cukup" . PHP_EOL;
        break;

    case "D":
        echo "Maaf, Anda tidak lulus" . PHP_EOL;
        break;

    default:
    echo "Anda salah masuk jurusan";
}