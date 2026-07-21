<?php
//pengulangan angka 1 s/d 50

for($x=1; $x<= 50; $x++) {echo $x. "<br>";}
//$x++=> $x=$x+1
echo"<hr>";
for ($x = 10; $x>= 1; $x--){echo $x. "<br>";}


echo"<hr>";
for ($y=1;$y<=10;$y++){
    echo "<input type='radio' name='jumlah' value'$y'>";
}

echo "<hr>";
?>
<select name ="tgl">
<option value="">tanggal</option>
<?php
for($tgl=1; $tgl<=31;$tgl++){ echo "<option value=$tgl>$tgl</option>";}

?>
</select>
