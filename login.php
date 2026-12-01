<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - RentCar</title>
    <link rel="stylesheet" href="style-admin.css">
</head>

<body class="login-page">
    <main class="login-card">
        <a class="brand login-brand" href="index.php">Rent<span>Car.</span></a>

        <p class="eyebrow">SELAMAT DATANG KEMBALI</p>
        <h1>Login Akun</h1>
        <p class="muted">Masuk untuk melanjutkan ke sistem RentCar.</p>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert"><?= htmlspecialchars($_GET['pesan']) ?></div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email"
                       autocomplete="username" required
                       placeholder="nama@email.com">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password"
                       autocomplete="current-password" required
                       placeholder="Masukkan password">
            </div>

            <button class="button full" type="submit" name="login">Login</button>
        </form>

        <p class="login-foot">Belum memiliki akun? Hubungi admin.</p>
        <a class="back-link" href="index.php">← Kembali ke beranda</a>
    </main>
</body>
</html>