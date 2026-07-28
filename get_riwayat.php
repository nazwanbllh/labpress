<?php
header('Content-Type: application/json');
require 'koneksi.php';

// Tangkap NIM yang dikirim dari Android
$nim = $_GET['nim'] ?? '';

if(empty($nim)) {
    echo json_encode(["status" => "error", "message" => "NIM tidak boleh kosong"]);
    exit;
}

// Ambil data riwayat dengan JOIN ke tabel jadwal_lab (yang baru) dan lakukan penyamaran (AS) kolom matkul
$sql = "SELECT a.waktu_masuk, a.status, j.matkul AS nama_matkul, j.shift 
        FROM absensi a 
        JOIN jadwal_lab j ON a.id_jadwal = j.id 
        WHERE a.nim = '$nim' 
        ORDER BY a.waktu_masuk DESC";

$result = $conn->query($sql);
$data_riwayat = [];

if($result) {
    while($row = $result->fetch_assoc()) {
        $shift_text = strpos($row['shift'], 'Shift') !== false ? $row['shift'] : "Shift " . $row['shift'];
        
        $data_riwayat[] = [
            "matkul" => $row['nama_matkul'],
            "jam" => date('H:i', strtotime($row['waktu_masuk'])),
            "tanggal" => date('d M Y', strtotime($row['waktu_masuk'])),
            "status" => $row['status'],
            "shift" => $shift_text
        ];
    }
}

echo json_encode(["status" => "success", "data" => $data_riwayat]);
?>