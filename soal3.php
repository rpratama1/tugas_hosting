<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Soal 3</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<h2>Soal 3: Cek Bilangan</h2>
<a href="index.php">⬅ Kembali ke Menu Utama</a><br><br>
<form method="post">
    Masukkan bilangan: <input type="number" name="angka"><br>
    <button type="submit" name="cek3">Cek</button>
</form>
<?php
if (isset($_POST['cek3'])) {
    $angka = $_POST['angka'];
    if ($angka > 0) $hasil = "Positif";
    elseif ($angka < 0) $hasil = "Negatif";
    else $hasil = "Nol";
    echo "<p>Bilangan $angka adalah <b>$hasil</b></p>";
}
?>
</body>
</html>
