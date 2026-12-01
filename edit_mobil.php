<?php
session_start();
require_once 'koneksi.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    exit('Koneksi database belum tersedia. Periksa file koneksi.php dan pastikan variabel koneksi bernama $conn.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('ID mobil tidak valid.');
}

$stmt = $conn->prepare(
    "SELECT id_mobil, plat, merk, gambar, status, tahun, harga_per_hari
     FROM mobil
     WHERE id_mobil = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$mobil = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$mobil) {
    exit('Data mobil tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mobil - RentCar</title>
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
                <h1>Edit Mobil</h1>
                <p>Perbarui informasi kendaraan yang dipilih.</p>
            </div>
        </div>

        <section class="panel">
            <form action="proses_update.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_mobil"
                       value="<?= (int)$mobil['id_mobil'] ?>">

                <div class="form-grid">
                    <div class="field">
                        <label for="plat">Nomor Polisi</label>
                        <input id="plat" name="plat" maxlength="10" required
                               value="<?= htmlspecialchars($mobil['plat']) ?>">
                    </div>

                    <div class="field">
                        <label for="merk">Merk / Tipe Mobil</label>
                        <input id="merk" name="merk" maxlength="20" required
                               value="<?= htmlspecialchars($mobil['merk']) ?>">
                    </div>

                    <div class="field">
                        <label for="tahun">Tahun</label>
                        <input id="tahun" name="tahun" type="number" min="1980"
                               max="2100" required value="<?= (int)$mobil['tahun'] ?>">
                    </div>

                    <div class="field">
                        <label for="harga_per_hari">Harga per Hari (Rp)</label>
                        <input id="harga_per_hari" name="harga_per_hari" type="number"
                               min="1" required
                               value="<?= (int)$mobil['harga_per_hari'] ?>">
                    </div>

                    <div class="field">
                        <label for="status">Status Mobil</label>
                        <select id="status" name="status">
                            <option value="tersedia"
                                    <?= $mobil['status'] === 'tersedia' ? 'selected' : '' ?>>
                                Tersedia
                            </option>
                            <option value="tidak tersedia"
                                    <?= $mobil['status'] === 'tidak tersedia' ? 'selected' : '' ?>>
                                Tidak Tersedia
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="gambar">Ganti Foto Mobil (opsional)</label>
                        <input id="gambar" name="gambar" type="file"
                               accept=".jpg,.jpeg,.png,.webp">

                        <?php if (!empty($mobil['gambar'])): ?>
                            <small>
                                Foto saat ini:
                                <?= htmlspecialchars($mobil['gambar']) ?>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="actions">
                    <a class="button button-light" href="lihat_data_mobil.php">Batal</a>
                    <button class="button" type="submit" name="update">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        © 2026 RentCar. Sistem Rental Mobil.
    </footer>
</body>
</html>