<?php
$siswa= "Diyan";
$matkul= "PHP";
$nilai= 80; //nilai yg di input

//jika nilainya >60. ket:LULUS, selain itu ket: GAGAL
//Ternary

$ket= ($nilai>=60) ? "LULUS":"GAGAL";
//cetak hasil input
echo $siswa. '<br>';
echo $matkul. '<br>';
echo $nilai. '<br>';
echo $ket. '<br>';


//Fungsi IF
//jika nilainya >=85 dan <=100 grade A
//jika nilainya >=75 dan <85 Grade B
//jika nilainya >=60 dan <75 Grade C
//jika nilainya >=50 dan <60 Grade D
//selain itu Grade E
// Fungsi IF


$nilai =85;
if ($nilai >= 85 && $nilai <= 100) {
    $grade = "A";
} else if ($nilai >= 75 && $nilai < 85) {
    $grade = "B";
} else if ($nilai >= 60 && $nilai < 75) {
    $grade = "C";
} else if ($nilai >= 50 && $nilai < 60) {
    $grade = "D";
} else {
    $grade = "E";
}
echo "Nilai : $nilai <br>";
echo "Grade : $grade";?>

//Fungsi Switchcase
//jika Grade A maka Predikat Sangat Memuaskan
//jika Grade B maka Predikat Memuaskan
//jika Grade C maka Predikat Cukup
//jika Grade D maka Predikat Kurang
//selain itu Predikat Hancur
<?php
echo "<hr>";
switch($grade){
    case "A":
        $predikat = "Sangat Memuaskan";
        break;
    case "B":
        $predikat = "Memuaskan";
        break;
    case "C":
        $predikat = "Cukup";
        break;
    case "D":
        $predikat = "Kurang";
        break;
    default:
        $predikat = "Hancur";
        break;}
echo "Nilai : $nilai <br>";
echo "Grade : $grade <br>";
echo "Predikat : $predikat";?>