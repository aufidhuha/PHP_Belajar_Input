<?php

echo "Masukkan huruf : ";
$huruf = trim(fgets(STDIN));

echo "Masukkan angka : ";
$angka = trim(fgets(STDIN));
$nilai = intval($angka); // variabel untuk konversi karakter ke angka

echo "\n=============================\n";
echo "Huruf anda : $huruf \n";
echo "Angka anda : $nilai \n";
