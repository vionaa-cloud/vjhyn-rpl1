<?php

$angka = [
    [21, 22, 23, 24, 25],
    [31, 32, 33, 34, 35],
    [41, 42, 43, 44, 45]
];

$index = 0;

while ($index < count($angka)) {
    $sylus = 0;
    while ($sylus < count($angka[$index])) {
        echo $angka[$index][$sylus]. "  ";
        $sylus++;
    }
    
    echo "<br>";
    $index++;
}

?>