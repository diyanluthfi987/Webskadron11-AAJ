<?php
session_start();
if(!$_SESSION['usersesi']){
    header('location: latian-6.php');}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Selamat Datang di Web Pusinfolahta TNI 2026</h1>

<br>

<form action="" method="post">
    <input type="submit" name="logout" value="logout">
</form>

<?php
if (isset($_POST['logout'])) {
    unset($_SESSION['usersesi']);//mengakhir sesi logi
    header('location: tentanglogin.php');
}
?>
</body>
</html>