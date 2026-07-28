<?php
session_start();
session_unset();    // Hapus semua variabel sesi
session_destroy();  // Hancurkan sesi secara total

// Tendang kembali ke halaman landing page
header("Location: index.php");
exit;
?>