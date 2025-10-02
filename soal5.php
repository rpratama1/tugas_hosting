<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Soal 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Soal 5: Bilangan Ganjil & Genap</h2>
<a href="index.php">⬅ Kembali ke Menu Utama</a><br><br>
<form method="post">
    Bilangan Awal: <input type="number" name="awal"><br>
    Bilangan Akhir: <input type="number" name="akhir"><br>
    <button type="submit" name="cek5">Tampilkan</button>
</form>
<?php
if (isset($_POST['cek5'])) {
    $awal = $_POST['awal'];
    $akhir = $_POST['akhir'];
    echo "<table border='1' cellpadding='5'><tr><th>Ganjil</th><th>Genap</th></tr>";
    for ($i = $awal; $i <= $akhir; $i++) {
        echo "<tr>";
        if ($i % 2 == 0) echo "<td></td><td>$i</td>";
        else echo "<td>$i</td><td></td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>
</body>
</html>
