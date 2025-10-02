<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Soal 4</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Soal 4: Grade Nilai</h2>
<a href="index.php">⬅ Kembali ke Menu Utama</a><br><br>
<form method="post">
    NPM: <input type="text" name="npm"><br>
    Nama: <input type="text" name="nama"><br>
    Nilai: <input type="number" name="nilai"><br>
    <button type="submit" name="cek4">Cek Grade</button>
</form>
<?php
if (isset($_POST['cek4'])) {
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];
    if ($nilai >= 80) $grade = "A";
    elseif ($nilai >= 70) $grade = "B";
    elseif ($nilai >= 60) $grade = "C";
    elseif ($nilai >= 50) $grade = "D";
    else $grade = "E";
    echo "<p>NPM: $npm<br>Nama: $nama<br>Nilai: $nilai<br>Grade: <b>$grade</b></p>";
}
?>
</body>
</html>
