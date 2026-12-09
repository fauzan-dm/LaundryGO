<?php
/**
 * ============================================================================
 * File        : pages/detail_pesanan.php
 * Fungsi      : Halaman Daftar & Detail Pesanan (2 Mode):
 *               - Mode A (tanpa ?id=): Menampilkan daftar seluruh pesanan.
 *               - Mode B (dengan ?id=): Menampilkan nota lengkap, cetak nota,
 *                 dan form pembaruan status pesanan.
 * Pemilik     : Tim Backend (PHP) & Struktur HTML Dasar
 * Catatan     : Hanya dapat diakses oleh admin yang sudah login melalui login.php.
 * ============================================================================
 */

<section class="detail-page">
  <div class="detail-header-card">
    <div>
      <span class="detail-kicker">Manajemen Nota &amp; Status Cucian</span>
      <h2 class="detail-title">Daftar &amp; Detail Pesanan</h2>
      <p class="detail-subtitle">
        Lihat seluruh pesanan masuk, buka nota lengkap, cetak struk, atau perbarui status cucian pelanggan.
      </p>
    </div>
    <div class="detail-actions no-print">
      <a href="detail_pesanan.php" class="detail-btn-secondary">Semua Pesanan</a>
      <a href="tambah_pesanan.php" class="detail-btn-primary">+ Pesanan Baru</a>
    </div>
  </div>

  <?php if (empty($_GET['id'])): ?>
    <!-- MODE A: Daftar Seluruh Pesanan -->
    <div class="detail-card">
      <div class="detail-card-top">
        <h3 class="detail-card-title">Daftar Seluruh Pesanan</h3>
        <span class="detail-pill">Mode Daftar</span>
      </div>

      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID / Kode</th>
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
                Hubungkan loop data pesanan dari query database di sini untuk menampilkan daftar pesanan.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <!-- MODE B: Nota Lengkap, Cetak Nota & Form Pembaruan Status -->
    <div class="detail-grid">
      <article class="detail-card nota-card">
        <div class="detail-card-top">
          <div>
            <span class="nota-tag">Nota LaundryGO</span>
            <h3 class="detail-card-title">Rincian Pesanan #<?= htmlspecialchars((string)$_GET['id'], ENT_QUOTES, 'UTF-8'); ?></h3>
          </div>
          <button type="button" onclick="window.print()" class="detail-btn-print no-print">
            Cetak Nota
          </button>
        </div>

        <div class="nota-info-grid">
          <div class="nota-box">
            <span class="nota-label">Pelanggan</span>
            <strong class="nota-value"><?= isset($pesanan['nama_pelanggan']) ? htmlspecialchars((string)$pesanan['nama_pelanggan'], ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
          </div>
          <div class="nota-box">
            <span class="nota-label">Layanan</span>
            <strong class="nota-value"><?= isset($pesanan['jenis_layanan']) ? htmlspecialchars((string)$pesanan['jenis_layanan'], ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
          </div>
          <div class="nota-box">
            <span class="nota-label">Status Saat Ini</span>
            <strong class="nota-value status-badge"><?= isset($pesanan['status']) ? htmlspecialchars((string)$pesanan['status'], ENT_QUOTES, 'UTF-8') : 'Diproses'; ?></strong>
          </div>
          <div class="nota-box">
            <span class="nota-label">Total Tagihan</span>
            <strong class="nota-value nota-total"><?= isset($pesanan['total_harga']) ? htmlspecialchars((string)$pesanan['total_harga'], ENT_QUOTES, 'UTF-8') : 'Rp 0'; ?></strong>
          </div>
        </div>
      </article>

      <aside class="detail-card status-card no-print">
        <div class="detail-card-top">
          <h3 class="detail-card-title">Perbarui Status Pesanan</h3>
          <span class="detail-pill">Admin</span>
        </div>

        <!-- Pertahankan action, method, dan name input sesuai handler backend -->
        <form action="" method="POST" class="status-form">
          <div class="form-group">
            <label for="status_pesanan" class="form-label">Status Cucian</label>
            <select id="status_pesanan" name="status" class="form-control">
              <option value="Antrian">Antrian</option>
              <option value="Sedang Dicuci">Sedang Dicuci</option>
              <option value="Setrika &amp; Lipat">Setrika &amp; Lipat</option>
              <option value="Siap Diambil">Siap Diambil</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>

          <button type="submit" class="detail-btn-primary detail-btn-full">
            Simpan Status Pesanan
          </button>
        </form>
      </aside>
    </div>
  <?php endif; ?>
</section>