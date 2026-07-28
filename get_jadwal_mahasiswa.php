<?php
header('Content-Type: application/json');
require 'koneksi.php';

$nim = $_GET['nim'] ?? '';

// Ambil nama kelas mahasiswa
$sql_mhs = $conn->query("SELECT k.nama_kelas FROM mahasiswa m LEFT JOIN kelas k ON m.id_kelas = k.id_kelas WHERE m.Nim = '$nim'");
$mhs = $sql_mhs->fetch_assoc();

if (!$mhs) {
    echo json_encode(["status" => "error", "message" => "Mahasiswa tidak ditemukan"]);
    exit;
}

$nama_kelas_mhs = $mhs['nama_kelas'] ?? '';

// Ambil seluruh jadwal dari tabel BARU dan urutkan harinya, lakukan penyamaran (AS) agar Android tidak kaget
$sql_jadwal = "SELECT id as id_jadwal, matkul as nama_matkul, hari, shift, jam_mulai, jam_selesai, kelas, mhs_opsional 
               FROM jadwal_lab 
               ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu') ASC, jam_mulai ASC";
$result = $conn->query($sql_jadwal);
$data = [];

while($row = $result->fetch_assoc()) {
    $k_jadwal = $row['kelas'];
    $opsional = $row['mhs_opsional'];
    $is_cocok = false;
    
    // Filter hanya jadwal yang berhak diikuti mahasiswa ini
    if ($k_jadwal === $nama_kelas_mhs) { $is_cocok = true; }
    elseif ($k_jadwal === 'Semua Angkatan') { $is_cocok = true; }
    elseif ($k_jadwal === 'Seluruh Angkatan 24' && strpos($nama_kelas_mhs, '24') !== false) { $is_cocok = true; }
    elseif ($k_jadwal === 'Seluruh Angkatan 23' && strpos($nama_kelas_mhs, '23') !== false) { $is_cocok = true; }
    elseif (!empty($opsional) && in_array($nim, array_map('trim', explode(',', $opsional)))) { $is_cocok = true; }

    if ($is_cocok) {
        // Karena sistem shift baru menggunakan angka (1, 2, atau Susulan), 
        // pastikan Android menerima datanya secara halus
        if (strpos($row['shift'], 'Shift') === false) {
            $row['shift'] = $row['shift']; // Biarkan angka agar nanti digabung string 'Shift' oleh Android
        }
        $data[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $data]);
?>