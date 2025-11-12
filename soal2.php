<html>
<head>
    <title>Menghitung Upah Mingguan</title>
</head>
<body>
    <h2>Menghitung Upah Mingguan Karyawan</h2>
    <form method="post" action="">
        Jumlah jam kerja: <input type="text" name="jam">
        <input type="submit" name="submit" value="Hitung">
    </form>

    <?php
    if (isset($_POST['jam'])) {
        $jam = $_POST['jam'];
        $upah_per_jam = 2000;
        $upah_lembur = 3000;

        if ($jam > 48) {
            $lembur = $jam - 48;
            $total_upah = (48 * $upah_per_jam) + ($lembur * $upah_lembur);
        } else {
            $total_upah = $jam * $upah_per_jam;
        }

        echo "<p>Jumlah jam kerja: $jam jam</p>";
        echo "<p>Total upah: Rp. " . number_format($total_upah, 0, ',', '.') . "</p>";
    }
    ?>
</body>
</html>
