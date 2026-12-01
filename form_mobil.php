<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mobil - RentCar</title>
    <link rel="stylesheet" href="style-admin.css">
</head>

<body>
    <header class="topbar">
        <a class="brand" href="beranda.php">Rent<span>Car.</span></a>

        <nav>
            <a href="beranda.php">Dashboard</a>
            <a class="active" href="lihat_data_mobil.php">Data Mobil</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="container narrow">
        <div class="page-heading">
            <div>
                <p class="eyebrow">DATA KENDARAAN</p>
                <h1>Tambah Mobil</h1>
                <p>Isi informasi kendaraan yang akan ditambahkan.</p>
            </div>
        </div>

        <section class="panel">
            <form action="proses_mobil.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="field">
                        <label for="plat">Nomor Polisi</label>
                        <input id="plat" name="plat" type="text" maxlength="10"
                               placeholder="Contoh: R 1234 AB" required>
                    </div>

                    <div class="field">
                        <label for="merk">Merk / Tipe Mobil</label>
                        <input id="merk" name="merk" type="text" maxlength="20"
                               placeholder="Contoh: Toyota Avanza" required>
                    </div>

                    <div class="field">
                        <label for="tahun">Tahun</label>
                        <input id="tahun" name="tahun" type="number" min="1980"
                               max="2100" placeholder="2024" required>
                    </div>

                    <div class="field">
                        <label for="harga_per_hari">Harga per Hari (Rp)</label>
                        <input id="harga_per_hari" name="harga_per_hari" type="number"
                               min="1" placeholder="350000" required>
                    </div>

                    <div class="field">
                        <label for="status">Status Mobil</label>
                        <select id="status" name="status" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="tidak tersedia">Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="gambar">Foto Mobil</label>
                        <input id="gambar" name="gambar" type="file"
                               accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>

                <div class="actions">
                    <a class="button button-light" href="lihat_data_mobil.php">Batal</a>
                    <button class="button" type="submit" name="simpan">Simpan Mobil</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        © 2026 RentCar. Sistem Rental Mobil.
    </footer>
</body>
</html>