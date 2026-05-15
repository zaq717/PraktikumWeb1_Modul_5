<?php
$total = 0;
$bilangan = 0;
for ($i = 2; $i <= 50; $i++) {
    $total += $i;
    echo "Bilangan Sekarang= $bilangan <br> " . "$bilangan+$i=";
    $bilangan = $bilangan + $i;
    echo $bilangan . "<br>";
}

echo "Hasil penjumlahan 2 s/d 50 adalah : " . $total;
?>