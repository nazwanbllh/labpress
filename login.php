<?php
error_reporting(0);
header("Content-Type: application/json");
require 'koneksi.php';

$username = $_POST['username'] ?? ''; 
$password = $_POST['password'] ?? '';

// Cek apakah inputan kosong
if(empty($username) || empty($password)){
    echo json_encode(["status" => "error", "message" => "Isi Username dan Password!"]);
    exit();
}

// ==========================================
// 1. CEK KE TABEL ADMIN DULU
// ==========================================
$stmt_admin = $conn->prepare("SELECT * FROM admin WHERE username = ?");
if ($stmt_admin) {
    $stmt_admin->bind_param("s", $username);
    $stmt_admin->execute();
    $res_admin = $stmt_admin->get_result();

    // Jika ketemu di tabel admin
    if ($res_admin && $res_admin->num_rows > 0) {
        $row_admin = $res_admin->fetch_assoc();
        
        // Verifikasi password admin
        if ($password === $row_admin['password'] || password_verify($password, $row_admin['password'])) {
            echo json_encode([
                "status" => "success", 
                "role" => "admin", 
                "message" => "Login Admin Berhasil"
            ]);
            exit();
        } else {
            echo json_encode(["status" => "error", "message" => "Password Admin Salah!"]);
            exit();
        }
    }
}

// ==========================================
// 2. JIKA BUKAN ADMIN, CEK KE TABEL MAHASISWA
// ==========================================
$stmt = $conn->prepare("SELECT * FROM akun WHERE Username = ? OR Student_ID = ?");
if ($stmt) {
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika ketemu di tabel akun (mahasiswa)
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verifikasi password mahasiswa (pakai hash)
        if (password_verify($password, $row['Password'])) {
            echo json_encode([
                "status" => "success", 
                "role" => "mahasiswa", 
                "NIM" => $row['Student_ID']
            ]);
            exit();
        } else {
            echo json_encode(["status" => "error", "message" => "Password Mahasiswa salah!"]);
            exit();
        }
    } else {
        // Jika tidak ada di tabel admin dan tidak ada di tabel akun
        echo json_encode(["status" => "error", "message" => "Akun tidak ditemukan!"]);
        exit();
    }
}