<?php
    if (isset($_POST['hitung'])) {
        $nama = $_POST['nama'];
        $bayar_per_7jam = 50000;
        $jam_lembur = 2 + 3; // total 5 jam lembur
        $lembur_per_jam = 20000;
        $hari_kerja = 5;

        $gaji_pokok = $bayar_per_7jam * $hari_kerja;
        $gaji_lembur = $jam_lembur * $lembur_per_jam;
        $total_gaji = $gaji_pokok + $gaji_lembur;

        echo "<h3>Rincian Gaji</h3>";
        echo "Nama: $nama<br>";
        echo "Gaji Pokok (5 hari kerja): Rp " . number_format($gaji_pokok, 0, ',', '.') . "<br>";
        echo "Gaji Lembur (5 jam): Rp " . number_format($gaji_lembur, 0, ',', '.') . "<br>";
        echo "<strong>Total Gaji: Rp " . number_format($total_gaji, 0, ',', '.') . "</strong>";
    }
    ?>