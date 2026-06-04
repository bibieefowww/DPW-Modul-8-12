<?php

$x = 5;
$y = 10;

// Arithmetic operators
echo "Penambahan : " . ($x + $y) . "<br>";
echo "Pengurangan : " . ($x - $y) . "<br>";
echo "Perkalian : " . ($x * $y) . "<br>";
echo "Pembagian : " . ($x / $y) . "<br>";
echo "Modulus : " . ($x % $y) . "<br>";
echo "Exponensial : " . ($x ** $y) . "<br>";
echo "<br>";

// Assignment operators
$x += 2;  // $x = $x + 2
$y *= 2;  // $y = $y * 2

echo "Penambahan x : $x<br>";
echo "Perkalian y : $y<br>";
echo "<br>";


// Increment/Decrement operators

/*
Perbedaan ++$x dan $x++

++$x (Pre Increment)
- Nilai variabel ditambah 1 terlebih dahulu
- Kemudian hasilnya digunakan

$x++ (Post Increment)
- Nilai variabel digunakan terlebih dahulu
- Setelah itu baru ditambah 1
*/

$x = 5;

echo "Nilai awal x = $x <br>";

echo "Hasil ++x = " . ++$x . "<br>"; // x menjadi 6 lalu ditampilkan
echo "Nilai x sekarang = $x <br><br>";

$x = 5;

echo "Nilai awal x = $x <br>";

echo "Hasil x++ = " . $x++ . "<br>"; // tampil 5, kemudian x menjadi 6
echo "Nilai x sekarang = $x <br><br>";

echo "Isi --y = " . --$y . "<br>";
echo "Isi y-- = " . $y-- . "<br>";
echo "Isi y = " . $y . "<br>";

echo "<br>";


// Conditional assignment operators
$user = "Andi darmawan";

// kondisi ? nilai_jika_true : nilai_jika_false
$status = (empty($user)) ? "Kosong" : "Ada isi";

echo $status . "<br>";

// Jika $color belum ada nilainya, maka isi dengan "red"
$color = $color ?? "red";

echo $color;

?>