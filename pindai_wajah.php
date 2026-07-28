<?php
header('Content-Type: application/json');
require 'koneksi.php';

// Set zona waktu agar akurat sesuai jam di Jakarta
date_default_timezone_set('Asia/Jakarta');

$nim = $_POST['nim'] ?? '';
$waktu_sekarang = date('H:i:s');
$hari_ini = date('l');

// Mapping hari Inggris ke Indonesia
$map_hari = [
    'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu', 
    'Thursday'=>'Kamis', 'Friday'=>'Jumat'
];
$hari_indo = $map_hari[$hari_ini] ?? '';

if(empty($nim)) {
    echo json_encode(["status" => "error", "message" => "NIM tidak terdeteksi"]);
    exit;
}

// 1. Cek mahasiswa ini kelas apa?
$sql_mhs = $conn->query("SELECT id_kelas FROM mahasiswa WHERE Nim = '$nim'");
$mhs = $sql_mhs->fetch_assoc();

if(!$mhs) {
    echo json_encode(["status" => "error", "message" => "Mahasiswa tidak terdaftar!"]);
    exit;
}

$id_kelas = $mhs['id_kelas'];

// 2. Cek apakah SEKARANG ada jadwal praktikum untuk kelas tersebut?
$sql_jadwal = $conn->query("SELECT * FROM jadwal 
                            WHERE id_kelas = '$id_kelas' 
                            AND hari = '$hari_indo' 
                            AND '$waktu_sekarang' BETWEEN jam_mulai AND jam_selesai");

$jadwal = $sql_jadwal->fetch_assoc();

if($jadwal) {
    $id_jadwal = $jadwal['id_jadwal'];
    $batas_telat = $jadwal['batas_telat'];

    // 3. Tentukan status secara REAL-TIME
    // Jika jam sekarang lebih kecil/sama dengan batas telat -> Hadir. Jika lebih -> Telat.
    $status = ($waktu_sekarang <= $batas_telat) ? "Hadir" : "Telat";

    // 4. Simpan ke tabel absensi
    $conn->query("INSERT INTO absensi (nim, id_jadwal, status) VALUES ('$nim', '$id_jadwal', '$status')");

    echo json_encode([
        "status" => "success", 
        "message" => "Absensi Berhasil!",
        "keterangan" => "Anda tercatat $status pada " . date('H:i')
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Tidak ada jadwal praktikum aktif untuk NIM ini saat ini!"]);
}
?>