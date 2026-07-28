<?php
require 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

// Bersihkan spasi tidak sengaja yang terbawa dari Python Raspi/PC
$nim = isset($_POST['nim']) ? trim($_POST['nim']) : ''; 
$tgl_sekarang = date('Y-m-d');
$jam_sekarang = date('H:i:s');
$hari_indo = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'][date('l')];

if (empty($nim)) {
    echo json_encode(['status' => 'error', 'message' => 'NIM_KOSONG']);
    exit;
}

// ========================================================
// 1. CARI DATA MAHASISWA & NAMA KELAS ASLINYA DI DATABASE
// ========================================================
$sql_mhs = "SELECT m.Nama, k.nama_kelas 
            FROM mahasiswa m 
            LEFT JOIN kelas k ON m.id_kelas = k.id_kelas 
            WHERE m.Nim = '$nim' LIMIT 1";
$res_mhs = $conn->query($sql_mhs);

if ($res_mhs && $res_mhs->num_rows > 0) {
    $data_mhs = $res_mhs->fetch_assoc();
    $nama_kelas_mhs = $data_mhs['nama_kelas'] ?? 'Tanpa Kelas'; 

    // ========================================================
    // 2. AMBIL JADWAL LAB HARI INI & CEK WAKTU DINAMIS
    // ========================================================
    $sql_jadwal = "SELECT id, matkul, kelas, mhs_opsional, jam_mulai, jam_selesai 
                   FROM jadwal_lab 
                   WHERE hari = '$hari_indo' 
                   ORDER BY jam_mulai ASC";
    $res_jadwal = $conn->query($sql_jadwal);

    $jadwal_ketemu = false;
    $id_jadwal_aktif = 0;
    $matkul_aktif = '';
    $alasan_tolak = 'TIDAK_ADA_JADWAL'; 

    if ($res_jadwal && $res_jadwal->num_rows > 0) {
        while ($row_j = $res_jadwal->fetch_assoc()) {
            $kelas_target = $row_j['kelas'];
            $mhs_opsional = $row_j['mhs_opsional'];
            $jam_mulai_db = $row_j['jam_mulai'];
            $jam_selesai_db = $row_j['jam_selesai'];

            // Logika Pencocokan Kelas
            $is_cocok = false;
            if ($kelas_target === $nama_kelas_mhs) {
                $is_cocok = true; 
            } elseif ($kelas_target === 'Semua Angkatan') {
                $is_cocok = true; 
            } elseif ($kelas_target === 'Seluruh Angkatan 24' && strpos($nama_kelas_mhs, '24') !== false) {
                $is_cocok = true; 
            } elseif ($kelas_target === 'Seluruh Angkatan 23' && strpos($nama_kelas_mhs, '23') !== false) {
                $is_cocok = true; 
            } elseif (!empty($mhs_opsional)) {
                $arr_opsional = array_map('trim', explode(',', $mhs_opsional));
                if (in_array($nim, $arr_opsional)) {
                    $is_cocok = true;
                }
            }

            // CEK LOGIKA WAKTU (30 Menit Buka Awal & 5 Menit Batas Telat)
            if ($is_cocok) {
                $jam_buka_absen = date('H:i:s', strtotime('-30 minutes', strtotime($jam_mulai_db)));
                $batas_telat = date('H:i:s', strtotime('+5 minutes', strtotime($jam_mulai_db)));

                if ($jam_sekarang < $jam_buka_absen) {
                    $alasan_tolak = 'BELUM_WAKTUNYA';
                } elseif ($jam_sekarang > $batas_telat && $jam_sekarang <= $jam_selesai_db) {
                    $alasan_tolak = 'TELAT';
                } elseif ($jam_sekarang > $jam_selesai_db) {
                    $alasan_tolak = 'TIDAK_ADA_JADWAL'; 
                } else {
                    $jadwal_ketemu = true;
                    $id_jadwal_aktif = $row_j['id'];
                    $matkul_aktif = $row_j['matkul'];
                    break; 
                }
            }
        }
    }

    // ========================================================
    // 3. PROSES ABSENSI JIKA JADWAL COCOK
    // ========================================================
    if ($jadwal_ketemu) {
        $cek_absensi = $conn->query("SELECT id_absensi FROM absensi 
                                     WHERE nim = '$nim' 
                                     AND id_jadwal = '$id_jadwal_aktif' 
                                     AND DATE(waktu_masuk) = '$tgl_sekarang'");

        if ($cek_absensi && $cek_absensi->num_rows > 0) {
            echo json_encode(['status' => 'success', 'message' => 'SUDAH_ABSEN', 'kelas' => $matkul_aktif]);
        } else {
            $conn->query("INSERT INTO absensi (nim, id_jadwal, waktu_masuk, status) 
                          VALUES ('$nim', '$id_jadwal_aktif', NOW(), 'Hadir')");
            echo json_encode(['status' => 'success', 'message' => 'SUKSES', 'kelas' => $matkul_aktif]);
        }
    } else {
        if ($alasan_tolak === 'BELUM_WAKTUNYA') {
            echo json_encode(['status' => 'error', 'message' => 'BELUM_WAKTUNYA']);
        } elseif ($alasan_tolak === 'TELAT') {
            echo json_encode(['status' => 'error', 'message' => 'TELAT']);
        } else {
            $pesan_error = "TIDAK_ADA_JADWAL | NIM: $nim | ID_KLS: $nama_kelas_mhs | Hari: $hari_indo | Jam: $jam_sekarang";
            echo json_encode(['status' => 'error', 'message' => $pesan_error]);
        }
    }

} else {
    $pesan_error = "TIDAK_ADA_JADWAL | NIM: $nim | ID_KLS: NIM_TIDAK_KETEMU | Hari: $hari_indo | Jam: $jam_sekarang";
    echo json_encode(['status' => 'error', 'message' => $pesan_error]);
}
?>