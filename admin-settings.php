<?php require 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Admin</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 50px; text-align: center; }
        .box { background: white; padding: 40px; border-radius: 12px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-reset { background: #d32f2f; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer; font-size: 16px; }
        .btn-back { display: block; margin-top: 20px; color: #666; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h2>⚠️ Reset Seluruh Data Presensi</h2>
        <p>Tindakan ini akan menghapus semua foto wajah mahasiswa di database.</p>
        <form action="proses_reset.php" method="POST" onsubmit="return confirm('Yakin hapus SEMUA data?');">
            <button type="submit" class="btn-reset">RESET SEKARANG</button>
        </form>
        <a href="admin-dashboard.php" class="btn-back">Kembali ke Dashboard</a>
    </div>
</body>
</html>