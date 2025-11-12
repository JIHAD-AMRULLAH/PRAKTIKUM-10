<html>
<head>
    <title>Cek Tahun Kabisat</title>
</head>
<body>
    <h2>Menentukan Tahun Kabisat</h2>
    <form method="post" action="">
        Masukkan Tahun: <input type="text" name="tahun">
        <input type="submit" name="submit" value="Cek">
    </form>

    <?php
    if (isset($_POST['tahun'])) {
        $tahun = $_POST['tahun'];
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            echo "<p>Tahun $tahun adalah tahun kabisat.</p>";
        } else {
            echo "<p>Tahun $tahun bukan tahun kabisat.</p>";
        }
    }
    ?>
</body>
</html>
