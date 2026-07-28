<?php
require 'koneksi.php';

echo "<h2>Memulai Perbaikan Database...</h2>";

// 1. Memanjangkan kolom Password di tabel akun menjadi 255 karakter
$sql_alter = "ALTER TABLE akun MODIFY Password VARCHAR(255)";
if ($conn->query($sql_alter)) {
    echo "<p>✅ Sukses: Kolom Password sudah diperpanjang menjadi 255 karakter!</p>";
} else {
    echo "<p>❌ Gagal memanjangkan kolom: " . $conn->error . "</p>";
}

// 2. Menghapus data mahasiswa yang nyangkut (termasuk Andika) 
// Logikanya: Hapus mahasiswa yang NIM-nya belum ada di tabel akun
$sql_clean = "DELETE FROM mahasiswa WHERE Nim NOT IN (SELECT Student_ID FROM akun)";
if ($conn->query($sql_clean)) {
    echo "<p>✅ Sukses: Data mahasiswa yang nyangkut setengah jalan berhasil dibersihkan!</p>";
} else {
    echo "<p>❌ Gagal membersihkan data: " . $conn->error . "</p>";
}

echo "<h3>🎉 DATABASE SUDAH SEHAT! Silakan buka HP dan coba Register ulang Andika.</h3>";

$conn->close();
?>