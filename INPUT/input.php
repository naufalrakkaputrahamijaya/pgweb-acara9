<?php

// --- PENGAMBILAN DATA DARI FORM ---
// Mengambil data yang dikirim dari form index.html menggunakan metode POST
$kecamatan = $_POST['kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];

// --- VALIDASI DATA ---
// Memeriksa apakah ada field yang kosong
if (empty($kecamatan) || empty($longitude) || empty($latitude) || empty($luas) || empty($jumlah_penduduk)) {
    die("Error: All fields are required."); // Jika ada, hentikan eksekusi dan tampilkan error
}

// Memeriksa apakah luas adalah angka positif
if (!is_numeric($luas) || $luas <= 0) {
    die("Error: Luas harus berupa angka positif.");
}

// Memeriksa apakah jumlah penduduk adalah angka positif
if (!is_numeric($jumlah_penduduk) || $jumlah_penduduk <= 0) {
    die("Error: Jumlah penduduk harus berupa angka positif.");
}

// Memeriksa apakah longitude adalah angka
if (!is_numeric($longitude)) {
    die("Error: Longitude harus berupa angka.");
}

// Memeriksa apakah latitude adalah angka
if (!is_numeric($latitude)) {
    die("Error: Latitude harus berupa angka.");
}

// --- KONEKSI DATABASE ---
// Konfigurasi untuk koneksi ke database
$servername = 'localhost'; // Nama server
$username = 'root'; // Username database
$password = ""; // Password database
$dbname = "pgweb8"; // Nama database

// Membuat koneksi baru
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); // Jika gagal, hentikan eksekusi dan tampilkan error
}

// --- PROSES INSERT DATA ---
// Cek apakah data kecamatan sudah ada di database untuk menghindari duplikasi
$check_sql = "SELECT * FROM data_kecamatan WHERE kecamatan = '$kecamatan'";
$check_result = $conn->query($check_sql);

// Jika data sudah ada
if ($check_result->num_rows > 0) {
    echo "Error: Kecamatan '$kecamatan' already exists.";
} else {
    // Jika data belum ada, lakukan proses insert
    $sql = "INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas, jumlah_penduduk) VALUES ('$kecamatan', '$longitude', '$latitude', '$luas', '$jumlah_penduduk')";

    // Menjalankan query insert dan memeriksa keberhasilannya
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        // Jika berhasil, redirect ke halaman utama
        header("Location: ../index.php");
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Menutup koneksi database
$conn->close();