
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentCar - Rental Mobil Terpercaya</title>
    <style>
        /* Reset & global */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #F1F5F9;
            color: #334155;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 50px;
            background-color: #0700CC;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        }

        .logo {
            color: #FFFFFF;
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #38CFA7;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
            list-style: none;
        }

        .nav-menu a {
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #38CFA7;
        }

        .btn-login {
            padding: 10px 22px;
            border-radius: 7px;
            background-color: #38CFA7;
            color: #0700CC !important;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #2BB58F;
        }

        /* Hero */
        .hero {
            display: flex;
            align-items: center;
            min-height: 480px;
            padding: 60px 8%;
            background-color: #0039CC;
            color: #FFFFFF;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero h1 {
            margin-bottom: 20px;
            font-size: 45px;
            font-weight: bold;
            line-height: 1.2;
        }

        .hero h1 span {
            color: #38CFA7;
        }

        .hero p {
            margin-bottom: 30px;
            color: #E0F2FE;
            font-size: 17px;
            line-height: 1.8;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 13px 25px;
            border: none;
            border-radius: 7px;
            background-color: #38CFA7;
            color: #0700CC;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #2BB58F;
            transform: translateY(-2px);
        }

        /* Search */
        .search-section {
            position: relative;
            margin-top: -35px;
            padding: 35px 8%;
        }

        .search-box {
            display: grid;
            grid-template-columns: repeat(3, 1fr) auto;
            align-items: end;
            gap: 15px;
            padding: 25px;
            border-radius: 12px;
            background-color: #FFFFFF;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .search-box label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: bold;
        }

        .search-box input,
        .search-box select {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background-color: #F8FAFC;
            color: #334155;
            outline: none;
        }

        .search-box input:focus,
        .search-box select:focus {
            border-color: #0700CC;
            box-shadow: 0 0 0 3px rgba(7, 0, 204, 0.1);
        }

        /* General section */
        .section {
            padding: 55px 8%;
        }

        .section-title {
            margin-bottom: 35px;
            text-align: center;
        }

        .section-title h2 {
            margin-bottom: 10px;
            color: #0700CC;
            font-size: 30px;
        }

        .section-title p {
            color: #64748B;
            font-size: 15px;
        }

        /* Car list */
        .car-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .car-card {
            overflow: hidden;
            border-radius: 12px;
            background-color: #FFFFFF;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(7, 0, 204, 0.12);
        }

        .car-card img {
            display: block;
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .car-info {
            padding: 20px;
        }

        .car-info h3 {
            margin-bottom: 10px;
            color: #0700CC;
            font-size: 20px;
        }

        .car-info p {
            margin-bottom: 15px;
            color: #64748B;
            font-size: 14px;
        }

        .price {
            margin-bottom: 18px;
            color: #007ACC;
            font-size: 19px;
            font-weight: bold;
        }

        /* Features */
        .features {
            padding: 55px 8%;
            background-color: #0700CC;
            color: #FFFFFF;
            text-align: center;
        }

        .features h2 {
            color: #FFFFFF;
            font-size: 30px;
        }

        .feature-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 35px;
        }

        .feature {
            padding: 20px;
            border-radius: 10px;
            background-color: #0039CC;
            transition: 0.3s;
        }

        .feature:hover {
            transform: translateY(-5px);
        }

        .feature h3 {
            margin-bottom: 12px;
            color: #38CFA7;
            font-size: 19px;
        }

        .feature p {
            color: #E0F2FE;
            font-size: 14px;
            line-height: 1.7;
        }

        /* Footer */
        footer {
            padding: 25px;
            background-color: #1E293B;
            color: #FFFFFF;
            text-align: center;
            line-height: 1.8;
        }

        footer p {
            color: #CBD5E1;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .navbar {
                padding: 18px 25px;
            }

            .nav-menu {
                gap: 18px;
            }

            .car-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .search-box {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 18px;
            }

            .hero {
                min-height: 400px;
                padding: 50px 6%;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 15px;
            }

            .search-box {
                grid-template-columns: 1fr;
            }

            .car-container,
            .feature-container {
                grid-template-columns: 1fr;
            }

            .section-title h2,
            .features h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 22px;
            }

            .nav-menu {
                gap: 12px;
            }

            .nav-menu a {
                font-size: 13px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .section,
            .features,
            .search-section {
                padding-right: 5%;
                padding-left: 5%;
            }

            .section,
            .features {
                padding-top: 40px;
                padding-bottom: 40px;
            }
        }
    </style>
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
