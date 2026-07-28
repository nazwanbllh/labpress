<?php
session_start();

// KUNCI PERUBAHAN ADA DI SINI:
// Setiap kali halaman login ini dibuka (diklik dari index), 
// kita paksa browser untuk melupakan status login sebelumnya.
// Jadi admin WAJIB masukin password lagi.
if (!isset($_POST['btn_login'])) {
    session_unset();
    session_destroy();
    session_start(); // Mulai lembaran sesi baru yang kosong
}

$error_msg = "";

if(isset($_POST['btn_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // USERNAME DAN PASSWORD ADMIN
    $username_benar = "admin";
    $password_benar = "admin123";

    if($username === $username_benar && $password === $password_benar) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin-dashboard.php");
        exit;
    } else {
        $error_msg = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Lab Track</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        body { background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        
        .login-card { background: white; width: 400px; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; border-top: 6px solid #8B0000; }
        .login-card img { height: 50px; margin-bottom: 20px; }
        .login-card h2 { color: #333; margin-bottom: 5px; }
        .login-card p { color: #777; font-size: 14px; margin-bottom: 30px; }
        
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 8px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; transition: 0.3s; }
        .form-group input:focus { border-color: #8B0000; outline: none; box-shadow: 0 0 0 3px rgba(139,0,0,0.1); }
        
        .btn-login { width: 100%; background-color: #8B0000; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background-color: #600000; }
        
        .error-box { background-color: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; font-weight: 600; }
        .back-link { display: inline-block; margin-top: 20px; font-size: 13px; color: #8B0000; text-decoration: none; font-weight: 600; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="https://jakarta.telkomuniversity.ac.id/wp-content/uploads/2023/11/TELU-JKT-LOGO-scaled.webp" alt="Logo">
        <h2>Admin Panel</h2>
        <p>Silakan masuk ke akun Asisten Laboratorium</p>

        <?php if($error_msg != ""): ?>
            <div class="error-box"><?= $error_msg ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="btn_login" class="btn-login">Masuk Sekarang</button>
        </form>

        <a href="index.php" class="back-link">← Kembali ke Halaman Utama</a>
    </div>

</body>
</html>