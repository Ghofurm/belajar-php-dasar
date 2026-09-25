<?php

// Operator Penugasan

$totalHarga = 0;

$buku = 5000;
$pensil = 1000;
$penghapus = 500;

$totalHarga += $buku; // $totalHarga = $totalHarga + $buku
$totalHarga += $pensil; // $totalHarga = $totalHarga + $pensil
$totalHarga += $penghapus; // $totalHarga = $totalHarga + $penghapus

var_dump($totalHarga);
