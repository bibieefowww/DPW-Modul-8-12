<?php

// ======================================
// DATA KELAS DENGAN ARRAY 2 DIMENSI
// ======================================

$array = array(
    "1C" => array("udin", "ismail", "adi"),
    "1D" => array("lukman", "fajri", "mahmud")
);


// ======================================
// MENAMPILKAN SELURUH ISI ARRAY
// ======================================

echo "<pre>";
print_r($array);
echo "</pre>";


// ======================================
// MENAMPILKAN DATA KELAS 1D
// ======================================

echo "<pre>";
print_r($array['1D']);
echo "</pre>";


// ======================================
// MENAMPILKAN DATA KELAS 1D INDEX KE-0
// ======================================
// Index 0 berisi "lukman"

echo "Kelas 1D index 0 : ";
echo $array['1D'][0];

echo "<br><br>";


// ======================================
// MENAMPILKAN NAMA FAJRI
// ======================================
// Kelas 1D = ["lukman", "fajri", "mahmud"]
// Index 1 adalah fajri

echo "Nama Fajri : ";
echo $array['1D'][1];

echo "<br><br>";


// ======================================
// MENAMPILKAN NAMA ADI
// ======================================
// Kelas 1C = ["udin", "ismail", "adi"]
// Index 2 adalah adi

echo "Nama Adi : ";
echo $array['1C'][2];

echo "<br><br>";


// ======================================
// PENULISAN ARRAY DENGAN CARA SINGKAT
// ======================================

$array_simple = [
    "1C" => ["udin", "ismail", "adi"],
    "1D" => ["lukman", "fajri", "mahmud"]
];

echo "Array sederhana berhasil dibuat";

?>