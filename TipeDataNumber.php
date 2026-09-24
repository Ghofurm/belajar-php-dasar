<?php

// Integer
echo "Decimal: ";
var_dump(1234); // Decimal
echo "Octal: ";
var_dump(01234); // Octal
echo "Hexadecimal: ";
var_dump(0x1A); // Hexadecimal
echo "BInary: ";
var_dump(0b11111111); // Binary

// Floating Point
echo "Floating Point: ";
var_dump(1.234); // Floating Point
echo "Floating Point denga E Notation Positif: ";
var_dump(1.2e3); // Floating Point dengan E Notation Positif
echo "Floating Point denga E Notation Negatif: ";
var_dump(7E-10); // Floating Point dengan E Notation Negatif
echo "Floating Point dengan Underscore: ";
var_dump(1_234.567); // Floating Point dengan Underscore

// Integer Overflow
echo "Integer Overflow 64-bit: ";
var_dump(9223372036854775808); // Integer Overflow
