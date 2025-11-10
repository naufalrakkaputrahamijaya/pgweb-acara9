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

// --- PENGAMBILAN DATA DARI FORM ---
// Mengambil data yang dikirim dari form edit.php menggunakan metode POST
$id = $_POST['id'];
$kecamatan = $_POST['kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];

// --- PROSES UPDATE DATA ---
// Query SQL untuk mengupdate data di tabel 'data_kecamatan' berdasarkan id
$sql = "UPDATE data_kecamatan SET kecamatan='$kecamatan', longitude='$longitude', latitude='$latitude', luas='$luas', jumlah_penduduk='$jumlah_penduduk' WHERE id=$id";

// Menjalankan query dan memeriksa apakah berhasil
if ($conn->query($sql) === TRUE) {
    // Jika berhasil, redirect ke halaman utama
    header("Location: index.php");
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error updating record: " . $conn->error;
}

// Menutup koneksi database
$conn->close();
?>