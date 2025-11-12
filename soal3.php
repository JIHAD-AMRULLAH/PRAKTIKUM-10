<html>
<head>
    <title>Menghitung Upah Berdasarkan Golongan</title>
</head>
<body>
    <h2>Menghitung Upah Karyawan Berdasarkan Golongan</h2>
    <form method="post" action="">
        Jumlah jam kerja: <input type="text" name="jam"><br>
        Pilih golongan:
        <select name="golongan">
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select>
        <input type="submit" name="submit" value="Hitung">
    </form>

    <?php
    if (isset($_POST['jam'])) {
        $jam = $_POST['jam'];
        $golongan = $_POST['golongan'];
        $upah_lembur = 3000;

        switch ($golongan) {
            case "A": $upah_per_jam = 4000; break;
            case "B": $upah_per_jam = 5000; break;
            case "C": $upah_per_jam = 6000; break;
            case "D": $upah_per_jam = 7500; break;
        }

        if ($jam > 48) {
            $lembur = $jam - 48;
            $total_upah = (48 * $upah_per_jam) + ($lembur * $upah_lembur);
        } else {
            $total_upah = $jam * $upah_per_jam;
        }

        echo "<p>Golongan: $golongan</p>";
        echo "<p>Jam kerja: $jam jam</p>";
        echo "<p>Total upah: Rp. " . number_format($total_upah, 0, ',', '.') . "</p>";
    }
    ?>
</body>
</html>
