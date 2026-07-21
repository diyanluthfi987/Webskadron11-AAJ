<?php

// Harga barang
$produk = [
    "TV" => 1250000,
    "KULKAS" => 2500000,
    "MESIN CUCI" => 1750000,
    "AC" => 3500000
];

// Inisialisasi
$nama = "";
$pilihan = "";
$jumlah = "";
$harga = 0;
$total = 0;
$diskon = 0;
$ppn = 0;
$bersih = 0;

// Proses
if(isset($_POST['proses'])){

    $nama = $_POST['nama'];
    $pilihan = $_POST['produk'];
    $jumlah = $_POST['jumlah'];

    switch($pilihan){
        case "TV":
            $harga = 1250000;
            break;

        case "KULKAS":
            $harga = 2500000;
            break;

        case "MESIN CUCI":
            $harga = 1750000;
            break;

        case "AC":
            $harga = 3500000;
            break;
    }

    $total = $jumlah * $harga;
    $diskon = 20/100 * $total;
    $ppn = 10/100 * ($total - $diskon);
    $bersih = ($total - $diskon) + $ppn;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Form Belanja</title>

<style>

body{
    font-family:Times New Roman;
}

.container{
    width:700px;
    margin:20px auto;
}

table{
    width:100%;
}

th{
    background:khaki;
    padding:8px;
}

td{
    padding:8px;
}

input,select{
    width:250px;
    padding:5px;
}

button{
    padding:8px 20px;
}

.hasil{
    margin-top:20px;
    text-align:center;
    line-height:25px;
}

</style>

</head>
<body>

<div class="container">

<form method="POST">

<table>

<tr>
<th colspan="2">Form Belanja</th>
</tr>

<tr>
<td>Nama Pelanggan</td>
<td>
<input type="text" name="nama" required>
</td>
</tr>

<tr>
<td>Produk Pilihan</td>
<td>

<select name="produk" required>

<option value="">-- Pilih Produk --</option>
<option value="TV">TV</option>
<option value="KULKAS">KULKAS</option>
<option value="MESIN CUCI">MESIN CUCI</option>
<option value="AC">AC</option>

</select>

</td>
</tr>

<tr>
<td>Jumlah Beli</td>
<td>
<input type="number" name="jumlah" required>
</td>
</tr>

<tr>
<th colspan="2">
<button type="submit" name="proses">Hitung</button>
</th>
</tr>

</table>

</form>

<?php
if(isset($_POST['proses'])){
?>

<div class="hasil">

Nama Pelanggan : <b><?= $nama ?></b><br>

Produk Pilihan : <b><?= $pilihan ?></b><br>

Jumlah Beli : <b><?= $jumlah ?></b><br>

Harga Satuan : <b>Rp. <?= number_format($harga,0,',','.') ?></b><br>

Total Belanja : <b>Rp. <?= number_format($total,0,',','.') ?></b><br>

Potongan Diskon (20%) : <b>Rp. <?= number_format($diskon,0,',','.') ?></b><br>

PPN (10%) : <b>Rp. <?= number_format($ppn,0,',','.') ?></b><br>

Harga Bersih : <b>Rp. <?= number_format($bersih,0,',','.') ?></b>

</div>

<?php } ?>

</div>

</body>
</html>