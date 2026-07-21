<?php

//komentar 1
#komentar 2

/* ini adalah komentar 1
komentar 2
komentar 3
komentar 4 */

echo "Belajar PHP";
echo "<br>";
echo "Belajar Web <br>";
print 'Belajar MySQL';
echo "<hr>";

//Variabel user
$nama= "Diyan Luthfi";
$kata= "Selamat pagi";
$kata2= "Belajar PHP";
echo 'halo '.$nama.' apa kabar';
//halo selamat pagi pak diyan, silakan belajar PHP hari ini
echo 'halo ' .$kata. ' pak '.$nama.' , silakan' .$kata2. 'hari ini';

//pak diyan bekerja sebagai tentara, beliau tinggal di jakarta. umurnya 24 tahun dengan berat 74.5kg

$nama1= "pak diyan";
$pekerjaan= "sebagai tentara";
$alamat= "di jakarta";
$umur= "24 tahun";
$berat="75.5kg";

echo "<br>";
echo "$nama1 bekerja $pekerjaan, tinggal $alamat, umurnya $umur dengan berat $berat.";
echo "<hr>";
//variabel sistem
echo $_SERVER['SERVER_ADMIN'];
echo $_SERVER['SERVER_PORT'];
echo $_SERVER['DOCUMENT_ROOT'];
echo "<br>";
//$_GET dan $_POST
//VARIABEL KONSTANTA
//define: utk memanggil variabel konstanta
define('PHI',3.14);// phi diameter 3,14
define('PELAJARAN','laravel');
define('DBSERVER', 'localhost');

//cetak:
// soal cetak pelajaran, dbserver dan phi
echo 'Matpel:' .PELAJARAN. '<br>';
echo "<hr>";

//tipe data
$itungstring= "Belajar";
var_dump($itungstring); //string
echo "<hr>";

$angka=12177; //integer
$angka=12.177;//float
var_dump($angka);
var_dump($angka2);
echo "<hr>";

$str="Diyan sedang BElajar DI skADRON 11 aaj";//teks asli
echo "$str";
echo "<br>";

//konversi huruf $str menjadi kapital semua
$besar=strtoupper ($str);
echo "<br>";
$kecil=strtolower ($str);
echo $besar;
echo $kecil;
echo ucwords($str);
echo lcfirst($str);
echo "<br>";
echo "<hr>";
echo "<h3> OPERATOR ARITMATIKA</h3>";
$a=10;
$b=4;
echo $a+$b. '<br>';
echo $a-$b. '<br>';
echo $a*$b. '<br>';
echo $a/$b. '<br>';
echo $a**$b. '<br>';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>php didalam html</title>
</head>
<body>
    <br><hr>
    <h2>sisipkan php kedalam html</h2>
    <?php echo "ini adlah isi dari php";?>
    <?= "ini cara 2 isi dari php menggunakan =";?>
</body>
</html>



