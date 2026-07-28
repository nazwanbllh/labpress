<?php
header('Content-Type: application/json');
require 'koneksi.php';

$nim = $_GET['nim'] ?? '';

// Pakai LEFT JOIN supaya mahasiswa yang belum masuk kelas tetap muncul datanya
$sql = "SELECT m.Nama, k.nama_kelas 
        FROM mahasiswa m 
        LEFT JOIN kelas k ON m.id_kelas = k.id_kelas 
        WHERE m.Nim = '$nim'";
        
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Beri default jika nama_kelas masih kosong (null)
    $kelas = $row['nama_kelas'] ?? "Belum Masuk Kelas";
    echo json_encode(["status" => "success", "nama" => $row['Nama'], "kelas" => $kelas]);
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak ditemukan"]);
}
?>