<?php
header('Content-Type: application/json');

$host = "127.0.0.1";
$user = "root";
$pass = ""; 
$db   = "kelompok3";

$conn = mysqli_connect($host, $user, $pass, $db);

// Ambil 1 data terbaru dari tabel 'sensor'
$query = "SELECT *, UNIX_TIMESTAMP(created_at) as ts FROM sensor ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($row) {
    echo json_encode([
        "tanah"     => $row['tanah'],
        "suhu"      => $row['suhu'],
        "cahaya"    => $row['cahaya'],
        "hum"       => $row['hum'],
        "timestamp" => $row['ts']
    ]);
}

mysqli_close($conn);
?>