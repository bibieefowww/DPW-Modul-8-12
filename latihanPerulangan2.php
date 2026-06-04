<?php

$angka = array(12, 13, 15, 16, 67, 189, 346, 876, 5423, 3256);

foreach ($angka as $nilai) {

    if ($nilai % 2 == 0) {
        echo "Nomor : $nilai Genap <br>";
    } else {
        echo "Nomor : $nilai Ganjil <br>";
    }

}

?>