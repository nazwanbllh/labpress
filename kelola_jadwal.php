<?php
// ==========================================
// 1. KONEKSI KE DATABASE XAMPP
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nama_database_kamu"; // GANTI DENGAN NAMA DATABASE KAMU!

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ==========================================
// 2. LOGIKA TAMBAH DATA (CREATE)
// ==========================================
if (isset($_POST['tambah_jadwal'])) {
    $nim = $conn->real_escape_string($_POST['nim']);
    $jadwal_kelas = $conn->real_escape_string($_POST['jadwal_kelas']);
    
    $sql = "INSERT INTO jadwal_mahasiswa (nim, jadwal_kelas) VALUES ('$nim', '$jadwal_kelas')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Jadwal Berhasil Ditambahkan!'); window.location='kelola_jadwal.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// ==========================================
// 3. LOGIKA HAPUS DATA (DELETE)
// ==========================================
if (isset($_GET['hapus_id'])) {
    $id_hapus = $conn->real_escape_string($_GET['hapus_id']);
    
    $sql = "DELETE FROM jadwal_mahasiswa WHERE id='$id_hapus'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Jadwal Berhasil Dihapus!'); window.location='kelola_jadwal.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kelola Jadwal LabTrack</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background-color: #218838; }
        .btn-delete { background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-delete:hover { background-color: #c82333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="container">
    <h2>🛠️ Dashboard Kelola Jadwal LabTrack</h2>
    
    <div style="background-color: #e9ecef; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <h3>Tambah Jadwal Baru</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>NIM Mahasiswa</label>
                <input type="text" name="nim" class="form-control" placeholder="Contoh: 1101224058" required>
            </div>
            <div class="form-group">
                <label>Jadwal / Kelas / Keterangan</label>
                <input type="text" name="jadwal_kelas" class="form-control" placeholder="Contoh: Pemrograman Web - Ruang A" required>
            </div>
            <button type="submit" name="tambah_jadwal" class="btn-submit">+ Simpan Jadwal</button>
        </form>
    </div>

    <h3>Daftar Jadwal Saat Ini</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Jadwal Kelas</th>
                <th>Waktu Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menampilkan data dari database
            $sql_tampil = "SELECT * FROM jadwal_mahasiswa ORDER BY id DESC";
            $result = $conn->query($sql_tampil);
            $no = 1;

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td><strong>" . $row['nim'] . "</strong></td>";
                    echo "<td>" . $row['jadwal_kelas'] . "</td>";
                    echo "<td>" . $row['waktu_dibuat'] . "</td>";
                    // Tombol Hapus melempar ID ke URL (Metode GET)
                    echo "<td><a href='?hapus_id=" . $row['id'] . "' class='btn-delete' onclick=\"return confirm('Yakin ingin menghapus jadwal ini?');\">Hapus</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>Belum ada jadwal yang terdaftar.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>