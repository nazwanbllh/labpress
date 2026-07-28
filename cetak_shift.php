<?php
require 'koneksi.php';

// 1. Ambil parameter dari form
$shift = isset($_GET['shift']) ? $_GET['shift'] : '';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$asisten = isset($_GET['asisten']) ? $_GET['asisten'] : '';
$asisten_custom = isset($_GET['asisten_custom']) ? $_GET['asisten_custom'] : '';

// 2. Tentukan Nama Asisten
$nama_asisten = ($asisten == 'Lainnya') ? $asisten_custom : $asisten;
if (empty($nama_asisten)) {
    $nama_asisten = "......................."; // Default jika kosong
}

if (empty($shift) || empty($tanggal)) {
    die("Parameter Shift dan Tanggal diperlukan.");
}

// 3. Ubah Header agar terdownload sebagai file Excel (.xls) Asli
header("Content-Type: application/vnd-ms-excel");
$nama_file = "Laporan_Presensi_" . str_replace(' ', '_', $kelas) . "_Shift" . $shift . "_" . $tanggal . ".xls";
header("Content-Disposition: attachment; filename=" . $nama_file);
?>

<table border="1">
    <tr>
        <th colspan="7" style="font-size: 16px; font-weight: bold; text-align: center; height: 40px; vertical-align: middle;">
            LAPORAN PRESENSI PRAKTIKUM LAB TRACK<br>
            Tanggal: <?= $tanggal ?> | Shift: <?= $shift ?> | Kelas: <?= htmlspecialchars($kelas) ?>
        </th>
    </tr>
    <tr>
        <th style="background-color: #FFFF00; height: 30px; vertical-align: middle;">No</th>
        <th style="background-color: #FFFF00; vertical-align: middle;">Waktu Masuk</th>
        <th style="background-color: #FFFF00; vertical-align: middle;">Nama Mahasiswa</th>
        <th style="background-color: #FFFF00; vertical-align: middle;">Kelas</th>
        <th style="background-color: #FFFF00; vertical-align: middle;">Mata Kuliah</th>
        <th style="background-color: #FFFF00; vertical-align: middle;">Shift</th>
        <th style="background-color: #FFFF00; vertical-align: middle;">Status</th>
    </tr>

    <?php
    // LOGIKA FILTER KELAS
    $filter_kelas = "";
    if ($kelas != "Semua Angkatan" && strpos($kelas, 'Seluruh') === false) {
        // Jika pilih kelas spesifik (S1 TT 24 001)
        $filter_kelas = " AND k.nama_kelas = '$kelas' ";
    } elseif (strpos($kelas, '24') !== false) {
        // Jika pilih Seluruh Angkatan 24
        $filter_kelas = " AND k.nama_kelas LIKE '%24%' ";
    } elseif (strpos($kelas, '23') !== false) {
        // Jika pilih Seluruh Angkatan 23
        $filter_kelas = " AND k.nama_kelas LIKE '%23%' ";
    }

    // 4. QUERY DATABASE (SUDAH DISESUAIKAN DENGAN TABEL BARU jadwal_lab)
    $query = "
    SELECT a.waktu_masuk, m.Nama, k.nama_kelas, jl.matkul AS nama_matkul, jl.shift, a.status
    FROM absensi a
    JOIN mahasiswa m ON a.nim = m.Nim
    LEFT JOIN kelas k ON m.id_kelas = k.id_kelas
    JOIN jadwal_lab jl ON a.id_jadwal = jl.id
    WHERE jl.shift = '$shift'
    AND DATE(a.waktu_masuk) = '$tanggal'
    $filter_kelas
    ORDER BY a.waktu_masuk ASC
    ";

    $result = $conn->query($query);
    $no = 1;

    // 5. Masukkan data ke dalam baris tabel
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td style='text-align: center;'>" . $no++ . "</td>";
            echo "<td style='text-align: center;'>" . $row['waktu_masuk'] . "</td>";
            echo "<td>" . htmlspecialchars($row['Nama']) . "</td>";
            echo "<td style='text-align: center;'>" . htmlspecialchars($row['nama_kelas']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_matkul']) . "</td>";
            echo "<td style='text-align: center;'>" . htmlspecialchars($row['shift']) . "</td>";
            
            // Beri warna hijau teks jika Hadir
            if($row['status'] == 'Hadir') {
                echo "<td style='color: green; font-weight: bold; text-align: center;'>" . $row['status'] . "</td>";
            } else {
                echo "<td style='text-align: center;'>" . $row['status'] . "</td>";
            }
            
            echo "</tr>";
        }
    } else {
        // Jika tidak ada data di tanggal, shift, dan kelas tersebut
        echo "<tr><td colspan='7' style='text-align: center; height: 50px; vertical-align: middle;'>Tidak ada data presensi yang sesuai.</td></tr>";
    }
    ?>
    
    <tr><td colspan="7" style="border: none;"></td></tr>
    <tr><td colspan="7" style="border: none;"></td></tr>
    
    <tr>
        <td colspan="5" style="border: none;"></td>
        <td colspan="2" style="border: none; text-align: center;">
            Mengetahui,<br>
            Asisten Praktikum Jaga<br>
            <br><br><br><br><br>
            <strong><?= htmlspecialchars($nama_asisten) ?></strong>
        </td>
    </tr>
</table>