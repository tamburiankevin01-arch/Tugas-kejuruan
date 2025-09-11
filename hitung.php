<?php
// Ambil data dari tabungan.html
$awal  = $_POST['awal'];
$bunga = $_POST['bunga'] / 100;
$admin = $_POST['admin'];

// Hitung total
$total = $awal + ($awal * $bunga) - $admin;
?>

