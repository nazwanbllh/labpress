<?php
error_reporting(0); // Matikan pesan error bawaan PHP agar JSON tidak rusak
header('Content-Type: application/json');

// Menyertakan file koneksi database
require 'koneksi.php';

// Memastikan ada data PIN yang dikirim oleh Raspberry Pi
if (isset($_POST['pin'])) {
    $pin_input = mysqli_real_escape_string($conn, $_POST['pin']);

    // ==========================================
    // LALUAN 1: CEK MASTER KEY ASPRAK (DATABASE)
    // ==========================================
    $query_asprak = $conn->query("SELECT * FROM master_key_asprak WHERE pin_master = '$pin_input'");
    
    if ($query_asprak && $query_asprak->num_rows > 0) {
        $data_asprak = $query_asprak->fetch_assoc();
        
        // Kirim respon sukses ke Raspi
        echo json_encode([
            'status' => 'success',
            'role' => 'asprak',
            'pesan' => $data_asprak['nama_asprak']
        ]);
        exit;
    }

    // ==========================================
    // LALUAN 2: CEK TOKEN KELUAR MAHASISWA (DATABASE)
    // ==========================================
    $query_token = $conn->query("SELECT * FROM token_keluar WHERE pin_keluar = '$pin_input' AND status = 'aktif'");
    
    if ($query_token && $query_token->num_rows > 0) {
        // Langsung ubah status jadi 'terpakai' agar tidak bisa disalahgunakan lagi
        $conn->query("UPDATE token_keluar SET status = 'terpakai' WHERE pin_keluar = '$pin_input'");
        
        echo json_encode([
            'status' => 'success',
            'role' => 'mahasiswa',
            'pesan' => 'Akses Keluar'
        ]);
        exit;
    }

    // ==========================================
    // LALUAN 3: CEK PIN DARURAT (DARI APLIKASI ANDROID ADMIN)
    // ==========================================
    $pin_darurat = file_exists('pin_darurat.txt') ? trim(file_get_contents('pin_darurat.txt')) : '---';
    
    if ($pin_input == $pin_darurat && $pin_darurat != '---') {
        // Hapus PIN setelah dipakai (One-Time Password)
        file_put_contents('pin_darurat.txt', '---');
        
        echo json_encode([
            'status' => 'success',
            'role' => 'admin_darurat',
            'pesan' => 'PIN Darurat Valid'
        ]);
        exit;
    }

    // ==========================================
    // JIKA PIN TIDAK ADA DI KETIGA LALUAN TERSEBUT
    // ==========================================
    echo json_encode([
        'status' => 'failed',
        'pesan' => 'PIN TIDAK VALID'
    ]);

} else {
    // Respon jika data pin kosong / tidak terkirim
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Tidak ada data PIN yang diterima'
    ]);
}
?>