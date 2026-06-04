<?php

// Data siswa dan poin dalam array multidimensi

$siswa = array(
    array("nama" => "Adi",   "poin" => 75),
    array("nama" => "Joni",  "poin" => 80),
    array("nama" => "Jihan", "poin" => 65),
    array("nama" => "Aya",   "poin" => 70),
    array("nama" => "Ita",   "poin" => 85),
    array("nama" => "Budi",  "poin" => 90),
    array("nama" => "Tini",  "poin" => 95),
    array("nama" => "Sari",  "poin" => 65)
);


// ======================================
// A. Tampilkan poin siswa nomor urut 5
// ======================================
// Karena array dimulai dari index 0,
// nomor urut 5 berada pada index 4

echo "<b>A. Poin siswa nomor urut 5</b><br>";
echo "Nama : " . $siswa[4]['nama'] . "<br>";
echo "Poin : " . $siswa[4]['poin'] . "<br><br>";


// ======================================
// B. Tampilkan semua nama siswa
//    yang memiliki poin 90
// ======================================

echo "<b>B. Siswa yang memiliki poin 90</b><br>";

$ada90 = false;

foreach ($siswa as $data) {
    if ($data['poin'] == 90) {
        echo $data['nama'] . "<br>";
        $ada90 = true;
    }
}

if (!$ada90) {
    echo "Tidak ada<br>";
}

echo "<br>";


// ======================================
// C. Tampilkan semua nama siswa
//    yang memiliki poin 100
// ======================================

echo "<b>C. Siswa yang memiliki poin 100</b><br>";

$ada100 = false;

foreach ($siswa as $data) {
    if ($data['poin'] == 100) {
        echo $data['nama'] . "<br>";
        $ada100 = true;
    }
}

if (!$ada100) {
    echo "Tidak ada";
}

?>