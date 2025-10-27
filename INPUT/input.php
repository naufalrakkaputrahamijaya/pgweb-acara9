<?php

$kecamatan = $_POST['kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];

//konfigurasi database
$servername = 'localhost';
$username = 'root';
$password = "";
$dbname = "pgweb8";

//membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

//cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas, jumlah_penduduk) VALUES ('$kecamatan', '$longitude', '$latitude', '$luas', '$jumlah_penduduk')";

//menyimpan ke database dan mengecek keberhasilannya
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

//menutup koneksi
$conn->close();

header(header: "Location: index.html");

?>
<?php
?>