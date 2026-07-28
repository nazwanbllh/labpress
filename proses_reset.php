<?php
require 'koneksi.php';

// 1. Hapus semua file foto fisik di folder uploads
$files = glob('uploads/*'); 
foreach($files as $file){
    if(is_file($file)) {
        unlink($file); 
    }
}

// 2. MATIKAN gembok Foreign Key sementara
$conn->query("SET FOREIGN_KEY_CHECKS = 0;");

// 3. Babat habis semua tabel yang saling berkaitan!
$conn->query("TRUNCATE TABLE absensi;");   // Ini yang tadi bikin error
$conn->query("TRUNCATE TABLE face_data;");
$conn->query("TRUNCATE TABLE mahasiswa;");

// 4. NYALAKAN lagi gemboknya
$conn->query("SET FOREIGN_KEY_CHECKS = 1;");

echo "<script>
    alert('Kiamat sukses! Semua data mahasiswa, absen, dan foto wajah bersih total.');
    window.location.href = 'admin-dashboard.php?page=pengaturan';
</script>";
?>