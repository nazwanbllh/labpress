<?php
session_start();

// KUNCI GEMBOK: Kalau belum login, tendang balik ke halaman login!
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

require 'koneksi.php';

// ==========================================
// PROSES CRUD JADWAL LAB
// ==========================================
if (isset($_POST['tambah_jadwal'])) {
    $matkul = $conn->real_escape_string($_POST['matkul']);
    $kelas = $conn->real_escape_string($_POST['kelas']);
    $shift = $conn->real_escape_string($_POST['shift']);
    $hari = $conn->real_escape_string($_POST['hari']);
    $jam_mulai = $conn->real_escape_string($_POST['jam_mulai']);
    $jam_selesai = $conn->real_escape_string($_POST['jam_selesai']);
    $mhs_opsional = $conn->real_escape_string($_POST['mhs_opsional']);

    $sql = "INSERT INTO jadwal_lab (matkul, kelas, shift, hari, jam_mulai, jam_selesai, mhs_opsional) 
            VALUES ('$matkul', '$kelas', '$shift', '$hari', '$jam_mulai', '$jam_selesai', '$mhs_opsional')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Jadwal Lab Berhasil Ditambahkan!'); window.location='?page=kelola_jadwal';</script>";
    } else {
        echo "<script>alert('Gagal nambah jadwal: " . $conn->error . "');</script>";
    }
}

if (isset($_GET['hapus_jadwal_id'])) {
    $id_hapus = $conn->real_escape_string($_GET['hapus_jadwal_id']);
    $sql = "DELETE FROM jadwal_lab WHERE id='$id_hapus'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Jadwal Berhasil Dihapus!'); window.location='?page=kelola_jadwal';</script>";
    }
}
// ==========================================

// Ambil statistik untuk Dashboard
$res_mhs = $conn->query("SELECT COUNT(*) as total FROM mahasiswa");
$total_mhs = ($res_mhs) ? $res_mhs->fetch_assoc()['total'] : 0;

$res_face = $conn->query("SELECT COUNT(*) as total FROM face_data");
$total_terdaftar = ($res_face) ? $res_face->fetch_assoc()['total'] : 0;

// Statistik Absensi Hari Ini
$tgl_hari_ini = date('Y-m-d');
$res_hadir = @$conn->query("SELECT COUNT(DISTINCT nim) as total FROM absensi WHERE DATE(waktu_masuk) = '$tgl_hari_ini'");
$total_hadir_today = ($res_hadir) ? $res_hadir->fetch_assoc()['total'] : 0;

$total_belum_scan = $total_mhs - $total_terdaftar;
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Lab Press Tel-U</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #8B0000; --bg: #f8f9fa; --text: #333; --accent: #d32f2f; }
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background-color: var(--bg); display: flex; color: var(--text); overflow-x: hidden; }

        /* HEADER MOBILE (SEMBUNYI DI DESKTOP) */
        .mobile-header { display: none; background-color: var(--primary); color: white; padding: 15px 20px; position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; align-items: center; justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .mobile-header h3 { margin: 0; font-size: 18px; }
        .hamburger-btn { background: none; border: none; color: white; font-size: 24px; cursor: pointer; }

        /* SIDEBAR */
        .sidebar { width: 260px; background-color: var(--primary); color: white; height: 100vh; padding: 30px 20px; position: fixed; top: 0; left: 0; z-index: 900; transition: transform 0.3s ease-in-out; }
        .sidebar h2 { font-size: 20px; margin-bottom: 30px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 15px; }
        .menu-item { padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; text-decoration: none; color: rgba(255,255,255,0.8); transition: 0.3s; font-size: 14px; gap: 10px; }
        .menu-item i { width: 20px; font-size: 16px; }
        .menu-item:hover { background: rgba(255,255,255,0.1); color: white; }
        .menu-item.active { background: white; color: var(--primary); font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

        /* OVERLAY UNTUK HP */
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 800; }

        /* MAIN AREA */
        .main { flex: 1; margin-left: 260px; padding: 40px; min-height: 100vh; width: calc(100% - 260px); position: relative; z-index: 10; transition: 0.3s; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 30px; }
        
        /* TABLE STYLES */
        .table-wrapper { overflow-x: auto; border-radius: 10px; border: 1px solid #eee; width: 100%; }
        table { width: 100%; border-collapse: collapse; background: white; min-width: 600px; }
        thead th { background: #f8f9fa; color: #555; padding: 15px; text-align: left; font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #eee; white-space: nowrap; }
        td { padding: 15px; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #444; }
        tr:hover { background-color: #fff9f9; }

        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; white-space: nowrap; }
        .bg-success { background: #E8F5E9; color: #2E7D32; }
        .bg-danger { background: #FFEBEE; color: #C62828; }
        .face-img-trigger { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; cursor: pointer; border: 1px solid #ddd; transition: 0.2s; }
        
        /* FORM & BUTTONS */
        .btn-delete { background: var(--accent); color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; transition: 0.2s; text-decoration: none; display: inline-block; white-space: nowrap; }
        .btn-delete:hover { background: var(--primary); }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-top: 5px; margin-bottom: 15px; font-size: 14px; }
        .form-group label { font-size: 13px; font-weight: bold; color: #555; }
        .btn-submit { background-color: #28a745; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 15px;}
        .btn-submit:hover { background-color: #218838; }

        .stat-grid { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { flex: 1; padding: 25px; border-radius: 15px; color: white; display: flex; flex-direction: column; justify-content: center; position: relative; overflow: hidden; }
        .stat-card i { position: absolute; right: 20px; bottom: 20px; font-size: 50px; opacity: 0.2; }
        .stat-card h3 { margin: 0; font-size: 14px; opacity: 0.9; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0 0; font-size: 32px; font-weight: 800; }
        .bg-1 { background: linear-gradient(45deg, #8B0000, #b71c1c); }
        .bg-2 { background: linear-gradient(45deg, #2c3e50, #34495e); }
        .bg-3 { background: linear-gradient(45deg, #1b5e20, #2e7d32); }

        /* MODAL POP-UP WAJAH */
        .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 20px; width: 90%; max-width: 600px; text-align: center; }
        .grid-photo { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 20px; }
        .photo-box img { width: 100%; height: 150px; object-fit: cover; border-radius: 10px; border: 1px solid #eee; }
        .btn-close { margin-top: 20px; background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%; }
        
        optgroup { font-weight: bold; font-style: normal; color: var(--primary); background-color: #f8f9fa; }
        option { color: #333; background-color: #fff; font-weight: normal; }

        /* ==========================================
           PENGATURAN RESPONSIVE MOBILE (HP) 
           ========================================== */
        @media screen and (max-width: 768px) {
            .mobile-header { display: flex; }
            .sidebar { transform: translateX(-100%); padding-top: 80px; box-shadow: 2px 0 10px rgba(0,0,0,0.2); }
            .sidebar.show { transform: translateX(0); }
            .sidebar h2 { display: none; } /* Sembunyikan judul di dalam sidebar HP karena sudah ada di topbar */
            .sidebar-overlay.show { display: block; }
            .main { margin-left: 0; width: 100%; padding: 20px; padding-top: 80px; }
            .stat-grid { flex-direction: column; }
            .dashboard-charts { flex-direction: column; }
            .form-cetak-wrapper { flex-direction: column !important; align-items: stretch !important; }
            .form-cetak-wrapper select, .form-cetak-wrapper input, .form-cetak-wrapper button { width: 100%; margin-bottom: 10px; }
        }
    </style>
</head>
<body>

<div class="mobile-header">
    <h3><i class="fa-solid fa-microchip"></i> Lab Press</h3>
    <button class="hamburger-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
</div>

<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <h2><i class="fa-solid fa-microchip"></i> Lab Press</h2>
    <a href="?page=dashboard" class="menu-item <?= $page == 'dashboard' ? 'active' : '' ?>">
        <i class="fa-solid fa-chart-line"></i> Dashboard
    </a>
    <a href="?page=data_presensi" class="menu-item <?= $page == 'data_presensi' ? 'active' : '' ?>">
        <i class="fa-solid fa-clipboard-user"></i> Monitoring Presensi
    </a>
    <a href="?page=data_mahasiswa" class="menu-item <?= $page == 'data_mahasiswa' ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i> Data Mahasiswa
    </a>
    <a href="?page=kelola_jadwal" class="menu-item <?= $page == 'kelola_jadwal' ? 'active' : '' ?>">
        <i class="fa-solid fa-calendar-days"></i> Kelola Jadwal
    </a>
    <a href="?page=pengaturan" class="menu-item <?= $page == 'pengaturan' ? 'active' : '' ?>">
        <i class="fa-solid fa-gears"></i> Pengaturan
    </a>
    
    <a href="generate_keluar.php" target="_blank" class="menu-item" style="background-color: rgba(255, 255, 255, 0.15); font-weight: bold; margin-top: 15px; border: 1px dashed white;">
        <i class="fa-solid fa-key"></i> Token Keluar Mhs
    </a>
    
    <a href="logout.php" class="menu-item" style="margin-top: 50px; color: #ffabaf;">
        <i class="fa-solid fa-right-from-bracket"></i> Keluar Admin
    </a>
</div>

<div class="main">
    
    <?php if ($page == 'dashboard'): ?>
        <h1 style="margin-top: 0;">Ringkasan Sistem</h1>
        <div class="stat-grid">
            <div class="stat-card bg-1">
                <h3>Total Mahasiswa</h3>
                <p><?= $total_mhs ?></p>
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="stat-card bg-2">
                <h3>Wajah Terdaftar</h3>
                <p><?= $total_terdaftar ?></p>
                <i class="fa-solid fa-face-viewfinder"></i>
            </div>
            <div class="stat-card bg-3">
                <h3>Hadir Hari Ini</h3>
                <p><?= $total_hadir_today ?></p>
                <i class="fa-solid fa-calendar-check"></i>
            </div>
        </div>

        <div class="dashboard-charts" style="display: flex; gap: 30px;">
            <div class="card" style="flex: 1;">
                <h3 style="margin-top:0; font-size:16px; color:#666;">Status Registrasi Wajah</h3>
                <canvas id="regChart" height="200"></canvas>
            </div>
            <div class="card" style="flex: 2;">
                <h3 style="margin-top:0; font-size:16px; color:#666;">Aktifitas Lab Terkini</h3>
                <p style="font-size: 13px; color: #999;">Mahasiswa yang baru saja melakukan scan wajah.</p>
                <div class="table-wrapper">
                    <table style="font-size: 12px; width: 100%;">
                        <?php
                        $recent = $conn->query("SELECT a.waktu_masuk, m.Nama, a.status, jl.matkul AS nama_matkul 
                                               FROM absensi a 
                                               JOIN mahasiswa m ON a.nim = m.Nim 
                                               JOIN jadwal_lab jl ON a.id_jadwal = jl.id
                                               ORDER BY a.waktu_masuk DESC LIMIT 5");
                        if ($recent && $recent->num_rows > 0):
                            while($r = $recent->fetch_assoc()): ?>
                                <tr>
                                    <td><?= date('H:i', strtotime($r['waktu_masuk'])) ?></td>
                                    <td><strong><?= htmlspecialchars($r['Nama']) ?></strong><br><small><?= $r['nama_matkul'] ?></small></td>
                                    <td><span class="status-badge <?= $r['status'] == 'Hadir' ? 'bg-success' : 'bg-danger' ?>"><?= $r['status'] ?></span></td>
                                </tr>
                            <?php endwhile; 
                        else: ?>
                            <tr><td colspan="3" style="padding:10px; color:#999; text-align:center;">Belum ada aktifitas hari ini.</td></tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($page == 'data_presensi'): ?>
        
        <div class="card" style="background:#f8f9fa; border:1px solid #ddd; padding:20px; border-left: 5px solid var(--primary);">
            <h3 style="margin-top:0; margin-bottom:15px; font-size:16px; color:var(--primary);"><i class="fa-solid fa-print"></i> Cetak Laporan Praktikum</h3>
            
            <form method="GET" action="cetak_shift.php" target="_blank" class="form-cetak-wrapper" style="display:flex; gap:10px; align-items:center; flex-wrap: wrap;">
                
                <select name="kelas" required style="padding:10px; border-radius:6px; border:1px solid #ccc; flex:1; min-width:150px;">
                    <option value="">-- Pilih Kelas --</option>
                    <optgroup label="Pilihan Gabungan">
                        <option value="Seluruh Angkatan 24">Seluruh Angkatan 24</option>
                        <option value="Seluruh Angkatan 23">Seluruh Angkatan 23</option>
                        <option value="Semua Angkatan">Semua Angkatan</option>
                    </optgroup>
                    <optgroup label="Angkatan 24">
                        <option value="S1 TT 24 001">S1 TT 24 001</option>
                        <option value="S1 TT 24 002">S1 TT 24 002</option>
                        <option value="S1 TT 24 003">S1 TT 24 003</option>
                        <option value="S1 TT 24 004">S1 TT 24 004</option>
                    </optgroup>
                    <optgroup label="Angkatan 23">
                        <option value="S1 TT 23 001">S1 TT 23 001</option>
                        <option value="S1 TT 23 002">S1 TT 23 002</option>
                        <option value="S1 TT 23 003">S1 TT 23 003</option>
                        <option value="S1 TT 23 004">S1 TT 23 004</option>
                    </optgroup>
                </select>

                <select name="shift" required style="padding:10px; border-radius:6px; border:1px solid #ccc; flex:1; min-width:130px;">
                    <option value="">-- Pilih Shift --</option>
                    <option value="1">Shift 1</option>
                    <option value="2">Shift 2</option>
                    <option value="Susulan">Susulan / Tambahan</option>
                </select>
                
                <input type="date" name="tanggal" required style="padding:10px; border-radius:6px; border:1px solid #ccc; flex:1; min-width:130px;">
                
                <select name="asisten" id="asisten_select" required onchange="cekAsisten()" style="padding:10px; border-radius:6px; border:1px solid #ccc; flex:1; min-width:150px; background-color:#fff3f3; color:#8B0000; font-weight:bold;">
                    <option value="" disabled selected>-- Pilih Asisten Jaga --</option>
                    <option value="Andika">Andika</option>
                    <option value="Islahudin">Islahudin</option>
                    <option value="Faiq">Faiq</option>
                    <option value="Nazwa">Nazwa</option>
                    <option value="Jazzkhan">Jazzkhan</option>
                    <option value="Lainnya">Lainnya... (Ketik Sendiri)</option>
                </select>

                <input type="text" name="asisten_custom" id="asisten_custom" placeholder="Ketik nama asisten..." style="display:none; padding:10px; border-radius:6px; border:1px solid #8B0000; flex:1; min-width:150px;">
                
                <button type="submit" style="background:#8B0000; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; font-weight:bold; height: 39px;">
                    <i class="fa-solid fa-print"></i> Cetak
                </button>
            </form>
        </div>

        <h1 style="margin-top: 30px;">Monitoring Presensi Real-Time</h1>
        <div class="card" style="padding: 0;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu Masuk</th>
                            <th>Nama Mahasiswa</th>
                            <th>Kelas</th>
                            <th>Mata Kuliah</th>
                            <th>Shift</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-realtime">
                        <tr><td colspan="6" style="text-align:center; padding: 50px; color: #999;"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data secara real-time...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($page == 'data_mahasiswa'): ?>
        <h1 style="margin-top: 0;">Database Mahasiswa & Kelas</h1>
        <div class="card" style="padding: 0;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Wajah</th>
                            <th>Nama Lengkap</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Prodi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT m.*, k.nama_kelas, f.foto_depan, f.foto_kanan, f.foto_kiri, f.foto_atas 
                                FROM mahasiswa m 
                                LEFT JOIN kelas k ON m.id_kelas = k.id_kelas
                                LEFT JOIN face_data f ON m.Nim = f.student_id";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td>
                                <?php if(!empty($row['foto_depan'])): ?>
                                    <img src="<?= $row['foto_depan'] ?>" class="face-img-trigger" onclick="openFaceModal('<?= $row['foto_depan'] ?>', '<?= $row['foto_kanan'] ?>', '<?= $row['foto_kiri'] ?>', '<?= $row['foto_atas'] ?>', '<?= addslashes($row['Nama']) ?>')">
                                <?php else: ?>
                                    <div style="font-size:10px; color:#ccc; border:1px dashed #ddd; width:50px; height:50px; display:flex; align-items:center; justify-content:center; border-radius:8px;">No Photo</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($row['Nama']) ?></strong></td>
                            <td style="font-family:monospace;"><?= $row['Nim'] ?></td>
                            <td><span style="color:var(--primary); font-weight:600;"><?= $row['nama_kelas'] ?? '-' ?></span></td>
                            <td><?= $row['Prodi'] ?></td>
                            <td>
                                <span class="status-badge <?= !empty($row['foto_depan']) ? 'bg-success' : 'bg-danger' ?>">
                                    <?= !empty($row['foto_depan']) ? 'TERDAFTAR' : 'BELUM SCAN' ?>
                                </span>
                            </td>
                            <td>
                                <a href="hapus_mahasiswa.php?nim=<?= $row['Nim'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data mahasiswa ini?');"><i class="fa-solid fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($page == 'kelola_jadwal'): ?>
        <h1 style="margin-top: 0;">Manajemen Jadwal Lab</h1>
        
        <div class="card" style="background-color: #fafafa; border: 1px solid #e0e0e0;">
            <h3 style="margin-top:0; color: var(--primary);">+ Buat Jadwal Baru</h3>
            <form method="POST" action="">
                
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label>Mata Kuliah / Kegiatan</label>
                        <input type="text" name="matkul" class="form-control" placeholder="Contoh: Praktikum Jaringan Komputer" required>
                    </div>
                    
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label>Kelas</label>
                        <select name="kelas" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            <optgroup label="Pilihan Gabungan">
                                <option value="Seluruh Angkatan 24">Seluruh Angkatan 24</option>
                                <option value="Seluruh Angkatan 23">Seluruh Angkatan 23</option>
                                <option value="Semua Angkatan">Semua Angkatan</option>
                            </optgroup>
                            <optgroup label="Angkatan 24">
                                <option value="S1 TT 24 001">S1 TT 24 001</option>
                                <option value="S1 TT 24 002">S1 TT 24 002</option>
                                <option value="S1 TT 24 003">S1 TT 24 003</option>
                                <option value="S1 TT 24 004">S1 TT 24 004</option>
                            </optgroup>
                            <optgroup label="Angkatan 23">
                                <option value="S1 TT 23 001">S1 TT 23 001</option>
                                <option value="S1 TT 23 002">S1 TT 23 002</option>
                                <option value="S1 TT 23 003">S1 TT 23 003</option>
                                <option value="S1 TT 23 004">S1 TT 23 004</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label>Hari</label>
                        <select name="hari" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Hari --</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label>Shift</label>
                        <select name="shift" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Shift --</option>
                            <option value="1">Shift 1</option>
                            <option value="2">Shift 2</option>
                            <option value="Susulan">Susulan / Tambahan</option>
                        </select>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label>Jam Mulai (24 Jam)</label>
                        <input type="text" name="jam_mulai" class="form-control" placeholder="Contoh: 08:30" pattern="^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$" title="Gunakan format 24 jam dengan titik dua (contoh: 08:30)" required maxlength="5">
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label>Jam Selesai (24 Jam)</label>
                        <input type="text" name="jam_selesai" class="form-control" placeholder="Contoh: 14:00" pattern="^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$" title="Gunakan format 24 jam dengan titik dua (contoh: 14:00)" required maxlength="5">
                    </div>
                </div>

                <div class="form-group">
                    <label>NIM Mahasiswa Tambahan / Khusus (Opsional)</label>
                    <p style="font-size: 11px; color: #888; margin-top: -3px; margin-bottom: 8px;">Biarkan kosong jika jadwal ini berlaku untuk seluruh mahasiswa di kelas yang dipilih. Jika ada mahasiswa susulan, pisahkan NIM dengan koma (Contoh: 1101224058, 1101224099)</p>
                    <input type="text" name="mhs_opsional" class="form-control" placeholder="Contoh: 1101224058, 1234567890">
                </div>

                <button type="submit" name="tambah_jadwal" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Jadwal</button>
            </form>
        </div>

        <h3 style="margin-top: 30px;">Daftar Jadwal Praktikum Aktif</h3>
        <div class="card" style="padding: 0;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Mata Kuliah</th>
                            <th>Hari</th>
                            <th>Kelas</th>
                            <th>Shift</th>
                            <th>Waktu (Jam)</th>
                            <th>Peserta Tambahan</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_tampil = "SELECT * FROM jadwal_lab ORDER BY id DESC";
                        $result = $conn->query($sql_tampil);
                        $no = 1;

                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td><strong style='color: var(--primary);'>" . htmlspecialchars($row['matkul']) . "</strong></td>";
                                echo "<td><span style='background: #e3f2fd; color: #0d47a1; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;'>" . htmlspecialchars($row['hari']) . "</span></td>";
                                echo "<td><span style='background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;'>" . htmlspecialchars($row['kelas']) . "</span></td>";
                                echo "<td>Shift " . htmlspecialchars($row['shift']) . "</td>";
                                echo "<td>" . substr($row['jam_mulai'], 0, 5) . " - " . substr($row['jam_selesai'], 0, 5) . "</td>";
                                echo "<td><small style='color: #666;'>" . (empty($row['mhs_opsional']) ? "<i>Sesuai Kelas</i>" : htmlspecialchars($row['mhs_opsional'])) . "</small></td>";
                                echo "<td style='text-align: center;'><a href='?page=kelola_jadwal&hapus_jadwal_id=" . $row['id'] . "' class='btn-delete' onclick=\"return confirm('Yakin ingin menghapus jadwal ini?');\"><i class='fa-solid fa-trash'></i> Hapus</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align:center; padding: 30px; color: #999;'>Belum ada jadwal praktikum yang terdaftar.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($page == 'pengaturan'): ?>
        <h1>Pengaturan Sistem</h1>
        <div class="card" style="border-left: 5px solid var(--primary);">
            <h3 style="color: var(--primary); margin-top: 0;">⚠️ Reset Data Masal</h3>
            <p style="font-size: 14px; color: #666;">Menghapus seluruh riwayat absensi, data wajah, and mahasiswa.</p>
            <button onclick="if(confirm('HAPUS SEMUA DATA?')) location.href='proses_reset.php'" style="background: var(--primary); color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: bold;">Hapus Seluruh Data</button>
        </div>
    <?php endif; ?>

</div>

<div id="faceModal" class="modal">
    <div class="modal-content">
        <h2 id="modalTitle" style="color: var(--primary); margin-bottom:20px;">Dataset Wajah</h2>
        <div class="grid-photo">
            <div class="photo-box"><img id="imgDepan" src=""><p><small>DEPAN</small></p></div>
            <div class="photo-box"><img id="imgKanan" src=""><p><small>KANAN</small></p></div>
            <div class="photo-box"><img id="imgKiri" src=""><p><small>KIRI</small></p></div>
            <div class="photo-box"><img id="imgAtas" src=""><p><small>ATAS</small></p></div>
        </div>
        <button class="btn-close" onclick="closeModal()">Tutup</button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // FUNGSI TOGGLE UNTUK MEMUNCULKAN KOLOM ASISTEN OPSIONAL
    function cekAsisten() {
        var asistenSelect = document.getElementById('asisten_select').value;
        var asistenCustom = document.getElementById('asisten_custom');
        
        if (asistenSelect === 'Lainnya') {
            asistenCustom.style.display = 'block';
            asistenCustom.required = true;
        } else {
            asistenCustom.style.display = 'none';
            asistenCustom.required = false;
        }
    }

    // FUNGSI BUKA/TUTUP SIDEBAR DI HP (HAMBURGER MENU)
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.querySelector('.sidebar-overlay').classList.toggle('show');
    }

    // FUNGSI MODAL WAJAH
    function openFaceModal(depan, kanan, kiri, atas, nama) {
        document.getElementById('modalTitle').innerText = "Dataset: " + nama;
        document.getElementById('imgDepan').src = depan;
        document.getElementById('imgKanan').src = kanan;
        document.getElementById('imgKiri').src = kiri;
        document.getElementById('imgAtas').src = atas;
        document.getElementById('faceModal').style.display = "flex";
    }
    function closeModal() { document.getElementById('faceModal').style.display = "none"; }
    
    // PIE CHART DASHBOARD
    if(document.getElementById('regChart')){
        new Chart(document.getElementById('regChart'), {
            type: 'doughnut',
            data: {
                labels: ['Terdaftar', 'Belum Scan'],
                datasets: [{
                    data: [<?= $total_terdaftar ?>, <?= $total_belum_scan ?>],
                    backgroundColor: ['#8B0000', '#eeeeee'],
                    borderWidth: 0
                }]
            },
            options: { cutout: '80%', plugins: { legend: { position: 'bottom' } } }
        });
    }

    // AJAX UNTUK TABEL PRESENSI REALTIME
    function updateTabelPresensi() {
        if (document.getElementById('tabel-realtime')) {
            $.ajax({
                url: "get_tabel_presensi.php", 
                type: "GET",
                success: function(data) {
                    $('#tabel-realtime').html(data);
                },
                error: function() {}
            });
        }
    }
    setInterval(updateTabelPresensi, 2000);
    $(document).ready(function(){ updateTabelPresensi(); });
</script>

</body>
</html>