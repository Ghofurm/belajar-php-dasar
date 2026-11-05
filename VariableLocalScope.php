<?php

function createUser()
{
    $name = "John Doe"; // local scope
}

createUser();
echo $name . PHP_EOL; // error