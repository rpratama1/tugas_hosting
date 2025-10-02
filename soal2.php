<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Soal 2</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<h2>Soal 2: Login</h2>
<a href="index.php">⬅ Kembali ke Menu Utama</a><br><br>
<form method="post">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit" name="login">Login</button>
</form>
<?php
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    if ($user == "admin" && $pass == "12345") {
        echo "<p style='color:green'>Login Berhasil</p>";
    } else {
        echo "<p style='color:red'>Login Gagal</p>";
    }
}
?>
</body>
</html>
