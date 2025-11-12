<html>
    <head>
        <title>Menghitung Gaji Karyawan Berdasarkan Golongan</title>
    </head>
    <body>
        <h1>Menghitung Gaji Karyawan Berdasarkan Golongan</h1>
        <form action="TUGAS3PROSES.php" method="post">
            <table>
                <tr>
                    <td>Masukkan jumlah jam kerja per minggu</td>
                    <td>:</td>
                    <td><input type="text" name="jamKerja" id="jamKerja"></td>
                </tr>
                <tr>
                    <td>Pilih Golongan</td>
                    <td>:</td>
                    <td>
                        <select name="golongan" id="golongan">
                            <option value="A">A - Rp 4.000/jam</option>
                            <option value="B">B - Rp 5.000/jam</option>
                            <option value="C">C - Rp 6.000/jam</option>
                            <option value="D">D - Rp 7.500/jam</option>
                        </select>
                    </td>
                </tr>
            </table>
            <input type="submit" value="submit" name="submit">
            <input type="reset" value="reset" name="reset">
        </form>
    </body>
</html>
