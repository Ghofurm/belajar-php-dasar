<?php

// For Each Loop

$names = ["Budi", "Setiawan", "Darmono"];

// for ($i = 0; $i < count($names); $i++) {
//     echo "Hello $names[$i]" . PHP_EOL;
// }

foreach ($names as $name) {
    echo "Hello $name" . PHP_EOL;
}

$menu = [
    "makanan" => "nasi goreng",
    "minuman" => "es teh",
    "dessert" => "pie susu"
];

foreach ($menu as $key => $value) {
    echo "$key : $value" . PHP_EOL;
}