<?php
session_start();
require_once 'koneksi.php';

// Pastikan koneksi dari koneksi.php tersedia sebagai $conn.
$totalMobil = 0;
$totalTersedia = 0;
$totalTidakTersedia = 0;

if (isset($conn) && $conn instanceof mysqli) {
    $hasil = $conn->query(
        "SELECT COUNT(*) AS total,
                SUM(status='tersedia') AS tersedia,
                SUM(status='tidak tersedia') AS tidak_tersedia
         FROM mobil"
    );

    if ($hasil) {
        $data = $hasil->fetch_assoc();
        $totalMobil = (int)($data['total'] ?? 0);
        $totalTersedia = (int)($data['tersedia'] ?? 0);
        $totalTidakTersedia = (int)($data['tidak_tersedia'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - RentCar</title>
    <link rel="stylesheet" href="style-admin.css">
</head>

<body>
    <header class="topbar">
        <a class="brand" href="beranda.php">Rent<span>Car.</span></a>

        <nav>
            <a class="active" href="beranda.php">Dashboard</a>
            <a href="lihat_data_mobil.php">Data Mobil</a>
            <a href="form_mobil.php">Tambah Mobil</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <div class="page-heading">
            <div>
                <p class="eyebrow">PANEL ADMIN</p>
                <h1>Dashboard</h1>
                <p>Kelola data kendaraan rental dengan mudah.</p>
            </div>

            <a class="button" href="form_mobil.php">+ Tambah Mobil</a>
        </div>

        <section class="stats">
            <article class="stat-card">
                <span>Total Mobil</span>
                <strong><?= $totalMobil ?></strong>
            </article>

            <article class="stat-card">
                <span>Mobil Tersedia</span>
                <strong><?= $totalTersedia ?></strong>
            </article>

            <article class="stat-card">
                <span>Mobil Tidak Tersedia</span>
                <strong><?= $totalTidakTersedia ?></strong>
            </article>
        </section>

        <section class="panel">
            <h2>Menu Pengelolaan</h2>

            <div class="quick-links">
                <a href="lihat_data_mobil.php">
                    <b>Data Mobil</b>
                    <span>Lihat, ubah, dan hapus data kendaraan.</span>
                </a>

                <a href="form_mobil.php">
                    <b>Tambah Mobil</b>
                    <span>Masukkan kendaraan baru ke sistem.</span>
                </a>
            </div>
        </section>
    </main>

    <footer>
        © 2026 RentCar. Sistem Rental Mobil.
    </footer>
</body>
</html>