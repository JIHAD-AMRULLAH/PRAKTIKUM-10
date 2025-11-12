<html>
<head>
    <title>Menentukan Jumlah Hari dalam Bulan</title>
</head>
<body>
    <h2>Menentukan Jumlah Hari dalam Bulan</h2>
    <form method="post" action="">
        Masukkan angka bulan (1-12): <input type="text" name="bulan">
        <input type="submit" name="submit" value="Cek">
    </form>

    <?php
    if (isset($_POST['bulan'])) {
        $bulan = $_POST['bulan'];

        switch ($bulan) {
            case 1: case 3: case 5: case 7: case 8: case 10: case 12:
                $hari = 31; break;
            case 4: case 6: case 9: case 11:
                $hari = 30; break;
            case 2:
                $hari = 28; break;
            default:
                $hari = "Tidak valid";
        }

        echo "<p>Bulan ke-$bulan memiliki $hari hari.</p>";
    }
    ?>
</body>
</html>
