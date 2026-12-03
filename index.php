<?php
/**
 * ============================================================================
 * File        : index.php
 * Fungsi      : Halaman awal aplikasi berupa form Login khusus Admin LaundryGo.
 * Pemilik     : Tim Kolaborasi (UI/CSS untuk tampilan, Backend PHP untuk proses login)
 * Catatan     : Logika autentikasi PHP (session & verifikasi password_verify)
 *               dapat ditambahkan pada bagian atas file ini di tahap berikutnya.
 * ============================================================================
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin &mdash; LaundryGo</title>

    <!-- Stylesheet Utama LaundryGo -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card" aria-labelledby="loginTitle">
            <!-- Header Brand Login -->
            <div class="auth-header">
                <div class="brand-logo brand-logo-lg" aria-hidden="true">LG</div>
                <h1 class="auth-title" id="loginTitle">LaundryGo</h1>
                <p class="auth-subtitle">Silakan masuk untuk mengelola transaksi kasir laundry.</p>
            </div>

            <!-- Form Login Admin (Siap disambungkan ke logika PHP) -->
            <form action="" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username admin"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>

            <div class="auth-footer">
                <p>&copy; <?= date('Y'); ?> LaundryGo &bull; Panel Kasir Admin</p>
            </div>
        </section>
    </main>

    <!-- Script Utama LaundryGo -->
    <script src="assets/js/script.js"></script>
</body>
</html>
