<html>
    <head>
        <title>Menghitung Gaji Karyawan Honorer</title>
    </head>
    <body>
        <h1>Menghitung Gaji Karyawan Honorer</h1>
        <?php
        $jamKerja = $_POST["jamKerja"];
        $upahPerJam = 2000;
        $upahLembur = 3000;
        $batasJamNormal = 48;

        // Hitung gaji
        if ($jamKerja > $batasJamNormal) {
            $jamLembur = $jamKerja - $batasJamNormal;
            $gaji = ($batasJamNormal * $upahPerJam) + ($jamLembur * $upahLembur);
        } else {
            $gaji = $jamKerja * $upahPerJam;
        }

        // Tampilkan hasil
        echo "<p>Jumlah jam kerja: " . $jamKerja . " jam</p>";
        echo "<p>Total gaji yang diterima: Rp " . $gaji;
        ?>
    </body>
</html>
