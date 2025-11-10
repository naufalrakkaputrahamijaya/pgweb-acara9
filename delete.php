<?php
// --- PENGAMBILAN ID ---
// Mengambil nilai 'id' dari URL (query string)
$id = $_GET['id'];

// --- KONEKSI DATABASE ---
// Sesuaikan dengan pengaturan MySQL Anda
$servername = "localhost";    // Nama server database
$username = "root";           // Username database
$password = "";               // Password database
$dbname = "pgweb8";           // Nama database

// Membuat koneksi baru ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa apakah koneksi berhasil
if ($conn->connect_error) {
    // Jika gagal, hentikan eksekusi dan tampilkan pesan error
    die("Connection failed: " . $conn->connect_error);
}

// --- PROSES HAPUS DATA ---
// Query SQL untuk menghapus data dari tabel 'data_kecamatan' berdasarkan id
$sql = "DELETE FROM data_kecamatan WHERE id = $id";

// Menjalankan query dan memeriksa apakah berhasil
if ($conn->query($sql) === TRUE) {
    // Jika berhasil, tampilkan notifikasi sukses dan redirect ke halaman utama
    echo "<script>alert('Record with id = $id deleted successfully'); window.location.href = 'index.php';</script>";
} else {
    // Jika gagal, tampilkan notifikasi error dan redirect ke halaman utama
    echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "'); window.location.href = 'index.php';</script>";
}

// Menutup koneksi database
$conn->close();

?>
