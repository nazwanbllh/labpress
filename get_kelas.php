<?php
header('Content-Type: application/json');
require 'koneksi.php';

// Paksa PHP untuk tidak menyembunyikan error SQL
$sql = "SELECT * FROM kelas ORDER BY nama_kelas ASC";
$result = $conn->query($sql);

// JIKA QUERY GAGAL (Bisa jadi karena nama tabel salah huruf besar/kecil)
if (!$result) {
    echo json_encode([
        "status" => "error", 
        "message" => "Database Error: " . $conn->error . " (Cek nama tabelmu Bos!)"
    ]);
    exit;
}

$data_kelas = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data_kelas[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $data_kelas]);
} else {
    echo json_encode(["status" => "error", "message" => "Tabel kelas ada, tapi isinya kosong melompong!"]);
}
?>