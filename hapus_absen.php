<?php
require 'koneksi.php';

// Menangkap ID absen yang dikirim dari tombol hapus
$id_absen = $_GET['id'] ?? '';

if (!empty($id_absen)) {
    // Menghapus data dari tabel absensi berdasarkan ID-nya
    // Catatan: Jika primary key tabel absensi kamu bukan 'id_absensi', nanti kita sesuaikan.
    $stmt = $conn->prepare("DELETE FROM absensi WHERE id_absensi = ?");
    $stmt->bind_param("s", $id_absen);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Data presensi berhasil dihapus!');
                window.history.back(); // Otomatis kembali ke halaman sebelumnya
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . $conn->error . "');
                window.history.back();
              </script>";
    }
    $stmt->close();
} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.history.back();
          </script>";
}

$conn->close();
?>