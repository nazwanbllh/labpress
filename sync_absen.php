<?php
// Matikan tampilan error HTML agar Python tidak bingung
error_reporting(0); 
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');

// KONEKSI DATABASE SESUAI PHPMYADMIN
$host = "localhost";
$user = "labpress_labpres";
$pass = "?Qmbj}c?DMv,b@8b";
$dbname = "labpress_db_presensi_face";  

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        die(json_encode(["status" => "error", "message" => "Koneksi Database Gagal: " . $conn->connect_error]));
    }
} catch (Exception $e) {
    die(json_encode(["status" => "error", "message" => "Koneksi Error: " . $e->getMessage()]));
}

$tanggal_hari_ini = date("Y-m-d");
$data_nim = [];

// QUERY MENCOCOKKAN TABEL absensi DAN KOLOM nim, waktu_masuk
$query = "SELECT nim FROM absensi WHERE DATE(waktu_masuk) = '$tanggal_hari_ini'"; 

try {
    $result = $conn->query($query);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            // Bersihkan spasi agar persis sama dengan Python
            $data_nim[] = trim($row['nim']); 
        }
        
        // BERHASIL! Kirim daftar NIM yang sudah absen hari ini
        echo json_encode(["status" => "success", "data" => $data_nim]);
        
    } else {
        echo json_encode(["status" => "error", "message" => "Query Gagal: " . $conn->error]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Terjadi Kesalahan: " . $e->getMessage()]);
}

$conn->close();
?>