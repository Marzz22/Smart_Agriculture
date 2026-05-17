<?php
// Koneksi ke Database
$host = "127.0.0.1";
$user = "root";
$pass = ""; 
$db   = "kelompok3";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal");
}

// Ambil data dari URL (GET)
$tanah  = isset($_GET['tanah']) ? $_GET['tanah'] : 0;
$suhu   = isset($_GET['suhu']) ? $_GET['suhu'] : 0;
$cahaya = isset($_GET['cahaya']) ? $_GET['cahaya'] : 0;
$hum    = isset($_GET['hum']) ? $_GET['hum'] : 0;

// Masukkan ke tabel 'sensor' (sesuai nama tabel di phpMyAdmin kamu)
// Kolom created_at biasanya terisi otomatis (CURRENT_TIMESTAMP)
$sql = "INSERT INTO sensor (tanah, suhu, cahaya, hum) VALUES ('$tanah', '$suhu', '$cahaya', '$hum')";

if (mysqli_query($conn, $sql)) {
    echo "Data Berhasil Disimpan";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>