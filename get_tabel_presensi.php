<?php
// get_tabel_presensi.php
require 'koneksi.php';

// MENGGUNAKAN LEFT JOIN AGAR DATA TETAP MUNCUL MESKIPUN JADWAL/KELAS KOSONG
// SUDAH DIUPDATE JOIN KE TABEL jadwal_lab (jl.id) DAN KOLOM matkul
$sql = "SELECT a.id_absensi, a.waktu_masuk, a.status, m.Nama, k.nama_kelas, jl.matkul, jl.shift 
        FROM absensi a 
        LEFT JOIN mahasiswa m ON a.nim = m.Nim 
        LEFT JOIN kelas k ON m.id_kelas = k.id_kelas
        LEFT JOIN jadwal_lab jl ON a.id_jadwal = jl.id
        ORDER BY a.waktu_masuk DESC";

$result = $conn->query($sql);

if($result && $result->num_rows > 0):
    while($row = $result->fetch_assoc()):
?>
    <tr>
        <td><strong><?= date('H:i:s', strtotime($row['waktu_masuk'])) ?></strong><br><small><?= date('d M Y', strtotime($row['waktu_masuk'])) ?></small></td>
        
        <td><?= htmlspecialchars($row['Nama'] ?? 'NIM Tidak Terdaftar') ?></td>
        
        <td><?= htmlspecialchars($row['nama_kelas'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['matkul'] ?? 'Tidak ada jadwal') ?></td>
        <td style="text-align:center;">
            <?= isset($row['shift']) ? 'Shift ' . $row['shift'] : '-' ?>
        </td>
        
        <td>
            <span class="status-badge <?= ($row['status'] ?? '') == 'Hadir' ? 'bg-success' : 'bg-danger' ?>">
                ● <?= strtoupper($row['status'] ?? 'UNKNOWN') ?>
            </span>
        </td>
        <td style="text-align:center;">
            <a href="hapus_absen.php?id=<?= $row['id_absensi'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus absensi ini?');">
               Hapus
            </a>
        </td>
    </tr>
<?php 
    endwhile; 
else: 
?>
    <tr><td colspan="7" style="text-align:center; padding: 50px; color: #999;">Belum ada data absensi.</td></tr>
<?php 
endif; 
?>