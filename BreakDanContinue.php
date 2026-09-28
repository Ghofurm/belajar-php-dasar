<?php

// Break

$counter = 100;

while (true) {
    echo "Ini adalah counter ke-$counter" . PHP_EOL;
    $counter--;

    if ($counter == 0) {
        break;
    }
}

// Continue

for ($number = 0; $number <=100; $number++){
    if ($number % 2 == 1) {
        continue;
    }

    echo "Ini adalah angka genap $number" . PHP_EOL;;
}