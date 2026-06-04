<?php

// ======================================
// CONTOH FUNGSI
// ======================================
// Fungsi adalah blok kode yang dapat dipanggil berulang kali

function writeMsg($nama) {
    echo "selamat datang " . $nama . "<br>";
}

// pemanggilan fungsi
writeMsg("Ahmad");

echo "<br>";


// ======================================
// FUNGSI DENGAN NILAI BALIK (RETURN)
// ======================================
// Fungsi menerima 2 parameter bertipe integer lalu mengembalikan hasil penjumlahannya

function tambah(int $angka1, int $angka2) {

    $a = $angka1 + $angka2;

    // mengirim nilai $a ke pemanggil fungsi
    return $a;
}


// ======================================
// MEMANGGIL FUNGSI TAMBAH
// ======================================

$hasil = tambah(5, 5);

echo "Hasil penjumlahan = " . $hasil;

?>