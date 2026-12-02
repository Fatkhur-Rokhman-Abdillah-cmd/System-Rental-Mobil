
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentCar - Rental Mobil Terpercaya</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            Rent<span>Car.</span>
        </div>

        <ul class="nav-menu">
            <li><a href="index.php" class="active">Beranda</a></li>
            <li><a href="mobil.php">Daftar Mobil</a></li>
            <li><a href="booking.php">Booking</a></li>
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="login.php" class="btn-login">Login</a></li>
        </ul>

    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>
                Perjalanan Nyaman
                Bersama <span>RentCar.</span>
            </h1>

            <p>
                Temukan mobil terbaik untuk menemani perjalanan Anda.
                Harga terjangkau, kendaraan berkualitas, dan pelayanan
                terpercaya untuk setiap perjalanan.
            </p>

            <a href="mobil.php" class="btn">Lihat Daftar Mobil</a>
        </div>
    </section>

    <!-- SEARCH -->
    <section class="search-section">
        <form action="mobil.php" method="GET" class="search-box">

            <div>
                <label>Pilih Mobil</label>
                <select name="jenis">
                    <option value="">Semua Mobil</option>
                    <option value="MPV">MPV</option>
                    <option value="SUV">SUV</option>
                    <option value="Hatchback">Hatchback</option>
                </select>
            </div>

            <div>
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" required>
            </div>

            <div>
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" required>
            </div>

            <button type="submit" class="btn">Cari Mobil</button>

        </form>
    </section>

    <!-- DAFTAR MOBIL -->
    <section class="section">

        <div class="section-title">
            <h2>Mobil Pilihan Kami</h2>
            <p>Pilih kendaraan yang sesuai dengan kebutuhan perjalanan Anda.</p>
        </div>

        <div class="car-container">

            <div class="car-card">
                <img src="assets/images/avanza.jpg" alt="Toyota Avanza">
                <div class="car-info">
                    <h3>Toyota Avanza</h3>
                    <p>MPV | 7 Penumpang | Manual</p>
                    <div class="price">Rp350.000 / hari</div>
                    <a href="booking.php" class="btn">Booking Sekarang</a>
                </div>
            </div>

            <div class="car-card">
                <img src="assets/images/brio.jpg" alt="Honda Brio">
                <div class="car-info">
                    <h3>Honda Brio</h3>
                    <p>Hatchback | 5 Penumpang | Matic</p>
                    <div class="price">Rp250.000 / hari</div>
                    <a href="booking.php" class="btn">Booking Sekarang</a>
                </div>
            </div>

            <div class="car-card">
                <img src="assets/images/innova.jpg" alt="Toyota Innova">
                <div class="car-info">
                    <h3>Toyota Innova</h3>
                    <p>MPV | 7 Penumpang | Matic</p>
                    <div class="price">Rp500.000 / hari</div>
                    <a href="booking.php" class="btn">Booking Sekarang</a>
                </div>
            </div>

        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="features">
        <h2>Kenapa Memilih RentCar?</h2>

        <div class="feature-container">

            <div class="feature">
                <h3>Harga Terjangkau</h3>
                <p>Harga rental kompetitif dan sesuai dengan kualitas kendaraan.</p>
            </div>

            <div class="feature">
                <h3>Mobil Berkualitas</h3>
                <p>Kendaraan selalu dirawat dan diperiksa sebelum digunakan.</p>
            </div>

            <div class="feature">
                <h3>Pelayanan Terpercaya</h3>
                <p>Kami memberikan pelayanan terbaik untuk kenyamanan Anda.</p>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 RentCar. All Rights Reserved.</p>
        <p>Rental Mobil Mudah, Aman, dan Nyaman.</p>
    </footer>

</body>
</html>
