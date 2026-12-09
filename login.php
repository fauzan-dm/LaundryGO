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