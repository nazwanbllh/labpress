<?php
error_reporting(0);
header("Content-Type: application/json");
require 'koneksi.php';

// Kita tangkap 'username' (email) dari Android, bukan NIM
$username = $_POST['username'] ?? ''; 
$password_baru = $_POST['password_baru'] ?? '';

if(empty($username) || empty($password_baru)){
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
    exit();
}

// Acak password pakai Bcrypt (WAJIB)
$hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);

// UPDATE berdasarkan Username (Email)
$stmt = $conn->prepare("UPDATE akun SET Password = ? WHERE Username = ?");
$stmt->bind_param("ss", $hashed_password, $username);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Sandi berhasil diubah"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal: Email tidak ditemukan atau sandi sama"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Gagal database"]);
}

$stmt->close();
$conn->close();