<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kredit | DriveDream</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: #0a0c10;
            color: #eef2ff;
            line-height: 1.5;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1a1e26;
        }
        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 10px;
        }

        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 85%;
            max-width: 1100px;
            background: rgba(15, 20, 30, 0.8);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .logo a {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        .logo-img {
            display: block;
            max-height: 42px;
            transform: scale(1.4);
            transform-origin: left center;
            filter: brightness(0) invert(1);
            transition: transform 0.2s;
        }
        .logo-img:hover { transform: scale(1.5); }

        .nav-links {
            display: flex;
            gap: 2rem;
        }
        .nav-links a {
            text-decoration: none;
            color: #cbd5e6;
            font-weight: 500;
            transition: 0.2s;
            font-size: 0.9rem;
        }
        .nav-links a:hover { color: #3b82f6; }

        .hero {
            height: 100vh;
            background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(0,0,0,0.5)), url('background.avif');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }
        .hero-content {
            animation: fadeInUp 1s ease;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero p {
            font-size: 1.2rem;
            margin-top: 1rem;
            opacity: 0.9;
        }
        .scroll-down {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            color: white;
            font-size: 1.8rem;
        }

        .calculator-section {
            max-width: 1200px;
            margin: -80px auto 5rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }
        .calculator-card {
            background: rgba(12, 16, 24, 0.85);
            backdrop-filter: blur(16px);
            border-radius: 2rem;
            border: 1px solid rgba(59, 130, 246, 0.4);
            box-shadow: 0 25px 45px rgba(0,0,0,0.5), 0 0 15px rgba(59,130,246,0.2);
            overflow: hidden;
        }
        .calc-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem;
        }
        .form-panel h3, .result-panel h3 {
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            border-left: 4px solid #3b82f6;
            padding-left: 1rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 500;
            margin-bottom: 0.6rem;
            color: #cbd5e6;
        }
        .form-group label i { color: #3b82f6; width: 1.4rem; }
        .form-group input {
            width: 100%;
            padding: 0.9rem 1.2rem;
            background: #0b0e16;
            border: 1px solid #2a3448;
            border-radius: 1.2rem;
            font-size: 1rem;
            color: #fff;
            transition: 0.2s;
            font-family: 'Space Grotesk', sans-serif;
        }
        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.3);
        }
        .btn-calc {
            background: linear-gradient(95deg, #3b82f6, #1e40af);
            border: none;
            padding: 1rem;
            border-radius: 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            font-family: 'Space Grotesk', sans-serif;
            margin-top: 1rem;
            box-shadow: 0 5px 12px rgba(59,130,246,0.3);
            transition: 0.2s;
        }
        .btn-calc:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }
        .result-panel {
            background: rgba(0, 0, 0, 0.35);
            border-radius: 1.5rem;
            padding: 0.5rem;
        }
        .result-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 1rem;
            color: #94a3b8;
            gap: 1rem;
        }
        .result-placeholder i { font-size: 3rem; opacity: 0.5; }
        .result-stats {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .stat-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 1rem;
            background: rgba(59,130,246,0.08);
            border-radius: 1rem;
            border-left: 2px solid #3b82f6;
        }
        .stat-label { font-weight: 500; color: #b9c7dd; }
        .stat-value { font-weight: 700; font-family: monospace; font-size: 1.05rem; }
        .highlight-stat {
            background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(37,99,235,0.1));
            margin-top: 0.5rem;
            border-left: 3px solid #3b82f6;
        }
        .highlight-stat .stat-value { color: #60a5fa; font-size: 1.3rem; }

        .about-modern, .contact-new {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 1.5rem;
        }
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .section-header h2 {
            font-size: 2.2rem;
            font-weight: 600;
            background: linear-gradient(135deg, #fff, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .divider {
            width: 70px;
            height: 3px;
            background: #3b82f6;
            margin: 0.8rem auto;
            border-radius: 3px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
        }
        .feature-card {
            background: rgba(18, 22, 32, 0.7);
            backdrop-filter: blur(8px);
            border-radius: 1.8rem;
            padding: 2rem 1.5rem;
            text-align: center;
            border: 1px solid rgba(59,130,246,0.2);
            transition: 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            border-color: #3b82f6;
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.4);
        }
        .feature-icon {
            font-size: 2.5rem;
            background: linear-gradient(145deg, #1e2a3e, #0f1219);
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 2rem;
            margin: 0 auto 1.2rem;
            color: #3b82f6;
        }
        .feature-card h3 { font-size: 1.4rem; margin-bottom: 0.8rem; }
        .feature-card p { color: #a0afc3; font-size: 0.9rem; }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            background: rgba(10, 14, 20, 0.6);
            border-radius: 2rem;
            backdrop-filter: blur(8px);
            border: 1px solid #2a3448;
            overflow: hidden;
        }
        .contact-info {
            padding: 2rem;
            background: linear-gradient(145deg, #0f1320, #090b12);
        }
        .contact-info h3 { font-size: 1.7rem; margin-bottom: 1rem; }
        .contact-detail {
            margin: 1.5rem 0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .contact-detail i {
            width: 40px;
            height: 40px;
            background: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            color: #3b82f6;
            font-size: 1.2rem;
        }
        .social-links {
            display: flex;
            gap: 1.2rem;
            margin-top: 2rem;
        }
        .social-links a {
            background: #1e293b;
            width: 42px;
            height: 42px;
            border-radius: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e6;
            font-size: 1.3rem;
            transition: 0.2s;
        }
        .social-links a:hover {
            background: #3b82f6;
            color: white;
            transform: translateY(-3px);
        }
        .contact-form { padding: 2rem; }
        .contact-form h3 { font-size: 1.5rem; margin-bottom: 1rem; }
        .input-group { margin-bottom: 1rem; }
        .input-group input, .input-group textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            background: #0b0e16;
            border: 1px solid #2a3448;
            border-radius: 1rem;
            color: white;
            font-family: inherit;
        }
        .input-group textarea { resize: vertical; min-height: 90px; }
        .send-btn {
            background: #3b82f6;
            border: none;
            padding: 0.8rem;
            border-radius: 1.2rem;
            color: white;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: 0.2s;
        }
        .send-btn:hover { background: #2563eb; }
        footer {
            text-align: center;
            padding: 2rem;
            background: #05070a;
            font-size: 0.8rem;
            border-top: 1px solid #1f2a3e;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(10px); }
        }

        @media (max-width: 768px) {
            .navbar { width: 92%; padding: 0.6rem 1.2rem; }
            .hero h1 { font-size: 2.5rem; }
            .calc-inner { grid-template-columns: 1fr; gap: 1rem; padding: 1.5rem; }
            .contact-wrapper { grid-template-columns: 1fr; }
            .features-grid { gap: 1rem; }
            .logo-img { max-height: 38px; transform: scale(1.2); }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">
        <a href="#beranda"><img src="logo.png" alt="DriveDream Logo" class="logo-img"></a>
    </div>
    <div class="nav-links">
        <a href="#beranda"><i class="fas fa-home"></i> Beranda</a>
        <a href="#tentang"><i class="fas fa-info-circle"></i> Tentang</a>
        <a href="#kontak"><i class="fas fa-envelope"></i> Kontak</a>
    </div>
</nav>

<section id="beranda" class="hero">
    <div class="hero-content">
        <h1>Drive Your Dream</h1>
        <p>kredit mobil tanpa ribet, langsung hitung</p>
    </div>
    <div class="scroll-down"><i class="fas fa-chevron-down"></i></div>
</section>

<div class="calculator-section">
    <div class="calculator-card">
        <div class="calc-inner">
            <div class="form-panel">
                <h3><i class="fas fa-calculator"></i> Hitung Kredit</h3>
                <form method="post">
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Harga Mobil</label>
                        <input type="number" name="harga" placeholder="Masukkan Harga Mobil" required value="<?= isset($_POST['harga']) ? $_POST['harga'] : '' ?>">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-percent"></i> Uang Muka (DP) %</label>
                        <input type="number" name="dp" placeholder="Masukan Uang Muka (DP)" required value="<?= isset($_POST['dp']) ? $_POST['dp'] : '' ?>">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Tenor (Tahun)</label>
                        <input type="number" name="tenor" placeholder="Masukkan Jangka Waktu" required value="<?= isset($_POST['tenor']) ? $_POST['tenor'] : '' ?>">
                    </div>
                    <button class="btn-calc" type="submit" name="hitung"><i class="fas fa-chart-line"></i> Hitung</button>
                </form>
            </div>
            <div class="result-panel">
                <h3><i class="fas fa-file-invoice-dollar"></i> Estimasi Angsuran</h3>
                <?php if(isset($_POST['hitung'])): 
                    $harga = (float)$_POST['harga'];
                    $dp_persen = (float)$_POST['dp'];
                    $tenor_tahun = (float)$_POST['tenor'];
                    $bunga = 0.2 * $harga;
                    $dp = ($dp_persen / 100) * $harga;
                    $bulan = $tenor_tahun * 12;
                    $total = ($harga + $bunga) - $dp;
                    $angsuran = $total / $bulan;
                ?>
                <div class="result-stats">
                    <div class="stat-item"><span class="stat-label">🚗 Harga Mobil</span><span class="stat-value">Rp <?= number_format($harga, 0, ',', '.') ?></span></div>
                    <div class="stat-item"><span class="stat-label">💰 DP (<?= $dp_persen ?>%)</span><span class="stat-value">Rp <?= number_format($dp, 0, ',', '.') ?></span></div>
                    <div class="stat-item"><span class="stat-label">📅 Tenor</span><span class="stat-value"><?= $tenor_tahun ?> tahun (<?= $bulan ?> bulan)</span></div>
                    <div class="stat-item"><span class="stat-label">📈 Bunga Flat 20%</span><span class="stat-value">Rp <?= number_format($bunga, 0, ',', '.') ?></span></div>
                    <div class="stat-item highlight-stat"><span class="stat-label">💵 Angsuran / Bulan</span><span class="stat-value">Rp <?= number_format($angsuran, 0, ',', '.') ?></span></div>
                </div>
                <?php else: ?>
                <div class="result-placeholder"><i class="fas fa-chart-simple"></i><p>Masukkan data kredit Anda<br>untuk melihat angsuran</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<section id="tentang" class="about-modern">
    <div class="section-header"><h2>Mengapa DriveDream?</h2><div class="divider"></div><p style="color:#a0afc3;">Kemudahan kredit mobil dengan teknologi terkini</p></div>
    <div class="features-grid">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-bolt"></i></div><h3>Super Cepat</h3><p>Proses hitung kurang dari 1 detik, tanpa registrasi atau ribet.</p></div>
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-chart-line"></i></div><h3>Transparan</h3><p>Bunga flat 20% dan rincian biaya jelas.</p></div>
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-laptop-code"></i></div><h3>Responsif & Modern</h3><p>Akses dari laptop, tablet, atau ponsel dengan tampilan optimal.</p></div>
    </div>
</section>

<section id="kontak" class="contact-new">
    <div class="contact-wrapper">
        <div class="contact-info">
            <h3><i class="fas fa-headset"></i> Hubungi Kami</h3>
            <div class="contact-detail"><i class="fas fa-map-marker-alt"></i><span>Semarang, Indonesia</span></div>
            <div class="contact-detail"><i class="fas fa-phone-alt"></i><span>+62 812 3456 7890</span></div>
            <div class="contact-detail"><i class="fas fa-envelope"></i><span>hello@drivedream.id</span></div>
            <div class="social-links">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
        <div class="contact-form">
            <h3>Kirim Pesan</h3>
            <form action="#" method="post">
                <div class="input-group"><input type="text" placeholder="Nama lengkap" required></div>
                <div class="input-group"><input type="email" placeholder="Email aktif" required></div>
                <div class="input-group"><textarea placeholder="Tanyakan kredit atau kebutuhan lainnya..."></textarea></div>
                <button class="send-btn" type="submit"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

<footer><i class="fas fa-car-side"></i> &copy; 2026 DriveDream — Wujudkan mimpi Anda</footer>

<?php
if(isset($_POST['hitung'])) {
}
?>
</body>
</html>