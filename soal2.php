<?php

// Jumlah uang yang diambil Ani
$uang = 1387500;

echo "Jumlah uang : Rp. " . number_format($uang, 0, ",", ".") . "<br><br>";

// Pecahan Rp100.000
$seratus_ribu = floor($uang / 100000);
$uang = $uang % 100000;

// Pecahan Rp50.000
$lima_puluh_ribu = floor($uang / 50000);
$uang = $uang % 50000;

// Pecahan Rp20.000
$dua_puluh_ribu = floor($uang / 20000);
$uang = $uang % 20000;

// Pecahan Rp10.000
$sepuluh_ribu = floor($uang / 10000);
$uang = $uang % 10000;

// Pecahan Rp5.000
$lima_ribu = floor($uang / 5000);
$uang = $uang % 5000;

// Pecahan Rp2.000
$dua_ribu = floor($uang / 2000);
$uang = $uang % 2000;

// Pecahan Rp500
$lima_ratus = floor($uang / 500);
$uang = $uang % 500;


// Menampilkan hasil
echo "Pecahan Rp100.000 = " . $seratus_ribu . "<br>";
echo "Pecahan Rp50.000 = " . $lima_puluh_ribu . "<br>";
echo "Pecahan Rp20.000 = " . $dua_puluh_ribu . "<br>";
echo "Pecahan Rp10.000 = " . $sepuluh_ribu . "<br>";
echo "Pecahan Rp5.000 = " . $lima_ribu . "<br>";
echo "Pecahan Rp2.000 = " . $dua_ribu . "<br>";
echo "Pecahan Rp500 = " . $lima_ratus . "<br>";

?>