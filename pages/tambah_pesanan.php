<?php
/**
 * ============================================================================
 * File        : pages/tambah_pesanan.php
 * Fungsi      : Halaman input transaksi pesanan laundry baru dengan sistem
 *               tarif hybrid semi-otomatis dan penyimpanan ke tabel `pesanan`.
 * Pemilik     : Tim Backend (PHP) & Struktur HTML Dasar
 * Catatan     : Hanya bisa diakses admin yang sudah login. Harga dasar diisi
 *               otomatis dari tabel `layanan`, namun tetap dapat diedit manual.
 * ============================================================================
 */

// Memulai session untuk memeriksa status login admin
session_start();

// Validasi sesi login: jika belum login, arahkan kembali ke halaman login admin
if (!isset($_SESSION['id_admin'])) {
    header('Location: ../login.php');
    exit;
}

// Memanggil file koneksi database MySQL
require_once '../config/koneksi.php';

<section class="order-form-page">
  <div class="order-banner">
    <div>
      <span class="order-kicker">Transaksi Kasir Baru</span>
      <h2 class="order-title">Tambah Pesanan Laundry</h2>
      <p class="order-subtitle">
        Pilih layanan agar harga dasar terisi otomatis, lalu sesuaikan berat/jumlah atau harga bila perlu sebelum disimpan.
      </p>
    </div>
    <div class="order-actions">
      <a href="dashboard.php" class="order-btn-secondary">Kembali ke Dashboard</a>
    </div>
  </div>

  <div class="order-layout-grid">
    <!-- Kolom Kiri: Form Input Pesanan -->
    <div class="order-card">
      <div class="order-card-head">
        <h3 class="order-card-title">Data Transaksi Cucian</h3>
        <span class="order-pill">Tarif Semi-Otomatis</span>
      </div>

      <!-- Pertahankan action, method, dan atribut name sesuai handler PHP backend -->
      <form action="" method="POST" class="order-form">
        <div class="order-row-2">
          <div class="form-group">
            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
            <input
              type="text"
              id="nama_pelanggan"
              name="nama_pelanggan"
              class="form-control"
              placeholder="Contoh: Rina Sari"
              required
            >
          </div>

          <div class="form-group">
            <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
            <input
              type="text"
              id="no_hp"
              name="no_hp"
              class="form-control"
              placeholder="Contoh: 081234567890"
            >
          </div>
        </div>

        <div class="order-row-2">
          <div class="form-group">
            <label for="id_layanan" class="form-label">Jenis Layanan</label>
            <select id="id_layanan" name="id_layanan" class="form-control" required>
              <option value="">-- Pilih Layanan --</option>
              <!-- Loop data dari tabel 'layanan' di sini jika sudah tersedia -->
            </select>
          </div>

          <div class="form-group">
            <label for="berat_jumlah" class="form-label">Berat (kg) / Jumlah</label>
            <input
              type="number"
              step="0.1"
              min="0.1"
              id="berat_jumlah"
              name="berat_jumlah"
              class="form-control"
              placeholder="Contoh: 3.5"
              required
            >
          </div>
        </div>

        <div class="order-row-2">
          <div class="form-group">
            <label for="harga_satuan" class="form-label">Harga Dasar (Bisa Diedit Manual)</label>
            <input
              type="number"
              min="0"
              id="harga_satuan"
              name="harga_satuan"
              class="form-control"
              placeholder="Otomatis dari layanan"
              required
            >
          </div>

          <div class="form-group">
            <label for="total_harga" class="form-label">Total Bayar</label>
            <input
              type="number"
              min="0"
              id="total_harga"
              name="total_harga"
              class="form-control order-total-input"
              placeholder="0"
              required
            >
          </div>
        </div>

        <div class="form-group">
          <label for="catatan" class="form-label">Catatan Cucian (Opsional)</label>
          <textarea
            id="catatan"
            name="catatan"
            rows="3"
            class="form-control order-textarea"
            placeholder="Contoh: Pisahkan pakaian putih, pewangi lavender..."
          ></textarea>
        </div>

        <div class="order-submit-row">
          <button type="submit" class="order-btn-primary">Simpan Pesanan</button>
          <button type="reset" class="order-btn-secondary">Reset Form</button>
        </div>
      </form>
    </div>

    <!-- Kolom Kanan: Panduan Singkat Kasir -->
    <aside class="order-side-card">
      <div class="order-card-head">
        <h3 class="order-card-title">Panduan Kasir</h3>
        <span class="order-pill">LaundryGO</span>
      </div>
      <ul class="order-tips">
        <li>Pilih layanan terlebih dahulu agar harga dasar terisi otomatis dari daftar layanan.</li>
        <li>Harga dasar tetap dapat diubah manual bila ada penyesuaian promo atau kondisi cucian khusus.</li>
        <li>Pastikan nama pelanggan dan total bayar sudah sesuai sebelum menekan <strong>Simpan Pesanan</strong>.</li>
      </ul>
    </aside>
  </div>
</section>