<!DOCTYPE html>
<html lang="en">
<head>
  
    <title>Document</title>
</head>
<body>
<from action=""method="get">
    Masukan Umur:
    <input type="number" name="umur">    
     <input type="submit" name="proses" value="proses">
</from>


<?php   
//fungsi IF
//JIKA UMUR LEBIH 60 TAHUN, DAPAT KTP PELANSIA
    //JIKA UMUR LEBIH 50 TAHUN , DAPAT KTP LANSIA
    //JIKA UMUR LEBIH 40 TAHUN, DAPAT KTP DEWASA
    //JIKA UMUR LEBIH 30 TAHUN , DAPAT KTP REMAJA
    //JIKA UMUR LEBIH 20 TAHUN , DAPAT KTP ANAK
    //SELAIN ITU TDK DPT
    if(isset($_GET['prosses'])){// data yang diinput
    $umur= $_GET ['umur'];
if($umur>=60){echo ("anda dapat KTP lansia");}
else if ($umur>=40 && $umur <49){echo ("anda dapat KTP pelansia");}
else if ($umur>=30 ){echo ("anda dapat KTP dewasa");}
else if ($umur>=20 ){echo ("anda dapat KTP remaja");}
else if ($umur>=5 ){echo ("anda dapat KTP anak");}
else { echo ("tidak dapat");}}
?>
<hr>
</body>
</html>
<?php
//SWITCHCASE
$baju='L'; //nilai yang di input
$baju=strtolower($baju); // memasakan nilai input menjadi huruf kecil
switch($baju)
 { case "l":
    echo "lager";
    break;
    case "m":
    echo "medium";
    break;
    default:
    echo "small";}
echo "<hr>";
    $nilai=80;//nilai yang kita input
    switch($nilai){
        case $nilai <=70:
        echo "$nilai: Nilai cukup";
        break;
         case $nilai <=80:
        echo "$nilai: Nilai memuaskan";
        break; 
        case $nilai <=100:
        echo "$nilai: Nilai sangat memuaskan";
        break;
        default:
        echo "Nihil"; }

        echo "<hr>";

        //ternary operator yang hanya memiliki 3 expression
        //jika nilai >5 maka baik, selain itu buruk
$nl=10; //input nilai
if($nl>5){echo "baik";}
else{echo "buruk";}
echo"<hr>";

//fungsi ternary
$nlk=4; //input nilai
echo $nlk>5 ? 'baik' : 'buruk';

    ?>