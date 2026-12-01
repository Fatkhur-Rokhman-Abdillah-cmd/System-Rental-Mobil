<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Metode permintaan tidak diizinkan.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: lihat_data_mobil.php?pesan=' . urlencode('ID mobil tidak valid.'));
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    exit('Koneksi database belum tersedia. Pastikan koneksi.php menyediakan variabel $conn.');
}

// Gunakan prepared statement agar nilai ID aman dari SQL injection.
$stmt = $conn->prepare("DELETE FROM mobil WHERE id_mobil = ?");

if (!$stmt) {
    exit('Query penghapusan gagal disiapkan.');
}

$stmt->bind_param("i", $id);
$stmt->execute();
$terhapus = $stmt->affected_rows;
$stmt->close();

if ($terhapus > 0) {
    header('Location: lihat_data_mobil.php?pesan=' . urlencode('Data mobil berhasil dihapus.'));
} else {
    header('Location: lihat_data_mobil.php?pesan=' . urlencode('Data mobil tidak ditemukan atau tidak dapat dihapus.'));
}
exit;
?>