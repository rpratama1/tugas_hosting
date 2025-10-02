<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Soal 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Soal 6: Faktorial</h2>
<a href="index.php">⬅ Kembali ke Menu Utama</a><br><br>
<form method="post">
    Masukkan angka: <input type="number" name="angka"><br>
    <button type="submit" name="cek6">Hitung Faktorial</button>
</form>
<?php
    if (isset($_POST['cek6'])) {
        $angka = $_POST['angka'];
        $hasil = 1;
        $i = 1;
        $proses = "";

        // perulangan while
        while ($i <= $angka) {
            $hasil *= $i;
            $proses .= $i; 
            if ($i < $angka) {
                $proses .= " × ";
            }
            $i++;
        }

        echo "<div class='result'>
                <b>Hasil Faktorial:</b><br>
                $angka! = $proses = <b>$hasil</b>
              </div>";
    }
    ?>
</body>
</html>
