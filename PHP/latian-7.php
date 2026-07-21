<?php
$a=$_GET['a'];
$b=$_GET['b'];
$hasil= $_GET['hasil'];
$tombol= $_GET['proses'];


if(isset($tombol)){
    if($tombol == 'tambah'){ 
            $hasil= $a + $b;
        }
     else if($tombol == 'kurang'){
            $hasil= $a-$b;
            }
     else if($tombol == 'perkalian'){
            $hasil= $a*$b;
            }else if($tombol == 'pembagian'){
            $hasil= $a/$b;
            }
     else{$hasil = 0;
     }}   
?>



<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>kalkulator</title>
</head>
<body>
    <form action="" method="get">
        angka 1:<input type="text" name="a">
        angka 2:<input type="text" name="b">
        hasil:<input type="text" value="<?= $hasil?>">
        <hr>
        <button type="submit" name="proses" value="tambah">+</button>
        <button type="submit" name="proses" value="kurang">-</button>
        <button type="submit" name="proses" value="perkalian">x</button>
        <button type="submit" name="proses" value="pembagian">&#247</button>
        <input type="reset" value="clear">
</form>
</body>
</body>
</html>