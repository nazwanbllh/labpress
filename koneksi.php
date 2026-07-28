<?php
$host = "localhost"; 
$user = "labpress_labpres"; 
$pass = "?Qmbj}c?DMv,b@8b"; 
$db   = "labpress_db_presensi_face"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi Gagal!"]));
}
// 🚨 SENGAJA TIDAK ADA TAG PENUTUP "? >" DI SINI BIAR GAK ADA SPASI BOCOR