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

// Memulai session untuk membaca data login admin
session_start();

// Validasi sesi login: jika belum login, kembalikan ke halaman login admin
if (!isset($_SESSION['id_admin'])) {
    header('Location: ../login.php');
    exit;
}

// Memanggil file koneksi database MySQL
require_once '../config/koneksi.php';

// Mengatur judul halaman, menu aktif sidebar, dan path dasar aset
$page_title  = 'Dashboard Admin';
$active_menu = 'dashboard';
$base_url    = '..';

// ----------------------------------------------------------------------------
// 1. Query SELECT untuk mengambil statistik ringkasan dari tabel `pesanan`
// ----------------------------------------------------------------------------
$total_baru       = 0;
$total_diproses   = 0;
$total_selesai    = 0;
$total_pendapatan = 0;

$sql_statistik = "SELECT
    COALESCE(SUM(CASE WHEN status_pesanan = 'Baru' THEN 1 ELSE 0 END), 0) AS total_baru,
    COALESCE(SUM(CASE WHEN status_pesanan = 'Diproses' THEN 1 ELSE 0 END), 0) AS total_diproses,
    COALESCE(SUM(CASE WHEN status_pesanan = 'Selesai' THEN 1 ELSE 0 END), 0) AS total_selesai,
    COALESCE(SUM(total_harga), 0) AS total_pendapatan
    FROM pesanan";

$hasil_statistik = mysqli_query($koneksi, $sql_statistik);
if ($hasil_statistik) {
    $data_statistik   = mysqli_fetch_assoc($hasil_statistik);
    $total_baru       = (int) ($data_statistik['total_baru'] ?? 0);
    $total_diproses   = (int) ($data_statistik['total_diproses'] ?? 0);
    $total_selesai    = (int) ($data_statistik['total_selesai'] ?? 0);
    $total_pendapatan = (int) ($data_statistik['total_pendapatan'] ?? 0);
}

// ----------------------------------------------------------------------------
// 2. Query SELECT untuk mengambil daftar pesanan terbaru (paling baru di atas)
// ----------------------------------------------------------------------------
$sql_pesanan = "SELECT
    id_pesanan,
    kode_nota,
    nama_pelanggan,
    jenis_layanan,
    berat_jumlah,
    satuan,
    total_harga,
    status_pesanan
    FROM pesanan
    ORDER BY id_pesanan DESC";

$hasil_pesanan = mysqli_query($koneksi, $sql_pesanan);

// Memanggil kerangka layout bagian atas dan sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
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
  <div class="stats-grid" id="dashboardStats">
    <article class="stat-card">
      <span class="stat-label">Pesanan Baru</span>
      <strong class="stat-value"><?= $total_baru; ?></strong>
      <span class="stat-meta">Menunggu diproses</span>
    </article>

    <article class="stat-card">
      <span class="stat-label">Sedang Diproses</span>
      <strong class="stat-value"><?= $total_diproses; ?></strong>
      <span class="stat-meta">Cuci, kering, atau setrika</span>
    </article>

    <article class="stat-card">
      <span class="stat-label">Pesanan Selesai</span>
      <strong class="stat-value"><?= $total_selesai; ?></strong>
      <span class="stat-meta">Siap diambil / selesai</span>
    </article>

    <article class="stat-card stat-card-accent">
      <span class="stat-label">Total Pendapatan</span>
      <strong class="stat-value">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></strong>
      <span class="stat-meta">Akumulasi kas masuk</span>
    </article>
  </div>

  <!-- Tabel Pesanan Terbaru -->
  <div class="dash-card" id="dashboardOrders">
    <div class="dash-card-header">
      <h3 class="dash-card-title">Daftar Pesanan Terbaru</h3>
      <span class="dash-card-badge">Update Real-time</span>
    </div>

    <div class="table-responsive">
      <table class="data-table" id="tabelPesanan">
        <thead>
          <tr>
            <th>Kode Nota</th>
            <th>Nama Pelanggan</th>
            <th>Jenis Laundry</th>
            <th>Berat / Jumlah</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($hasil_pesanan && mysqli_num_rows($hasil_pesanan) > 0) : ?>
            <?php while ($pesanan = mysqli_fetch_assoc($hasil_pesanan)) : ?>
              <tr>
                <td><?= htmlspecialchars($pesanan['kode_nota'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($pesanan['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($pesanan['jenis_layanan'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($pesanan['berat_jumlah'] . ' ' . $pesanan['satuan'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>Rp <?= number_format((int) $pesanan['total_harga'], 0, ',', '.'); ?></td>
                <td>
                  <span class="status-badge status-<?= strtolower(htmlspecialchars($pesanan['status_pesanan'], ENT_QUOTES, 'UTF-8')); ?>">
                    <?= htmlspecialchars($pesanan['status_pesanan'], ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                </td>
                <td>
                  <a href="detail_pesanan.php?id=<?= (int) $pesanan['id_pesanan']; ?>" class="detail-btn-secondary">
                    Detail
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else : ?>
            <tr>
              <td colspan="7" class="table-empty">Belum ada data pesanan</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php
// Memanggil kerangka layout bagian bawah
require_once '../includes/footer.php';
?>
