<?php
header('Content-Type: application/json');
error_reporting(0); 

require 'koneksi.php';

$nim      = $_POST['nim'] ?? '';
$nama     = $_POST['nama'] ?? '';
$prodi    = $_POST['prodi'] ?? '';
$email    = $_POST['email'] ?? '';
$username = $_POST['username'] ?? ''; 
$password = $_POST['password'] ?? '';
$id_kelas = $_POST['id_kelas'] ?? 0;

if(empty($nim) || empty($password) || empty($nama) || empty($email) || empty($id_kelas)) {
    echo json_encode(["status" => "error", "message" => "Semua data wajib diisi!"]);
    exit;
}

$cek = $conn->query("SELECT Nim FROM mahasiswa WHERE Nim = '$nim'");
if($cek->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "NIM sudah terdaftar!"]);
    exit;
}

$stmt_mhs = $conn->prepare("INSERT INTO mahasiswa (Student_ID, Nim, Nama, Prodi, Email, id_kelas) VALUES (?, ?, ?, ?, ?, ?)");
$stmt_mhs->bind_param("ssssss", $nim, $nim, $nama, $prodi, $email, $id_kelas);

if($stmt_mhs->execute()) {
    
    $password_aman = password_hash($password, PASSWORD_DEFAULT);
    $stmt_akun = $conn->prepare("INSERT INTO akun (Student_ID, Username, Password) VALUES (?, ?, ?)");
    $stmt_akun->bind_param("sss", $nim, $username, $password_aman);
    
    if($stmt_akun->execute()) {
        echo json_encode(["status" => "success", "message" => "Registrasi Berhasil!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal buat akun: " . $conn->error]);
    }
    
    $stmt_akun->close();

} else {
    echo json_encode(["status" => "error", "message" => "Gagal simpan mahasiswa: " . $conn->error]);
}

$stmt_mhs->close();
$conn->close();