<?php
if (!empty($_GET['q']) && $_GET['q'] === 'info') {
    phpinfo();
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LaundryGO — Layanan Laundry Bersih, Wangi &amp; Terpercaya</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing-body">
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

  <div class="landing-container">
    <!-- Navigasi Atas -->
    <header class="landing-nav">
      <a href="index.php" class="landing-brand">
        <span class="brand-logo" aria-hidden="true">LG</span>
        <span class="landing-brand-text">LaundryGO</span>
      </a>
      <a href="login.php" class="landing-admin-btn">Login Admin</a>
    </header>

    <!-- Bagian Utama (Hero) -->
    <main class="landing-main">
      <section class="landing-hero">
        <span class="landing-badge">Cucian Bersih &bull; Wangi Tahan Lama</span>
        <h1 class="landing-title">Perawatan Cucian Rapi &amp; Tepat Waktu untuk Kebutuhan Harian Anda</h1>
        <p class="landing-desc">
          Selamat datang di <strong>LaundryGO</strong>. Kami menangani cucian kiloan, satuan, hingga setrika rapi dengan proses higienis dan pelayanan yang ramah di outlet kami.
        </p>
        <div class="landing-cta-group">
          <a href="#layanan" class="landing-btn-primary">Lihat Layanan Kami</a>
          <a href="login.php" class="landing-btn-outline">Masuk Admin Toko</a>
        </div>
      </section>

      <!-- Keunggulan / Layanan -->
      <section id="layanan" class="landing-features">
        <article class="feature-card">
          <span class="feature-tag">Kiloan</span>
          <h2 class="feature-title">Cuci Komplit &amp; Setrika</h2>
          <p class="feature-desc">Pakaian harian dicuci bersih, dikeringkan optimal, dan disetrika rapi siap pakai.</p>
        </article>

        <article class="feature-card">
          <span class="feature-tag">Kilat</span>
          <h2 class="feature-title">Proses Terjadwal</h2>
          <p class="feature-desc">Pengerjaan tercatat rapi di sistem kasir sehingga status cucian lebih mudah dipantau.</p>
        </article>

        <article class="feature-card">
          <span class="feature-tag">Higienis</span>
          <h2 class="feature-title">Wangi &amp; Lembut</h2>
          <p class="feature-desc">Menggunakan deterjen dan pewangi pilihan agar serat kain tetap terawat dan segar.</p>
        </article>
      </section>
    </main>

    <!-- Footer Pelanggan -->
    <footer class="landing-footer">
      <p>&copy; <?= date('Y'); ?> <strong>LaundryGO</strong> &mdash; Solusi Bersih &amp; Rapi Setiap Hari.</p>
    </footer>
  </div>
</body>
</html>