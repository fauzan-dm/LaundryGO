<?php
/**
 * ============================================================================
 * File        : pages/dashboard.php
 * Fungsi      : Halaman Dashboard Admin untuk melihat ringkasan statistik
 *               pesanan, total pendapatan, dan daftar pesanan terbaru.
 * Pemilik     : Tim Backend (PHP) & Struktur HTML Dasar
 * Catatan     : Hanya dapat diakses oleh admin yang sudah login melalui login.php.
 * ============================================================================
 */

<?php
$page_title  = 'Dashboard Admin';
$active_menu = 'dashboard';
$base_url    = '..';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<section class="dashboard-page">
  <div class="dash-banner">
    <div class="dash-banner-text">
      <span class="dash-kicker">Ringkasan Operasional Outlet</span>
      <h2 class="dash-heading">Selamat Datang di Panel Kasir LaundryGO</h2>
      <p class="dash-desc">Pantau pesanan cucian masuk, status proses, dan pendapatan toko hari ini.</p>
    </div>
    <div class="dash-actions">
      <a href="tambah_pesanan.php" class="dash-btn-primary">+ Tambah Pesanan</a>
    </div>
  </div>

  <!-- Kartu Statistik -->
  <div class="stats-grid">
    <article class="stat-card">
      <span class="stat-label">Total Pesanan</span>
      <strong class="stat-value"><?= isset($total_pesanan) ? htmlspecialchars((string)$total_pesanan, ENT_QUOTES, 'UTF-8') : '0'; ?></strong>
      <span class="stat-meta">Semua transaksi tercatat</span>
    </article>

    <article class="stat-card">
      <span class="stat-label">Sedang Diproses</span>
      <strong class="stat-value"><?= isset($pesanan_proses) ? htmlspecialchars((string)$pesanan_proses, ENT_QUOTES, 'UTF-8') : '0'; ?></strong>
      <span class="stat-meta">Cuci, kering, atau setrika</span>
    </article>

    <article class="stat-card">
      <span class="stat-label">Siap Diambil</span>
      <strong class="stat-value"><?= isset($pesanan_selesai) ? htmlspecialchars((string)$pesanan_selesai, ENT_QUOTES, 'UTF-8') : '0'; ?></strong>
      <span class="stat-meta">Menunggu konfirmasi pelanggan</span>
    </article>

    <article class="stat-card stat-card-accent">
      <span class="stat-label">Total Pendapatan</span>
      <strong class="stat-value"><?= isset($total_pendapatan) ? htmlspecialchars((string)$total_pendapatan, ENT_QUOTES, 'UTF-8') : 'Rp 0'; ?></strong>
      <span class="stat-meta">Akumulasi kas masuk</span>
    </article>
  </div>

  <!-- Tabel Pesanan Terbaru -->
  <div class="dash-card">
    <div class="dash-card-header">
      <h3 class="dash-card-title">Pesanan Terbaru</h3>
      <span class="dash-card-badge">Update Real-time</span>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode / ID</th>
            <th>Pelanggan</th>
            <th>Layanan</th>
            <th>Status</th>
            <th>Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="6" class="table-empty">
              Hubungkan baris data dari query database di bagian bawah file ini untuk menampilkan daftar pesanan.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>