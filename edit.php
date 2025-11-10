<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kecamatan</title>
    <!-- Import font dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">
    <style>
        /* Mengatur style dasar untuk body */
        body {
            font-family: 'Orbitron', sans-serif; /* Menggunakan font Orbitron */
            background-color: #0D0221; /* Warna background gelap */
            background-image: url('https://wallpapercave.com/wp/wp2742923.jpg'); /* Gambar background futuristik */
            color: #00F0FF; /* Warna teks cyan terang */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        /* Mengatur style untuk kontainer form */
        .container {
            width: 50%;
            padding: 40px;
            background-color: rgba(13, 2, 33, 0.8); /* Background semi-transparan */
            border: 2px solid #FF00FF; /* Border pink terang */
            border-radius: 10px;
        }
        /* Mengatur style untuk judul form */
        h2 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 30px;
            color: #FF00FF; /* Warna pink terang */
        }
        /* Mengatur style untuk tabel di dalam form */
        table {
            width: 100%;
        }
        /* Mengatur style untuk sel tabel */
        td {
            padding: 10px 0;
        }
        /* Mengatur style untuk input teks */
        input[type="text"] {
            width: 100%;
            padding: 12px;
            background-color: rgba(0, 240, 255, 0.1); /* Background cyan semi-transparan */
            border: 1px solid #FF00FF; /* Border pink terang */
            color: #00F0FF; /* Warna teks cyan terang */
            border-radius: 5px;
            box-sizing: border-box;
            font-family: 'Orbitron', sans-serif;
            font-size: 1em;
        }
        /* Mengatur style untuk tombol submit */
        input[type="submit"] {
            background-color: #FF00FF; /* Background pink terang */
            color: #0D0221; /* Warna teks gelap */
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2em;
            float: right;
            transition: background-color 0.3s;
        }
        /* Mengatur style saat tombol submit di-hover */
        input[type="submit"]:hover {
            background-color: #00F0FF; /* Background cyan terang */
            color: #0D0221; /* Warna teks gelap */
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Edit Data Kecamatan</h2>

        <?php
        // --- KONEKSI DATABASE ---
        $servername = "localhost"; // Nama server database
        $username = "root"; // Username database
        $password = ""; // Password database
        $dbname = "pgweb8"; // Nama database

        // Membuat koneksi baru ke database
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Memeriksa apakah koneksi berhasil
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error); // Jika gagal, hentikan eksekusi dan tampilkan error
        }

        // --- PENGAMBILAN DATA UNTUK DIEDIT ---
        $id = $_GET['id']; // Mengambil id dari URL
        $sql = "SELECT * FROM data_kecamatan WHERE id=$id"; // Query untuk mengambil data berdasarkan id
        $result = $conn->query($sql); // Menjalankan query
        $row = $result->fetch_assoc(); // Mengambil hasil query sebagai array asosiatif
        ?>

        <!-- Form untuk mengirim data yang akan diupdate ke update.php -->
        <form action="update.php" method="post">
            <!-- Input tersembunyi untuk menyimpan id -->
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <table>
                <tr>
                    <td>Kecamatan</td>
                    <td><input type="text" name="kecamatan" value="<?php echo $row['kecamatan']; ?>"></td>
                </tr>
                <tr>
                    <td>Longitude</td>
                    <td><input type="text" name="longitude" value="<?php echo $row['longitude']; ?>"></td>
                </tr>
                <tr>
                    <td>Latitude</td>
                    <td><input type="text" name="latitude" value="<?php echo $row['latitude']; ?>"></td>
                </tr>
                <tr>
                    <td>Luas</td>
                    <td><input type="text" name="luas" value="<?php echo $row['luas']; ?>"></td>
                </tr>
                <tr>
                    <td>Jumlah Penduduk</td>
                    <td><input type="text" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Update"></td>
                </tr>
            </table>
        </form>
    </div>
</body>

</html>