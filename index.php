<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <title>Jurassic World Map</title>
    <!-- Import font dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">
    <style>
        /* Mengatur style dasar untuk body */
        body {
            font-family: 'Orbitron', sans-serif; /* Menggunakan font Orbitron */
            background-color: #0D0221; /* Warna background gelap */
            color: #00F0FF; /* Warna teks cyan terang */
            margin: 0; /* Menghilangkan margin default */
        }

        /* Mengatur style untuk kontainer peta */
        #map {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 60vh; /* Tinggi 60% dari viewport height */
            border-bottom: 5px solid #ff00eaff; /* Garis bawah dengan warna pink terang */
        }

        /* Mengatur style untuk kontainer konten di bawah peta */
        .content-container {
            position: relative;
            top: 60vh; /* Posisi di bawah peta */
            padding: 20px;
            background-color: rgba(13, 2, 33, 0.8); /* Background semi-transparan */
        }

        /* Mengatur style untuk judul tabel */
        .table-title {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 4em;
            margin-bottom: 20px;
            color: #FF00FF; /* Warna pink terang */
        }

        /* Mengatur style dasar untuk tabel */
        table {
            width: 100%;
            border-collapse: collapse; /* Menyatukan border sel */
            background: black; /* Background hitam */
            border: 2px solid #FF00FF; /* Border pink terang */
        }

        /* Mengatur style untuk sel header dan data */
        th,
        td {
            border: 1px solid #00F0FF; /* Border cyan terang */
            text-align: left;
            padding: 12px;
        }

        /* Mengatur style khusus untuk sel header */
        th {
            background-color: rgba(255, 0, 255, 0.3); /* Background pink semi-transparan */
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2em;
        }

        /* Mengatur style untuk baris genap pada tabel */
        tr:nth-child(even) {
            background-color: rgba(13, 2, 33, 0.6); /* Background gelap semi-transparan */
        }

        /* Mengatur style saat baris di-hover */
        tr:hover {
            background-color: rgba(0, 240, 255, 0.3); /* Background cyan semi-transparan */
        }

        /* Mengatur style untuk link */
        a {
            text-decoration: none; /* Menghilangkan garis bawah */
            color: #00F0FF; /* Warna cyan terang */
            font-weight: bold;
        }

        /* Mengatur style saat link di-hover */
        a:hover {
            color: #FF00FF; /* Warna pink terang */
        }



        /* Animasi untuk elemen mengambang */
        @keyframes float {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) translateX(10px) rotate(5deg);
            }
            100% {
                transform: translateY(0) translateX(0) rotate(0deg);
            }
        }
    </style>
    <!-- Import CSS Leaflet untuk peta -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>
    <!-- Import JavaScript Leaflet untuk peta -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
</head>

<body>
    <!-- Div untuk menampilkan peta -->
    <div id="map"></div>
    <!-- Kontainer untuk konten di bawah peta -->
    <div class="content-container">
    <h2 class="table-title">Data Kecamatan</h2>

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

    // --- PENGAMBILAN DATA ---
    $sql = "SELECT * FROM data_kecamatan"; // Query untuk mengambil semua data dari tabel
    $result = $conn->query($sql); // Menjalankan query
    $data = array(); // Menyiapkan array untuk menampung data

    // --- PENAMPILAN DATA ---
    if ($result->num_rows > 0) { // Jika ada data yang ditemukan
        // Membuat tabel HTML dan header-nya
        echo "<table><tr>\n        <th>Kecamatan</th>\n        <th>Longitude</th>\n        <th>Latitude</th>\n        <th>Luas</th>\n        <th>Jumlah Penduduk</th>\n        <th>Aksi</th>";
        // Melakukan iterasi untuk setiap baris data
        while ($row = $result->fetch_assoc()) {
            $data[] = $row; // Menambahkan data baris ke array $data
            // Menampilkan data dalam baris tabel
            echo "<tr><td>" . $row["kecamatan"] . "</td>" .
                "<td>" . $row["longitude"] . "</td>" .
                "<td>" . $row["latitude"] . "</td>" .
                "<td>" . $row["luas"] . "</td>" .
                "<td align='right'>" . $row["jumlah_penduduk"] . "</td>" .
                "<td><a href=delete.php?id=" . $row["id"] . ">hapus</a> | <a href=edit.php?id=" . $row["id"] . ">edit</a></td>" .
                "</tr>";
        }
        echo "</table>"; // Menutup tabel

    } else {
        echo "0 results"; // Jika tidak ada data
    }

    // Menutup koneksi database
    $conn->close();

    ?>
    </div>

    <script>
        // --- INISIALISASI PETA ---
        // Membuat instance peta dan menampilkannya di div dengan id 'map'
        var map = L.map('map', { zoomControl: false }).setView([-7.7956, 110.3695], 10); // Mengatur view awal ke sekitar Yogyakarta

        // --- BASEMAP LAYERS ---
        // Menambahkan tile layer OpenTopoMap
        var topoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            attribution: 'Map data: &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, <a href="http://viewfinderpanoramas.org">SRTM</a> | Map style: &copy; <a href="https://opentopomap.org">OpenTopoMap</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/">CC-BY-SA</a>)'
        }).addTo(map);

        // Menambahkan tile layer satelit Esri
        var satelliteMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
        });

        // Menambahkan tile layer Stamen Toner
        var parchmentMap = L.tileLayer('https://stamen-tiles-{s}.a.ssl.fastly.net/toner/{z}/{x}/{y}{r}.{ext}', {
            attribution: 'Map tiles by <a href="http://stamen.com">Stamen Design</a>, <a href="http://creativecommons.org/licenses/by/3.0">CC BY 3.0</a> &mdash; Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            subdomains: 'abcd',
            minZoom: 0,
            maxZoom: 20,
            ext: 'png'
        });

        // Objek untuk kontrol layer basemap
        var baseMaps = {
            "Topographic": topoMap,
            "Satellite": satelliteMap,
            "Parchment": parchmentMap
        };

        // Menambahkan kontrol layer ke peta
        L.control.layers(baseMaps).addTo(map);

        // --- MARKER ---
        // Membuat ikon kustom untuk marker
        var locationIcon = L.icon({
            iconUrl: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzAwRjBGRiIgd2lkdGg9IjQ4cHgiIGhlaWdodD0iNDhweCI+PHBhdGggZD0iTTEyIDJDOC4xMyAyIDUgNS4xMyA1IDljMCA1LjI1IDcgMTMgNyAxM3M3LTcuNzUgNy0xM2MwLTMuODctMy4xMy03LTctN3ptMCA5LjVjLTEuMzggMC0yLjUtMS4xMi0yLjUtMi41czEuMTItMi41IDIuNS0yLjUgMi41IDEuMTIgMi41IDIuNS0xLjEyIDIuNS0yLjUgMi41eiIvPjxwYXRoIGQ9Ik0wIDBoMjR2MjRIMHoiIGZpbGw9Im5vbmUiLz48L3N2Zz4=',
            iconSize:     [32, 32],
            iconAnchor:   [16, 32],
            popupAnchor:  [0, -32]
        });

        // Mengambil data lokasi dari PHP dan mengubahnya menjadi objek JavaScript
        var locations = <?php echo json_encode($data); ?>;

        // Melakukan iterasi untuk setiap lokasi dan menambahkan marker ke peta
        locations.forEach(function(location) {
            if (location.latitude && location.longitude) { // Memeriksa apakah ada data latitude dan longitude
                var marker = L.marker([location.latitude, location.longitude], {icon: locationIcon}).addTo(map);
                // Menambahkan tooltip ke marker
                marker.bindTooltip("<b>" + location.kecamatan + "</b><br>Luas: " + location.luas + " km&sup2;<br>Jumlah Penduduk: " + location.jumlah_penduduk).openTooltip();
            }
        });
    </script>
</body>
</html>