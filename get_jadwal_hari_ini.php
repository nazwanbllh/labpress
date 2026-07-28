<?php
require 'koneksi.php'; 
date_default_timezone_set('Asia/Jakarta');

$hari_indo = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'][date('l')];

// Ganti jadi SELECT * biar gak error salah kolom
$sql = "SELECT * FROM jadwal_lab WHERE hari = '$hari_indo'";
$res = $conn->query($sql);

$data = [];
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(['status' => 'success', 'data' => $data]);
?>