<?php
// Data siswa
$ar_siswa = [
    [
        "Nama" => "Budi",
        "Alamat" => "Depok",
        "Telp" => "12345",
        "Status" => "Jomblo"
    ],
    [
        "Nama" => "Dono",
        "Alamat" => "Bogor",
        "Telp" => "23456",
        "Status" => "Kawin"
    ],
    [
        "Nama" => "Tini",
        "Alamat" => "Jakarta",
        "Telp" => "54321",
        "Status" => "Lajang"
    ]
];

$ar_judul = ["No","Nama","Alamat","Telp","Status"];
?>

<h2 align="center">Daftar Siswa</h2>

<table border="1" align="center" width="60%" cellpadding="8" cellspacing="0">
    <thead bgcolor="gold">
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
        $no = 1;
        foreach($ar_siswa as $siswa){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $siswa['Nama'] ?></td>
            <td><?= $siswa['Alamat'] ?></td>
            <td><?= $siswa['Telp'] ?></td>
            <td><?= $siswa['Status'] ?></td>
        </tr>
        <?php } ?>
    </tbody>

    <tfoot bgcolor="gold">
        <tr>
            <th colspan="5">Copyright © Pusinfolahta</th>
        </tr>
    </tfoot>
</table>