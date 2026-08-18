<?php

$angka = [
    [21, 22, 23, 24, 25],
    [31, 32, 33, 34, 35],
    [41, 42, 43, 44, 45]
];

$i = 0;

while ($i < count($angka)) {

    if ($i == 0 || $i == 2) {
        $james = 0;
        while ($james < count($angka[$i])) {
            echo $angka[$i][$james] . " ";
            $james++;
        }
    }

    echo "<br>";
    $i++;
}