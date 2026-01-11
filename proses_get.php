<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input GET</title>
</head>
<body>

    <h2>Data yang Dikirim dengan Metode GET</h2>

    <?php
        echo "NIM : " . $_GET['nim'] . "<br>";
        echo "Nama : " . $_GET['nama'] . "<br>";
        echo "Tempat Lahir : " . $_GET['tempat_lahir'] . "<br>";
        echo "Tanggal Lahir : " . $_GET['tanggal_lahir'] . "<br>";
        echo "Alamat : " . $_GET['alamat'] . "<br>";

        /* ---- Menampilkan Kota menggunakan IF ---- */
        $kota = $_GET['kota'];

        if ($kota == "Semarang") {
            echo "Kota : Semarang<br>";
        } elseif ($kota == "Solo") {
            echo "Kota : Solo<br>";
        } elseif ($kota == "Salatiga") {
            echo "Kota : Salatiga<br>";
        } elseif ($kota == "Kudus") {
            echo "Kota : Kudus<br>";
        } else {
            echo "Kota : Pekalongan<br>";
        }

        /* ---- Menampilkan Jenis Kelamin menggunakan IF ---- */
        $jk = $_GET['jk'];

        if ($jk == "Laki-laki") {
            echo "Jenis Kelamin : Laki-laki<br>";
        } else {
            echo "Jenis Kelamin : Perempuan<br>";
        }

        echo "Email : " . $_GET['email'] . "<br>";
        
        /* ************************************************* */
        /* ---- TAMBAHAN KODE UNTUK DATA BARU ---- */
        /* ************************************************* */
        echo "<hr>";
        echo "<h3>Hasil Data Tambahan:</h3>";
        
        // a. No HP
        echo "No HP : " . $_GET['no_hp'] . "<br>";
        
        // b. Umur
        echo "Umur : " . $_GET['umur'] . " tahun<br>";
        
        // c. Status
        // Karena input type="radio" hanya mengirim satu nilai, bisa langsung ditampilkan
        echo "Status : " . $_GET['status'] . "<br>";
        
        // d. Hobi (Checkbox)
        // Checkbox dikirim sebagai array, perlu perulangan untuk menampilkannya
        if (isset($_GET['hobi'])) {
            $hobi_arr = $_GET['hobi'];
            echo "Hobi : <ul>";
            foreach ($hobi_arr as $hobi) {
                echo "<li>" . $hobi . "</li>";
            }
            echo "</ul>";
        } else {
            echo "Hobi : Tidak ada hobi yang dipilih.<br>";
        }
    ?>

</body>
</html>