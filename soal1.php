<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Soal 1: Status Kelulusan</h2>
<a href="index.php">⬅ Kembali ke Menu Utama</a><br><br>
<form method="post">
    NPM: <input type="text" name="npm"><br>
    Nama: <input type="text" name="nama"><br>
    Nilai: <input type="number" name="nilai"><br>
    <button type="submit" name="cek1">Cek</button>
</form>
<?php
if (isset($_POST['cek1'])) {
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];
    $status = ($nilai >= 60) ? "LULUS" : "TIDAK LULUS";
    echo "<p>NPM: $npm<br>Nama: $nama<br>Nilai: $nilai<br>Status: <b>$status</b></p>";
}
?>
</body>
</html>
