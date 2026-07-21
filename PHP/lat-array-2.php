<?php

$nilai = [
    "Wilar" => 90,
    "Edi"   => 80,
    "Pras"  => 70,
    "Tio"   => 50
];

$ar_judul = ["No","Nama","Nilai","Keterangan"];

// Fungsi Agregat
$total = array_sum($nilai);
$min   = min($nilai);
$max   = max($nilai);
$jml   = count($nilai);
$rata  = $total / $jml;

$keterangan = [
    "Total Nilai"    => $total,
    "Nilai Terendah" => $min,
    "Nilai Tertinggi"=> $max,
    "Rata-rata"      => number_format($rata,2),
    "Jumlah Peserta" => $jml
];

?>

<h2 align="center">Data Nilai Siswa</h2>

<table border="1" align="center" width="60%" cellpadding="8" cellspacing="0">

<thead bgcolor="lightblue">
<tr>

<?php
foreach($ar_judul as $judul){
    echo "<th>$judul</th>";
}
?>

</tr>
</thead>

<tbody>

<?php
$no=1;

foreach($nilai as $nama=>$nl){

    $ket = ($nl >= 60) ? "Lulus" : "Gagal";
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $nama ?></td>
<td><?= $nl ?></td>
<td><?= $ket ?></td>
</tr>

<?php } ?>

</tbody>

<tfoot>

<?php

foreach($keterangan as $judul=>$hasil){

?>

<tr>
<th colspan="3"><?= $judul ?></th>
<th><?= $hasil ?></th>
</tr>

<?php } ?>

</tfoot>

</table>