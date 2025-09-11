<?php
// Ambil input dari rental.html
$hari = $_POST['hari'];

// Biaya tetap
$sewaMobil = 300000 * $hari;
$sopir     = 150000 * $hari;
$asuransi  = 50000; // hanya sekali per sewa

// Total biaya
$total = $sewaMobil + $sopir + $asuransi;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Rental Mobil</title>
</head>
<body>
  <h2>Hasil Perhitungan Biaya Rental</h2>

  <p>Lama Sewa : <?= $hari ?> hari</p>
  <p>Biaya Sewa Mobil : Rp <?= number_format($sewaMobil, 0, ",", "."); ?></p>
  <p>Biaya Sopir : Rp <?= number_format($sopir, 0, ",", "."); ?></p>
  <p>Asuransi : Rp <?= number_format($asuransi, 0, ",", "."); ?></p>

  <hr>
  <h3>Total Biaya Rental : Rp <?= number_format($total, 0, ",", "."); ?></h3>

  <br>
  <a href="TugasIbuRatna2.html">🔄 Hitung Lagi</a>
</body>
</html>