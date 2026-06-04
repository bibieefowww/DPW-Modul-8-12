<?php

/*
Huruf   Nilai

C   = 0 - 59
BC  = 60 - 69
B   = 70 - 79
AB  = 80 - 89
A   = 90 - 100
*/

$nilai = 85;

if ($nilai < 0 || $nilai > 100) {
    $huruf = "Nilai tidak valid";
} elseif ($nilai >= 90) {
    $huruf = "A";
} elseif ($nilai >= 80) {
    $huruf = "AB";
} elseif ($nilai >= 70) {
    $huruf = "B";
} elseif ($nilai >= 60) {
    $huruf = "BC";
} else {
    $huruf = "C";
}

echo "Nilai Angka : " . $nilai . "<br>";
echo "Nilai Huruf : " . $huruf;

?>