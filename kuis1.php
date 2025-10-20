<?php

//1
$teks = "Latihan 1";
$bilang1 = 35;
$bilang2 = $bilang1 + 30;
echo $teks . "<br>";
echo "Jumlah Bilangan = $bilang2 <br>" ;

// //2
function FA() {
    $F = "Test1";
    $A = "Test2"; 
    $FA = 0;
    echo "$F <br>";
    echo "$A <br>";
    echo "Gabungan F dan A  = $F +  $A <br>";
    echo "Hasil penjumlahan F dan A = $FA <br>";
}
FA();
$F = 10;
$A = 25;
$FA = $F + $A;
echo "Hasil penjumlahan F dan A = $FA <br>";

//3
function getNilaiHuruf($t) {
    if ($t > 79) {
        return 'A';
    } else if ($t > 69) {
        return 'B';
    } else if ($t > 55) {
        return 'C';
    } else {
        return 'D';
    }
}
$t = 85;
$nilaiHuruf = getNilaiHuruf($t);
echo "Nilai huruf: $nilaiHuruf";

?>