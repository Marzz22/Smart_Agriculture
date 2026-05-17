<?php
header('Content-Type: application/json');

$host = "127.0.0.1";
$user = "root";
$pass = ""; 
$db   = "kelompok3";

$conn = mysqli_connect($host, $user, $pass, $db);

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Mencari data berdasarkan tanggal di kolom created_at
$query = "SELECT *, DATE(created_at) as tgl, TIME(created_at) as jam FROM sensor WHERE DATE(created_at) = '$date' ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$dataHistory = [];
while ($row = mysqli_fetch_assoc($result)) {
    $dataHistory[] = [
        "tanggal" => $row['tgl'],
        "jam"     => $row['jam'],
        "tanah"   => $row['tanah'],
        "cahaya"  => $row['cahaya'],
        "suhu"    => $row['suhu'],
        "hum"     => $row['hum']
    ];
}

echo json_encode($dataHistory);
mysqli_close($conn);
?>