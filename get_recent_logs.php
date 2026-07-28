<?php
error_reporting(0);
header('Content-Type: application/json');
require 'koneksi.php';

// Ambil 5 data terbaru dari tabel absensi dan mahasiswa
$sql = "SELECT a.waktu_masuk, m.Nama, a.status 
        FROM absensi a 
        JOIN mahasiswa m ON a.nim = m.Nim 
        ORDER BY a.waktu_masuk DESC LIMIT 5";

$result = $conn->query($sql);
$data = array();

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    // Jika masih kosong
    echo json_encode(["status" => "error", "message" => "Belum ada data"]);
}
?>