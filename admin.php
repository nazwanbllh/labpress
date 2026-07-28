<?php
require 'koneksi.php';
$query = "SELECT * FROM face_data ORDER BY Face_ID DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Verifikasi Wajah</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #d32f2f; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #d32f2f; color: white; padding: 12px; }
        td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; vertical-align: middle; }
        
        /* Frame penahan foto */
        .img-frame {
            width: 120px;
            height: 160px; /* Bikin tinggi biar pas buat nampung foto yang berdiri */
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #000;
        }

        /* Paksa putar fotonya di browser Admin */
        img { 
            height: 120px; /* Sesuaikan dengan lebar frame asli */
            width: auto;
            transform: rotate(90deg); /* INI KUNCI UTAMANYA: Putar 90 derajat ke kanan */
        }
    </style>
</head>
<body>
<div class="container">
    <h2>DASHBOARD VERIFIKASI WAJAH</h2>
    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Kanan</th>
            <th>Kiri</th>
            <th>Atas</th>
            <th>Depan</th>
        </tr>
        <?php $i=1; while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><strong><?= $row['Student_ID']; ?></strong></td>
            <td><div class="img-frame"><img src="<?= $row['foto_kanan']; ?>"></div></td>
            <td><div class="img-frame"><img src="<?= $row['foto_kiri']; ?>"></div></td>
            <td><div class="img-frame"><img src="<?= $row['foto_atas']; ?>"></div></td>
            <td><div class="img-frame"><img src="<?= $row['foto_depan']; ?>"></div></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>