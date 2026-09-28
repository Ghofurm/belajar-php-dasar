<?php

// Ternary Operator

$gender = "PRIA";

$greeting = null;

// if ($gender == "PRIA") {
//     $greeting = "Halo mas!" . PHP_EOL;
//     echo $greeting;
// } else {
//     $greeting = "Halo mbak!" . PHP_EOL;
//     echo $greeting;
// }

$greeting = $gender == "PRIA" ? "Halo mas!" : "Halo mbak!";
echo $greeting . PHP_EOL;