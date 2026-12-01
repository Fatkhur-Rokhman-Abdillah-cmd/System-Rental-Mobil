<?php
session_start();
require_once 'koneksi.php';

$daftarMobil = [];
$error = '';

if (!isset($conn) || !($conn instanceof mysqli)) {
    $error = 'Koneksi database belum tersedia. Pastikan koneksi.php menggunakan variabel $conn.';
} else {
    $hasil = $conn->query(
        "SELECT id_mobil, plat, merk, gambar, status, tahun, harga_per_hari
         FROM mobil
         ORDER BY id_mobil DESC"
    );

    if ($hasil) {
        while ($baris = $hasil->fetch_assoc()) {
            $daftarMobil[] = $baris;
        }
    } else {
        $error = 'Data mobil gagal dimuat: ' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mobil - RentCar</title>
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

    <main class="container">
        <div class="page-heading">
            <div>
                <p class="eyebrow">PENGELOLAAN KENDARAAN</p>
                <h1>Data Mobil</h1>
                <p>Daftar kendaraan yang tersimpan di database.</p>
            </div>

            <a class="button" href="form_mobil.php">+ Tambah Mobil</a>
        </div>

        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert"><?= htmlspecialchars($_GET['pesan']) ?></div>
        <?php endif; ?>

        <section class="panel table-panel">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Plat Nomor</th>
                            <th>Merk</th>
                            <th>Tahun</th>
                            <th>Harga / Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!$daftarMobil): ?>
                            <tr>
                                <td colspan="8" class="empty">Belum ada data mobil.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftarMobil as $i => $mobil): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>
                                        <?php if ($mobil['gambar']): ?>
                                            <img class="car-thumb"
                                                 src="<?= htmlspecialchars($mobil['gambar']) ?>"
                                                 alt="Foto <?= htmlspecialchars($mobil['merk']) ?>">
                                        <?php else: ?>
                                            <span class="no-photo">Tidak ada foto</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($mobil['plat']) ?></td>
                                    <td><?= htmlspecialchars($mobil['merk']) ?></td>
                                    <td><?= htmlspecialchars((string)$mobil['tahun']) ?></td>
                                    <td>
                                        Rp<?= number_format((int)$mobil['harga_per_hari'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <span class="status <?= $mobil['status'] === 'tersedia' ? 'available' : 'unavailable' ?>">
                                            <?= htmlspecialchars(ucfirst($mobil['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="table-actions">
                                        <a class="link-edit"
                                           href="edit_mobil.php?id=<?= (int)$mobil['id_mobil'] ?>">
                                            Edit
                                        </a>
                                        <a class="link-delete"
                                           href="hapus_mobil.php?id=<?= (int)$mobil['id_mobil'] ?>"
                                           onclick="return confirm('Yakin ingin menghapus mobil ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        © 2026 RentCar. Sistem Rental Mobil.
    </footer>
</body>
</html>