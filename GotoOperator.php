<?php

// Goto operator

goto a;
echo "Hello World!";

a:
echo "World Hello!";

$counter = 1;
while (true) {
    echo "while loop ke-$counter" . PHP_EOL;
    $counter++;
    if ($counter >= 10) {
        goto end;
    }
}

end:
echo "Ini adalah ending";