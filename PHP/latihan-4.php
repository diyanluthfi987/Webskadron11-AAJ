<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Belajar Form</title>
  </head>
  <body>
    <form action="#" method="post" enctype="multipart/form-data">
      <h2 align="center">
        Formulir Personil Pelatihan<br /><i>Pusinfolahta TNI TA 2026</i>
      </h2>
      <table border="1" align="center" celpadding="5" cellspacing="1">
        <tr bgcolor="yellow" align="center">
          <td colspan="2">Personil 2026</td>
          <!-- <td></td> -->
        </tr>
        <tr>
          <td><label>NRP:</label></td>
          <td><input type="text" name="nrp" placeholder="isikan nrp.."required /></td>
        </tr>
        <tr>
          <td><label>Nama:</label></td>
          <td>
            <input type="text" name="nama" placeholder="nama lengkap anda.." />
          </td>
        </tr>           
        <tr>
            <td><label for="">Tempat Lahir</label></td>
            <td> <input type="text" name="lahir" size="44"></td>
        </tr>
        <tr>
            <td><label for="">Tanggal Lahir</label></td>
            <td><input type="date" name="tgl"></td>
        </tr>
        <tr>
            <td><label for="">Jenis Kelamin</label></td>
            <td>
                <input type="radio" name="jk" value="L">Laki-Laki<br>
                <input type="radio" name="jk" value="P">Perempuan</td>
        </tr>
            <td><label for="">Pangkat/Gol</label></td>
            <td>
                 <select name="pangkat">
                    <option value="">Pangkat/Gol?</option>
                    <option value="pa">PA</option>
                    <option value="ba">BA</option>
                    <option value="ta">TA</option>
                    <option value="pns">PNS</option>
                </select>      
            </td>
        </tr>   
        <tr>
            <td><label for="">Hobi</label></td>
            <td>
                <input type="checkbox" name="hobi[]" value="futsal">Futsal<br>
                <input type="checkbox" name="hobi[]" value="badmintoon">Badmintoon<br>
                <input type="checkbox" name="hobi[]" value="renang">Berenang<br>
                <input type="checkbox" name="hobi[]" value="basket">Bola Basket          
            </td>
        </tr>  
         <tr>
            <td><label for="">Komentar</label></td>
            <td><textarea name="komentar" cols="35" rows="10"></textarea></td>
        </tr>
         <tr>
            <td><label for="">Foto</label></td>
            <td><input type="file" name="upload"></td>
        </tr> 
        <tr bgcolor="yellow" align="center">
            <th colspan="2">
                <input type="submit" name="proses" value="Simpan">&nbsp;
                <input type="reset" name="unproses" value="Batal">
            </th>    
            <!--<th></th>-->
        </tr>           
    </table>
    </form>
    <p align="left" id="down"></p>
</body>
</html>
<!-- scrip untk cetak hsil input from -->
 <?php
    echo $_POST['nrp']. '<br>';
    echo $_POST['nama']. '<br>';
    echo $_POST['tgl']. '<br>';
    echo $_POST['pangkat']. '<br>';
    echo $_POST['jk']. '<br>';
    // echo $_POST['hobi']. '<br>';
    // echo $_POST['komentar']. '<br>';
    // echo $_POST['foto']. '<br>' ;
    //error_reporting(0);// untuk menghilankan tulisan error_reporting


    $hobi= $_POST['hobi'];
    foreach ($hobi as $value){echo "$value,";}
    echo '<br>';
    echo $_POST['komentar']. '<br>';
    $foto = $_FILES['upload']['name'];
    $tmp=$_FILES['upload']['tmp_name'];
    echo "foto : ".$foto. "<br><br>";

    move_uploaded_file($tmp, "upload/".$foto);
    echo "<img src='upload/$foto' width='400'>";
    
    ?>