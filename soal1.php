<?php

// ======================================
// DATA GAJI OBI
// ======================================

$gaji_pokok = 3250000;
$tunjangan_jabatan = 1200000;


// ======================================
// MENGHITUNG GAJI KOTOR
// Gaji Kotor = Gaji Pokok + Tunjangan
// ======================================

$gaji_kotor = $gaji_pokok + $tunjangan_jabatan;


// ======================================
// MENGHITUNG PAJAK
// Pajak = 10% dari Gaji Kotor
// ======================================

$pajak = 0.10 * $gaji_kotor;


// ======================================
// MENGHITUNG GAJI BERSIH
// Gaji Bersih = Gaji Kotor - Pajak
// ======================================

$gaji_bersih = $gaji_kotor - $pajak;


// ======================================
// MENAMPILKAN HASIL
// ======================================

echo "Gaji Pokok : Rp. " . number_format($gaji_pokok, 0, ",", ".") . "<br>";
echo "Tunjangan Jabatan : Rp. " . number_format($tunjangan_jabatan, 0, ",", ".") . "<br>";
echo "Gaji Kotor : Rp. " . number_format($gaji_kotor, 0, ",", ".") . "<br>";
echo "Pajak (10%) : Rp. " . number_format($pajak, 0, ",", ".") . "<br>";
echo "Gaji Bersih : Rp. " . number_format($gaji_bersih, 0, ",", ".");

?>