<?php
$jumlah_bilangan = 0;
echo "Bilangan kelipatan 6 antara 3 s/d 127 adalah: <br>";

for ($i = 3; $i <= 127; $i++) {
    if ($i % 6 == 0) {
        echo $i . " "; 
        $jumlah_bilangan++;
    }
}

echo "<br><br>Total banyaknya bilangan: " . $jumlah_bilangan;
?>
