<?php
error_reporting(0);
header('Content-Type: application/json');

// Buat PIN acak 4 digit (contoh: 0492)
$pin_baru = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

// Simpan ke file teks sementara agar bisa dibaca oleh Raspberry Pi
file_put_contents('pin_darurat.txt', $pin_baru);

echo json_encode(["status" => "success", "pin" => $pin_baru]);
?>