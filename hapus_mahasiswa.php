<?php
session_start();

// Kunci Gembok Keamanan
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

require 'koneksi.php';

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    // 1. Hapus riwayat foto/wajah terlebih dahulu (untuk menghindari error Foreign Key)
    $conn->query("DELETE FROM face_data WHERE student_id = '$nim'");
    
    // 2. Hapus semua riwayat absen yang bersangkutan
    $conn->query("DELETE FROM absensi WHERE nim = '$nim'");
    
    // 3. Terakhir, hapus data mahasiswanya
    $query = "DELETE FROM mahasiswa WHERE Nim = '$nim'";

    if ($conn->query($query) === TRUE) {
        echo "<script>
                alert('Data Mahasiswa berhasil dihapus beserta riwayat wajah dan absennya!');
                window.location.href = 'admin-dashboard.php?page=data_mahasiswa';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . $conn->error . "');
                window.location.href = 'admin-dashboard.php?page=data_mahasiswa';
              </script>";
    }
} else {
    // Kalau tidak ada NIM yang dipilih, balikan ke halaman awal
    header("Location: admin-dashboard.php?page=data_mahasiswa");
}
exit();
?>