<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — LaundryGO</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
  <!-- Latar belakang busa/gelembung bergerak -->
  <div class="bubble-field" aria-hidden="true">
    <span class="bubble b1"></span>
    <span class="bubble b2"></span>
    <span class="bubble b3"></span>
    <span class="bubble b4"></span>
    <span class="bubble b5"></span>
    <span class="bubble b6"></span>
    <span class="bubble b7"></span>
    <span class="bubble b8"></span>
  </div>

  <main class="auth-wrapper">
    <section class="auth-card" aria-labelledby="loginTitle">
      <div class="auth-header">
        <div class="auth-top-row">
          <span class="auth-badge">LaundryGO</span>
          <span class="admin-pill">Khusus Admin Toko</span>
        </div>
        <h1 id="loginTitle" class="auth-title">Portal Admin Laundry</h1>
        <p class="auth-subtitle">
          Masuk untuk mengelola pesanan cucian, pelanggan, dan operasional outlet. Akses ini hanya untuk admin toko.
        </p>
      </div>

      <form action="" method="POST" class="auth-form">
        <div class="form-group">
          <label for="username" class="form-label">Username / Email Admin</label>
          <input
            type="text"
            id="username"
            name="username"
            class="form-control"
            placeholder="contoh: admin@laundrygo.id"
            autocomplete="username"
            required
          >
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Password Admin</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Masukkan password admin"
            autocomplete="current-password"
            required
          >
        </div>

        <div class="auth-note">
          Halaman ini khusus pengelola/admin toko. Pelanggan tidak perlu login untuk melihat beranda.
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk ke Panel Admin</button>
      </form>

      <div class="auth-footer">
        <p><a href="index.php">&larr; Kembali ke Beranda Pelanggan</a></p>
      </div>
    </section>
  </main>
</body>
</html>
<?php
/**
 * ============================================================================
 * File        : login.php
 * Fungsi      : Halaman form & proses Login khusus Admin LaundryGo.
 * Pemilik     : Tim Kolaborasi (UI/CSS untuk tampilan, Backend PHP untuk proses login)
 * Catatan     : Menggunakan session PHP dan verifikasi password_verify() terhadap
 *               tabel `admin` di database `db_laundrygo`.
 * ============================================================================
 */

// Memulai atau melanjutkan sesi PHP untuk menyimpan status login admin
session_start();

// Jika admin sudah login sebelumnya, langsung arahkan ke halaman dashboard
if (isset($_SESSION['id_admin'])) {
    header('Location: pages/dashboard.php');
    exit;
}

// Memanggil file koneksi database MySQL
require_once 'config/koneksi.php';

// Menyiapkan variabel pesan error dan nilai awal username
$error_pesan    = '';
$username_input = '';

// Proses validasi saat form login dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    // Pastikan kedua kolom tidak kosong
    if ($username_input === '' || $password_input === '') {
        $error_pesan = 'Username dan password wajib diisi.';
    } else {
        // Query SELECT dengan prepared statement untuk mencari data admin berdasarkan username
        $sql  = 'SELECT id_admin, nama_lengkap, username, password FROM admin WHERE username = ? LIMIT 1';
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $username_input);
            mysqli_stmt_execute($stmt);
            $hasil      = mysqli_stmt_get_result($stmt);
            $data_admin = mysqli_fetch_assoc($hasil);
            mysqli_stmt_close($stmt);

            // Verifikasi apakah user ditemukan dan password cocok dengan hash di database
            if ($data_admin && password_verify($password_input, $data_admin['password'])) {
                // Perbarui ID session untuk keamanan setelah login berhasil
                session_regenerate_id(true);

                // Simpan data identitas admin ke dalam $_SESSION
                $_SESSION['id_admin']     = $data_admin['id_admin'];
                $_SESSION['nama_lengkap'] = $data_admin['nama_lengkap'];

                // Arahkan admin ke halaman dashboard
                header('Location: pages/dashboard.php');
                exit;
            } else {
                $error_pesan = 'Username atau password salah. Silakan coba lagi.';
            }
        } else {
            $error_pesan = 'Terjadi gangguan pada sistem saat memeriksa akun.';
        }
    }
}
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

            <!-- Pesan error sederhana jika login gagal -->
            <?php if ($error_pesan !== '') : ?>
                <div class="alert alert-error" role="alert">
                    <?= htmlspecialchars($error_pesan, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <!-- Form Login Admin -->
            <form action="" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username admin"
                        value="<?= htmlspecialchars($username_input, ENT_QUOTES, 'UTF-8'); ?>"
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
                <p><a href="index.php">&larr; Kembali ke Beranda Pelanggan</a></p>
                <p>&copy; <?= date('Y'); ?> LaundryGo &bull; Panel Kasir Admin</p>
            </div>
        </section>
    </main>

    <!-- Script Utama LaundryGo -->
    <script src="assets/js/script.js"></script>
</body>
</html>
