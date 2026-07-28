<?php
require 'koneksi.php';

// Mengacak 5 digit angka secara random (10000 - 99999)
$pin_random = rand(10000, 99999); 

// Menyimpan token acak ke tabel token_keluar dengan status default 'aktif'
$query = "INSERT INTO token_keluar (pin_keluar, status) VALUES ('$pin_random', 'aktif')";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Token Keluar - LabTrack</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; text-align: center; padding-top: 50px; background-color: #f4f6f9; }
        .container { background: white; max-width: 500px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .token { font-size: 48px; font-weight: bold; color: #e74c3c; letter-spacing: 5px; margin: 20px 0; padding: 10px; background: #fdf2f2; border: 2px dashed #e74c3c; border-radius: 5px; }
        button { padding: 10px 20px; font-size: 16px; background-color: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; transition: 0.2s; }
        button:hover { background-color: #2980b9; }
        .info { color: #7f8c8d; font-size: 14px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>🔑 Token Keluar Mahasiswa</h2>
    <p class="info">Berikan kode di bawah ini kepada mahasiswa yang ingin meninggalkan laboratorium.</p>
    
    <?php
    if ($conn->query($query) === TRUE) {
        // Tampilkan token jika berhasil masuk database
        echo '<div class="token">' . $pin_random . '</div>';
    } else {
        echo '<div class="token" style="color:red; font-size:24px;">Gagal: ' . $conn->error . '</div>';
    }
    ?>
    
    <p class="info"><i>*Kode ini otomatis kedaluwarsa setelah 1 kali digunakan di keypad Raspberry Pi.</i></p>
    
    <button onclick="window.location.reload();">🔄 Generate Token Baru</button>
    <br><br>
    <a href="admin-dashboard.php" style="text-decoration: none; color: #3498db;">Kembali ke Dashboard Admin</a>
</div>

</body>
</html>