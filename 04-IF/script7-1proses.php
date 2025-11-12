<html>
    <head>
        <title>Mencari Bilangan Terbesar dari 3 Bilangan</title>
    </head>
    <body>
        <h1>Mencari Bilangan Terbesar dari 3 Bilangan</h1>
        <?php
        $bilangan1 = $_POST["bil1"]; // Membaca input bilangan pertama
        $bilangan2 = $_POST["bil2"]; // Membaca input bilangan kedua
        $bilangan3 = $_POST["bil3"]; // Membaca input bilangan ketiga
        
        // Cara ke-1
        // Idenya adalah mencari bilangan x yang terbesar dari bil1 dan bil2, lalu x dibandingkan dengan
        // bilangan ke-3. Jika x > dari bil3, maka x dari semua bilangan. Jika tidak, maka bil3 sebagai max nya 

        if ($bilangan1 > $bilangan2) {
            $maxSementara = $bilangan1;
        } else {
            $maxSementara = $bilangan2;
        } if ($bilangan3 > $maxSementara) {
            $maxAkhir = $bilangan3;
        } else {
            $maxAkhir = $maxSementara;
        }
        echo "<p>Nilai maksimum dari ". $bilangan1 .", ".$bilangan2.", dan ". $bilangan3 ." adalah: " . $maxAkhir . "</p>";
        
        // Cara ke-2
        // Idenya adalah langsung membandingkan masing-masing bilangan dengan bilangan yang lain.
        // Misal: Jika bil1 > bil2 dan bil1 > bil3, maka max adalah bil1.

        if (($bilangan1 > $bilangan2) && ($bilangan1 > $bilangan3)) {
            $maxAkhir = $bilangan1;
        } else {
            if (($bilangan2 > $bilangan1) && ($bilangan2 > $bilangan3)) {
                $maxAkhir = $bilangan2;
            } else {
                if (($bilangan3 > $bilangan1) && ($bilangan3 > $bilangan2)) {
                    $maxAkhir = $bilangan3;
                }
            }
        }
        echo "<p>Nilai maksimum dari " . $bilangan1 . ", " . $bilangan2 . ", dan " . $bilangan3 . " adalah: " . $maxAkhir . "</p>"; 

        // Cara ke-3
        // Idenya hampir sama dengan cara ke-1, tapi tidak dengan mencari max sementara.

        if ($bilangan1 > $bilangan2) {
            if ($bilangan1 > $bilangan3) {
                $maxAkhir = $bilangan1;
            } else {
                $maxAkhir = $bilangan3;
            }
        } else {
            if ($bilangan1 > $bilangan3) {
                $maxAkhir = $bilangan2;
            } else {
                $maxAkhir = $bilangan3;
            }
        }
        echo "<p>Nilai maksimum dari " . $bilangan1 . ", " . $bilangan2 . ", dan " . $bilangan3 . " adalah: " . $maxAkhir . "</p>"; 
        ?>
    </body>
</html>