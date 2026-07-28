<?php
header("Content-Type: application/json");
require 'koneksi.php';

$student_id = $_POST['student_id'] ?? '';
if (empty($student_id)) {
    echo json_encode(["status" => "error", "message" => "NIM tidak terbaca"]);
    exit();
}

// 1. PERBAIKAN PATH & IZIN FOLDER
// Gunakan path absolut ke lokasi file script dijalankan
$upload_dir = __DIR__ . '/uploads/';

// cPanel DomaiNesia wajib menggunakan permission 0755, JANGAN 0777 agar tidak diblokir
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$files = ['foto_kanan', 'foto_kiri', 'foto_atas', 'foto_depan'];
$uploaded_paths = [];

// 2. PERBAIKAN URL DATABASE
// URL domain utama kamu agar file dijamin bisa diakses dari admin dashboard
$domain_url = "https://labpress.my.id/uploads/";

$berhasil_upload = 0;

foreach ($files as $f) {
    if (isset($_FILES[$f]) && $_FILES[$f]['error'] === UPLOAD_ERR_OK) {
        // Penamaan file yang unik
        $nama_baru = $student_id . "_" . $f . "_" . time() . ".jpg";
        
        // Lokasi fisik di server (cPanel)
        $tujuan_server = $upload_dir . $nama_baru;
        
        if (move_uploaded_file($_FILES[$f]['tmp_name'], $tujuan_server)) {
            // Yang disimpan ke Database adalah URL Lengkapnya
            $uploaded_paths[$f] = $domain_url . $nama_baru;
            $berhasil_upload++;
        } else {
            $uploaded_paths[$f] = ""; 
        }
    } else {
         $uploaded_paths[$f] = ""; 
    }
}

// Validasi ketat: Jika gambar gagal masuk server, batalkan proses agar tidak error di admin!
if ($berhasil_upload == 0) {
    echo json_encode(["status" => "error", "message" => "Gagal mengunggah! Pastikan batas ukuran PHP (upload_max_filesize) di hosting cukup."]);
    exit();
}

// MENGHAPUS DATA LAMA AGAR TIDAK DOBEL DI ADMIN
$conn->query("DELETE FROM face_data WHERE Student_ID = '$student_id'");

// MASUKKAN DATA TERBARU
$sql = "INSERT INTO face_data (Student_ID, foto_kanan, foto_kiri, foto_atas, foto_depan) 
        VALUES (
            '$student_id', 
            '{$uploaded_paths['foto_kanan']}', 
            '{$uploaded_paths['foto_kiri']}', 
            '{$uploaded_paths['foto_atas']}', 
            '{$uploaded_paths['foto_depan']}'
        )";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
$conn->close();
?>