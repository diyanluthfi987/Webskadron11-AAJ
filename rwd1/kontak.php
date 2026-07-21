<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontak Kami</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
}

.container{
    width:90%;
    max-width:1100px;
    margin:30px auto;
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.kontak, .maps{
    flex:1;
    min-width:350px;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.2);
}

h2{
    color:#0066cc;
    margin-top:0;
}

input, textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#0066cc;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#004b99;
}

.info{
    margin-top:20px;
    line-height:1.8;
}
</style>
</head>
<body>

<div class="container">

    <div class="kontak">
        <h2>Hubungi Kami</h2>

        <?php
        if(isset($_POST['kirim'])){
            $nama  = htmlspecialchars($_POST['nama']);
            $email = htmlspecialchars($_POST['email']);
            $pesan = htmlspecialchars($_POST['pesan']);

            echo "<p style='color:green;'>
            Terima kasih <b>$nama</b>, pesan Anda telah diterima.
            </p>";
        }
        ?>

        <form method="post">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>

            <input type="email" name="email" placeholder="Email" required>

            <textarea name="pesan" rows="5" placeholder="Tulis pesan..." required></textarea>

            <button type="submit" name="kirim">Kirim Pesan</button>
        </form>

        <div class="info">
            <b>Alamat:</b><br>
            Skadron 11 Amur Amara Jaya<br><br>

            <b>Telepon:</b><br>
            0812-3456-7890<br><br>

            <b>Email:</b><br>
            info@domain.com
        </div>
    </div>

    <div class="maps">
        <h2>Lokasi Kami</h2>

        <iframe
            src="https://www.google.com/maps?q=Monas+Jakarta&output=embed"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
        </iframe>

    </div>

</div>

</body>
</html>