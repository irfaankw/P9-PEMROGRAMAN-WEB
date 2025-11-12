<html>
    <head>
        <title>Menentukan Tahun Kabisat</title>
    </head>
    <body>
        <h1>Menentukan Tahun Kabisat</h1>
        <?php
        $tahun = $_POST["tahun"];

        // Cek apakah tahun kabisat atau bukan
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            echo "<p>Tahun " . $tahun . " termasuk tahun kabisat.</p>";
        } else {
            echo "<p>Tahun " . $tahun . " bukan tahun kabisat.</p>";
        }
        ?>
    </body>
</html>
