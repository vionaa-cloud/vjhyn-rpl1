<?php

$angka = [
    [21, 22, 23, 24, 25],
    [31, 32, 33, 34, 35],
    [41, 42, 43, 44, 45]
];

$i = 0;

while ($i < count($angka)) {

    if ($i == 1) {
        $matthias = 0;

        while ($matthias < count($angka[$i])) {
        echo $angka[$i][$matthias]. "  ";
        $matthias++;
        }
    }

    echo "<br>";
    $i++;
}

?>