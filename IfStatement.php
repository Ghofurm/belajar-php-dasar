<?php

// If Statement

$nilai = 90;
$kehadiran = 90;

if ($nilai >= 90 && $kehadiran >= 90) {
    echo "Nilai Anda A";
} else if ($nilai >= 80 && $kehadiran >= 80) {
    echo "Nilai Anda B";
} else if ($nilai >= 70 && $kehadiran >= 70) {
    echo "Nilai Anda C";
} else {
    echo "Nilai Anda D (tidak lulus)";
}