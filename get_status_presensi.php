<?php
header('Content-Type: application/json');
require 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$nim = $_GET['nim'] ?? '';
$waktu_sekarang = date('H:i:s');
$hari_ini = date('l');

// Mapping hari biar lengkap
$map_hari = [
    'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu', 
    'Thursday'=>'Kamis', 'Friday'=>'Jumat', 'Saturday'=>'Sabtu', 'Sunday'=>'Minggu'
];
$hari_indo = $map_hari[$hari_ini] ?? '';

if(empty($nim)) {
    echo json_encode(["status" => "error", "message" => "NIM Kosong"]);
    exit;
}

// 1. Cek apakah sudah absen hari ini
$tgl_sekarang = date('Y-m-d');
$sql_cek = $conn->query("SELECT status FROM absensi WHERE nim = '$nim' AND DATE(waktu_masuk) = '$tgl_sekarang'");
$absen = $sql_cek->fetch_assoc();

if($absen) {
    echo json_encode(["status" => "success", "status_realtime" => $absen['status']]);
} else {
    // 2. Ambil NAMA KELAS asli dari database mahasiswa
    $sql_mhs = $conn->query("SELECT k.nama_kelas FROM mahasiswa m LEFT JOIN kelas k ON m.id_kelas = k.id_kelas WHERE m.Nim = '$nim'");
    $mhs = $sql_mhs->fetch_assoc();
    $nama_kelas_mhs = $mhs['nama_kelas'] ?? '';

    // 3. Cek ke tabel BARU (jadwal_lab)
    $sql_jadwal = $conn->query("SELECT * FROM jadwal_lab WHERE hari = '$hari_indo' AND '$waktu_sekarang' BETWEEN jam_mulai AND jam_selesai");
    
    $ada_jadwal_sekarang = false;
    
    if($sql_jadwal && $sql_jadwal->num_rows > 0) {
        while($j = $sql_jadwal->fetch_assoc()) {
            $k_jadwal = $j['kelas'];
            $opsional = $j['mhs_opsional'];
            
            // Cocokkan menggunakan logika pintar LabTrack
            if ($k_jadwal === $nama_kelas_mhs) { $ada_jadwal_sekarang = true; break; }
            elseif ($k_jadwal === 'Semua Angkatan') { $ada_jadwal_sekarang = true; break; }
            elseif ($k_jadwal === 'Seluruh Angkatan 24' && strpos($nama_kelas_mhs, '24') !== false) { $ada_jadwal_sekarang = true; break; }
            elseif ($k_jadwal === 'Seluruh Angkatan 23' && strpos($nama_kelas_mhs, '23') !== false) { $ada_jadwal_sekarang = true; break; }
            elseif (!empty($opsional) && in_array($nim, array_map('trim', explode(',', $opsional)))) { $ada_jadwal_sekarang = true; break; }
        }
    }
    
    if($ada_jadwal_sekarang) {
        echo json_encode(["status" => "success", "status_realtime" => "Belum Hadir"]);
    } else {
        echo json_encode(["status" => "success", "status_realtime" => "Tidak Ada Jadwal"]);
    }
}
?>