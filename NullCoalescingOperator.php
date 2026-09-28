<?php

// Null Coalescing Operator

$task = [
    "action" => "Post"
];

// if (isset($task["action"])){
//     $data = $task["action"];
// } else{
//     $data = "Nothing";
// }

$data = $task["action"] ?? "nothing";

echo $data;