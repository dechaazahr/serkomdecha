<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>DriveDream</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: #0f172a;
    color: #e2e8f0;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    background: rgba(15,23,42,0.9);
    position: sticky;
    top: 0;
}

.logo {
    overflow: hidden;
}

.logo img {
    height: 45px;
    transform: scale(1.5);
    transform-origin: center;
}

.nav-links a {
    color: #cbd5f5;
    margin-left: 20px;
    text-decoration: none;
}

.nav-links a:hover {
    color: #3b82f6;
}

.slider {
    height: 250px;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('https://source.unsplash.com/1200x400/?car') center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: bold;
}

section {
    padding: 50px 20px;
    text-align: center;
}

.box {
    background: #1e293b;
    padding: 25px;
    width: 320px;
    margin: auto;
    border-radius: 15px;
}

input, button {
    width: 100%;
    padding: 10px;
    margin-top: 12px;
    border-radius: 8px;
    border: none;
}

input {
    background: #0f172a;
    color: white;
}

button {
    background: #3b82f6;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #2563eb;
}

.hasil {
    margin-top: 15px;
    text-align: left;
    font-size: 14px;
}

footer {
    text-align: center;
    padding: 15px;
    background: #020617;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <img src="logo.png" alt="DriveDream">
    </div>
    <div class="nav-links">
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#kontak">Kontak</a>
    </div>
</div>

<section id="beranda">
<h2>Kalkulator Kredit</h2>

<div class="box">
<form method="post">
<input type="number" name="harga" placeholder="Harga Mobil" required>
<input type="number" name="dp" placeholder="DP (%)" required>
<input type="number" name="tenor" placeholder="Tenor (tahun)" required>
<button type="submit" name="hitung">Hitung</button>
</form>

<?php
if(isset($_POST['hitung'])){
    $harga = $_POST['harga'];
    $dp_persen = $_POST['dp'];
    $tenor = $_POST['tenor'];

    $bunga = 0.2 * $harga;
    $dp = ($dp_persen/100) * $harga;
    $bulan = $tenor * 12;

    $total = ($harga + $bunga) - $dp;
    $angsuran = $total / $bulan;

    echo "<div class='hasil'>
    Harga : Rp ".number_format($harga,0,',','.')."<br>
    DP : Rp ".number_format($dp,0,',','.')."<br>
    Tenor : $tenor tahun ($bulan bulan)<br>
    Bunga : Rp ".number_format($bunga,0,',','.')."<br><br>
    <b>Angsuran / bulan : Rp ".number_format($angsuran,0,',','.')."</b>
    </div>";
}
?>
</div>
</section>

<section id="tentang">
<h2>Tentang</h2>
<p>Aplikasi sederhana untuk menghitung kredit mobil dengan cepat.</p>
</section>

<section id="kontak">
<h2>Kontak</h2>
<p>hello@drivedream.id</p>
</section>

<footer>
&copy; 2026 DriveDream
</footer>

</body>
</html>