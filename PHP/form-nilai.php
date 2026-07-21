<?php
// Proses jika tombol Simpan ditekan
if (isset($_GET['proses'])) {

    // Mengambil data dari form
    $nama       = $_GET['nama'];
    $pelajaran  = $_GET['mp'];
    $nilai      = $_GET['nilai'];

    // Menentukan Grade
    if ($nilai >= 85 && $nilai <= 100) {
        $grade = "A";
    } elseif ($nilai >= 75) {
        $grade = "B";
    } elseif ($nilai >= 60) {
        $grade = "C";
    } elseif ($nilai >= 35) {
        $grade = "D";
    } elseif ($nilai >= 0) {
        $grade = "E";
    } else {
        $grade = "-";
    }

    // Menentukan Predikat
    switch ($grade) {
        case "A":
            $predikat = "Memuaskan";
            break;

        case "B":
            $predikat = "Bagus";
            break;

        case "C":
            $predikat = "Cukup";
            break;

        case "D":
            $predikat = "Kurang";
            break;

        case "E":
            $predikat = "Buruk";
            break;

        default:
            $predikat = "-";
    }

    // Menentukan Keterangan
    $keterangan = ($nilai >= 60) ? "Lulus" : "Gagal";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Nilai Siswa</title>

<style>
body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
}

table{
    margin:30px auto;
    border-collapse:collapse;
    width:420px;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

th{
    background:khaki;
    padding:12px;
}

td{
    padding:10px;
}

input[type=text], select{
    width:100%;
    padding:8px;
}

input[type=submit],
input[type=reset]{
    padding:8px 20px;
    cursor:pointer;
}
</style>

</head>
<body>

<form action="" method="GET">

<table border="1">

<tr>
    <th colspan="2">FORM NILAI SISWA</th>
</tr>

<tr>
    <td>Nama Siswa</td>
    <td>
        <input type="text" name="nama" required>
    </td>
</tr>

<tr>
    <td>Mata Pelajaran</td>
    <td>
        <select name="mp" required>
            <option value="">-- Pilih Mata Pelajaran --</option>
            <option>Matematika</option>
            <option>IPA</option>
            <option>IPS</option>
            <option>PAI</option>
            <option>PENJAS</option>
        </select>
    </td>
</tr>

<tr>
    <td>Nilai</td>
    <td>
        <input type="text" name="nilai" required>
    </td>
</tr>

<tr>
    <th colspan="2">
        <input type="submit" name="proses" value="Simpan">
        <input type="reset" value="Batal">
    </th>
</tr>

</table>

</form>

<?php
if (isset($_GET['proses'])) {
?>

<table border="1">

<tr>
    <th colspan="2">HASIL PENILAIAN</th>
</tr>

<tr>
    <td>Nama</td>
    <td><?= $nama ?></td>
</tr>

<tr>
    <td>Mata Pelajaran</td>
    <td><?= $pelajaran ?></td>
</tr>

<tr>
    <td>Nilai</td>
    <td><?= $nilai ?></td>
</tr>

<tr>
    <td>Grade</td>
    <td><?= $grade ?></td>
</tr>

<tr>
    <td>Predikat</td>
    <td><?= $predikat ?></td>
</tr>

<tr>
    <td>Keterangan</td>
    <td><?= $keterangan ?></td>
</tr>

</table>

<?php } ?>

</body>
</html>