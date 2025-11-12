<html>
    <head>
        <title>Hasil Perhitungan Gaji Karyawan</title>
    </head>
    <body>
        <h1>Hasil Perhitungan Gaji Karyawan</h1>

        <?php
        $jamKerja = $_POST['jamKerja'];
        $golongan = $_POST['golongan'];

        // Upah per jam berdasarkan golongan
        if ($golongan == "A") {
            $upahPerJam = 4000;
        } else if ($golongan == "B") {
            $upahPerJam = 5000;
        } else if ($golongan == "C") {
            $upahPerJam = 6000;
        } else {
            $upahPerJam = 7500;
        }

        $upahLembur = 3000; // Upah lembur

        if ($jamKerja > 48) {
            $jamNormal = 48;
            $jamLembur = $jamKerja - 48;
            $totalGaji = ($jamNormal * $upahPerJam) + ($jamLembur * $upahLembur);
        } else {
            $totalGaji = $jamKerja * $upahPerJam;
        }

        echo "Jumlah jam kerja: $jamKerja jam <br>";
        echo "Golongan: $golongan <br>";
        echo "Total gaji yang diterima: Rp " . $totalGaji;
        ?>
    </body>
</html>
