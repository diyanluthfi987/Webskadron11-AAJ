<?php
//array: sekumpulan data
//untuk mencetak array memerlukan "foreach"

//1. ARRAY NUMERIK
$ar_buah= ['pepaya', 'durian', 'salak','anggur','jeruk'];

echo $ar_buah[1];
echo "<hr>";
$jumlah= count($ar_buah);
echo $jumlah;
echo "<hr>";
foreach($ar_buah as $cetak){echo "$cetak <br>";}

//2. ARRAY ASOSIATIF
echo "<hr>";
$ar_hewan= [10=>'sapi', 'kambing', 'ayam','burung','bebek'];
echo $ar_hewan[11];
echo "<hr>";
foreach($ar_hewan as $id=> $isi){echo "$id $isi <br>";}
echo "<hr>";

?>
Bulan:
<select name="bln">
    <option value="">Bulan</option>

    <?php
    $bln = ["Januari", "Februari", "Maret","April","Mei","juni","juli","agustus"];
    foreach ($bln as $id => $isi) {
        echo "<option value='$id'>$isi</option>";
    }
    ?>
</select>

<!-- 3. ARRAY MULTIDIMENSI (ARRAY DALAM ARRAY) -->
