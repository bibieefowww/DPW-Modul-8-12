<?php

$namaBuah = array("Nanas", "Mangga", "Jeruk", "Apel", "Melon", "Manggis");

echo "saya suka " . $namaBuah[0] . ", " . $namaBuah[1] . " dan " . $namaBuah[2] . ".";

echo "<br><br>";

// tampilkan Mangga
echo "saya suka " . $namaBuah[1];
echo "<br>";

// tampilkan Jeruk
echo "saya suka " . $namaBuah[2];
echo "<br>";

// tampilkan Apel
echo "saya suka " . $namaBuah[3];
echo "<br>";

// tampilkan Melon
echo "saya suka " . $namaBuah[4];
echo "<br><br>";


// array dengan spesifik index
$umur = array(
    "Andi" => "35 Tahun",
    "Ben"  => "37 Tahun",
    "Joe"  => "40 Tahun"
);

$umur['ahmad'] = "50 Tahun";

echo "Umur andi adalah " . $umur['Andi'];
echo "<br><br>";

// tampilkan semua umur
foreach ($umur as $nama => $usia) {
    echo $nama . " : " . $usia . "<br>";
}

?>