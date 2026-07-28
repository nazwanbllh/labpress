<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Track - Sistem Presensi Face Recognition</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #8B0000; --bg-light: #f9f9f9; --text-dark: #333; --text-gray: #666; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        body { background-color: var(--bg-light); color: var(--text-dark); }

        /* NAVBAR */
        .navbar { 
            background-color: white; 
            padding: 15px 50px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: sticky; 
            top: 0; 
            z-index: 2000; /* Ditingkatkan agar di atas hero */
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            pointer-events: auto; /* Pastikan bisa diklik */
        }
        .nav-brand img { height: 45px; } 
        .nav-links { display: flex; gap: 15px; align-items: center; z-index: 2001; }
        .nav-btn { color: var(--text-dark); text-decoration: none; padding: 8px 20px; border-radius: 5px; font-size: 14px; font-weight: 600; transition: 0.3s; position: relative; z-index: 2002; }
        .nav-btn:hover { color: var(--primary); }
        .btn-login { background-color: var(--primary); color: white !important; }

        /* HERO SECTION */
        .hero {
            background: url('https://jakarta.telkomuniversity.ac.id/wp-content/uploads/2023/03/gedung-tel-u-jakarta-scaled.webp') center/cover no-repeat;
            height: 85vh; 
            display: flex; 
            position: relative;
            justify-content: center; 
            align-items: center; 
            text-align: center; 
            color: white; 
            padding: 0 20px;
            overflow: hidden;
        }
        
        /* Overlay Gelap */
        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(rgba(139, 0, 0, 0.75), rgba(0, 0, 0, 0.8));
            z-index: 1;
            pointer-events: none; /* KRUSIAL: Agar klik tembus ke tombol di bawahnya */
        }

        /* Konten Hero */
        .hero-content {
            position: relative;
            z-index: 10; /* Jauh lebih tinggi dari overlay */
            max-width: 900px;
            pointer-events: auto;
        }

        .hero h1 { font-size: 48px; font-weight: 800; margin-bottom: 20px; letter-spacing: 1px; }
        .hero p { font-size: 18px; line-height: 1.6; margin-bottom: 40px; color: #eee; }
        .hero-buttons { display: flex; gap: 20px; justify-content: center; position: relative; z-index: 15; }
        
        .btn-primary, .btn-outline { 
            position: relative; 
            z-index: 20; 
            display: inline-block;
            padding: 15px 35px; 
            text-decoration: none; 
            border-radius: 8px; 
            transition: 0.3s; 
            cursor: pointer;
        }
        .btn-primary { background-color: white; color: var(--primary); font-weight: 800; }
        .btn-outline { background-color: transparent; color: white; font-weight: 600; border: 2px solid white; }
        .btn-primary:hover, .btn-outline:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }

        /* FEATURES SECTION */
        .features-section { padding: 80px 50px; text-align: center; background: white; position: relative; z-index: 50; }
        .features-section h2 { font-size: 32px; color: var(--primary); margin-bottom: 10px; }
        .features-section > p { color: var(--text-gray); margin-bottom: 50px; font-size: 16px; }
        .grid-features { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto; }
        .feature-card { background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #f0f0f0; }
        .feature-card:hover { transform: translateY(-10px); border-color: var(--primary); }
        
        .icon-wrapper { width: 70px; height: 70px; background-color: #fce4e4; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px auto; }
        .feature-card h3 { font-size: 20px; margin-bottom: 15px; }

        /* FOOTER */
        footer { background-color: #222; color: white; padding: 60px 20px; text-align: center; margin-top: 50px; position: relative; z-index: 50; }
        footer img { height: 50px; filter: brightness(0) invert(1); margin-bottom: 20px; }
        footer h3 { font-size: 24px; margin-bottom: 10px; }
        footer .dev-highlight { color: #ff6b6b; font-weight: bold; margin-top: 15px; display: block; font-size: 18px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">
            <img src="https://jakarta.telkomuniversity.ac.id/wp-content/uploads/2023/11/TELU-JKT-LOGO-scaled.webp" alt="Telkom University Jakarta">
        </div>
        <div class="nav-links">
            <a href="#" class="nav-btn">Home</a>
            <a href="#fitur" class="nav-btn">Fitur</a>
            <a href="#kontak" class="nav-btn">Kontak Pengembang</a>
            <a href="admin-login.php" class="nav-btn btn-login"><i class="fa-solid fa-lock"></i> Login Admin</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Sistem Presensi Berbasis Face Recognition</h1>
            <p>Sistem kehadiran modern menggunakan teknologi AI Face Recognition yang terintegrasi dengan Smart Door Lock untuk keamanan dan efisiensi ruang praktikum.</p>
            <div class="hero-buttons">
                <a href="#fitur" class="btn-primary">Pelajari Sistem</a>
                <a href="#kontak" class="btn-outline">Kontak Pengembang</a>
            </div>
        </div>
    </section>

    <section id="fitur" class="features-section">
        <h2>Fitur Premium Sistem</h2>
        <p>Teknologi cerdas untuk meningkatkan keamanan dan efektivitas operasional laboratorium.</p>

        <div class="grid-features">
            <div class="feature-card">
                <div class="icon-wrapper"><i class="fa-solid fa-robot"></i></div>
                <h3>Face Recognition AI</h3>
                <p>Sistem pengenalan wajah berakurasi tinggi untuk mengidentifikasi mahasiswa secara real-time.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon-wrapper"><i class="fa-solid fa-lock"></i></div>
                <h3>Smart Door Lock</h3>
                <p>Pintu otomatis terbuka hanya untuk mahasiswa terverifikasi dengan jadwal praktikum aktif.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon-wrapper"><i class="fa-solid fa-chart-pie"></i></div>
                <h3>Dashboard Presensi</h3>
                <p>Grafik dan statistik presensi untuk dosen dan admin dalam satu dashboard terpadu.</p>
            </div>
        </div>
    </section>

    <footer id="kontak">
        <img src="https://jakarta.telkomuniversity.ac.id/wp-content/uploads/2023/11/TELU-JKT-LOGO-scaled.webp" alt="Telkom University Jakarta">
        <h3>Lab Track System</h3>
        <p>Proyek Inovasi Teknologi Internet of Things (IoT) & Artificial Intelligence (AI)</p>
        <p>Telkom University Kampus Jakarta</p>
        <span class="dev-highlight">Dikembangkan oleh: Asisten Laboratorium Telkom University Kampus Jakarta</span>
    </footer>

</body>
</html>