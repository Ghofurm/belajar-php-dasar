<?php

$nama = "Ghofur";

// String single quote
echo 'Hello, World!'; // String single quote

// String double quote
echo "Hello, World!"; // String double quote
echo "\n"; // New line

// Multiline String

// Heredoc
echo <<<TEXT
Ini adalah multiline string dengan heredoc,
string ini mendukung parse variabel, contoh: $nama,
dan juga mendukung escape character seperti \n, \t, dan lain-lain.
TEXT;

// Nowdoc
echo <<<'TEXT'
Ini adalah multiline string dengan nowdoc,
string ini tidak mendukung parse variabel, contoh: $nama,
dan juga tidak mendukung escape character seperti \n, \t, dan lain-lain.
TEXT;