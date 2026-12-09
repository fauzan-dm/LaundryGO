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
// Memulai session untuk memeriksa status login admin
session_start();

// Validasi sesi login: jika belum login, kembalikan ke halaman login admin
if (!isset($_SESSION['id_admin'])) {
    header('Location: ../login.php');
    exit;
}

// Memanggil file koneksi database MySQL
require_once '../config/koneksi.php';

// Mengatur menu aktif di sidebar dan path dasar aset
$active_menu = 'detail_pesanan';
$base_url    = '..';

// Daftar status pesanan yang sah sesuai ENUM di tabel `pesanan`
$daftar_status = ['Baru', 'Diproses', 'Selesai'];

// Pemetaan label tampilan untuk opsi antar-jemput dan metode pembayaran
$label_antar_jemput = [
    'Ambil Sendiri' => 'Datang Sendiri',
    'Jemput Saja'   => 'Jemput Saja',
    'Antar Saja'    => 'Antar Saja',
    'Antar-Jemput'  => 'Jemput & Antar',
];

$label_pembayaran = [
    'Cash'     => 'Tunai',
    'QRIS'     => 'QRIS',
    'Transfer' => 'Transfer',
];

// Mengecek apakah parameter ?id= dikirim di URL
$id_pesanan    = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mode_detail   = ($id_pesanan > 0);
$page_title    = $mode_detail ? 'Detail & Nota Pesanan' : 'Daftar & Detail Pesanan';

$pesan_sukses  = '';
$pesan_error   = '';
$detail_order  = null;
$daftar_order  = [];

// ----------------------------------------------------------------------------
// MODE B: Proses Update Status & Ambil Detail 1 Pesanan (dengan ?id=...)
// ----------------------------------------------------------------------------
if ($mode_detail) {
    // Proses pembaruan status pesanan saat form status dikirim (Method POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status_pesanan'])) {
        $status_baru = trim($_POST['status_pesanan']);

        if (!in_array($status_baru, $daftar_status, true)) {
            $pesan_error = 'Status pesanan yang dipilih tidak valid.';
        } else {
            // Query UPDATE status_pesanan menggunakan prepared statement
            $sql_update = 'UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?';
            $stmt_upd   = mysqli_prepare($koneksi, $sql_update);

            if ($stmt_upd) {
                mysqli_stmt_bind_param($stmt_upd, 'si', $status_baru, $id_pesanan);
                if (mysqli_stmt_execute($stmt_upd)) {
                    $pesan_sukses = 'Status pesanan berhasil diperbarui menjadi "' . $status_baru . '".';
                } else {
                    $pesan_error = 'Gagal memperbarui status pesanan.';
                }
                mysqli_stmt_close($stmt_upd);
            } else {
                $pesan_error = 'Terjadi gangguan sistem saat menyiapkan pembaruan status.';
            }
        }
    }

    // Query SELECT dengan LEFT JOIN ke tabel `layanan` untuk mengambil detail lengkap nota
    $sql_detail = "SELECT
            p.*,
            COALESCE(l.nama_layanan, p.jenis_layanan) AS nama_layanan,
            l.harga_standar
        FROM pesanan AS p
        LEFT JOIN layanan AS l ON p.jenis_layanan = l.nama_layanan
        WHERE p.id_pesanan = ?
        LIMIT 1";

    $stmt_det = mysqli_prepare($koneksi, $sql_detail);
    if ($stmt_det) {
        mysqli_stmt_bind_param($stmt_det, 'i', $id_pesanan);
        mysqli_stmt_execute($stmt_det);
        $hasil_detail = mysqli_stmt_get_result($stmt_det);
        $detail_order = mysqli_fetch_assoc($hasil_detail);
        mysqli_stmt_close($stmt_det);
    }
} else {
    // ------------------------------------------------------------------------
    // MODE A: Ambil Daftar Seluruh Pesanan (tanpa ?id=...)
    // ------------------------------------------------------------------------
    $sql_daftar = "SELECT
            p.id_pesanan,
            p.kode_nota,
            p.tanggal_masuk,
            p.nama_pelanggan,
            COALESCE(l.nama_layanan, p.jenis_layanan) AS nama_layanan,
            p.berat_jumlah,
            p.satuan,
            p.total_harga,
            p.status_pesanan
        FROM pesanan AS p
        LEFT JOIN layanan AS l ON p.jenis_layanan = l.nama_layanan
        ORDER BY p.id_pesanan DESC";

    $hasil_daftar = mysqli_query($koneksi, $sql_daftar);
    if ($hasil_daftar) {
        while ($row = mysqli_fetch_assoc($hasil_daftar)) {
            $daftar_order[] = $row;
        }
    }
}

// Memanggil kerangka layout bagian atas dan sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?php if (!$mode_detail) : ?>
    <!-- ==================================================================== -->
    <!-- MODE A: Tabel Daftar Seluruh Pesanan                                 -->
    <!-- ==================================================================== -->
    <section class="orders-list-section" id="ordersListSection" aria-labelledby="daftarPesananTitle">
        <div class="section-header">
            <h2 class="section-title" id="daftarPesananTitle">Daftar Seluruh Pesanan</h2>
            <a href="tambah_pesanan.php" class="btn btn-primary">+ Tambah Pesanan</a>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="tabelDaftarPesanan">
                <thead>
                    <tr>
                        <th>Kode Nota</th>
                        <th>Tanggal Masuk</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis Layanan</th>
                        <th>Berat/Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftar_order) > 0) : ?>
                        <?php foreach ($daftar_order as $order) : ?>
                            <tr>
                                <td><?= htmlspecialchars($order['kode_nota'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars(date('d-m-Y', strtotime($order['tanggal_masuk'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($order['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($order['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($order['berat_jumlah'] . ' ' . $order['satuan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>Rp <?= number_format((int) $order['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower(htmlspecialchars($order['status_pesanan'], ENT_QUOTES, 'UTF-8')); ?>">
                                        <?= htmlspecialchars($order['status_pesanan'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="detail_pesanan.php?id=<?= (int) $order['id_pesanan']; ?>" class="btn btn-detail">
                                        Lihat Detail &amp; Nota
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr class="empty-row">
                            <td colspan="8">Belum ada data pesanan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

<?php else : ?>
    <!-- ==================================================================== -->
    <!-- MODE B: Tampilan Detail & Nota 1 Pesanan (?id=...)                   -->
    <!-- ==================================================================== -->
    <section class="order-detail-section" id="orderDetailSection" aria-labelledby="detailNotaTitle">
        <div class="section-header no-print">
            <h2 class="section-title" id="detailNotaTitle">Detail &amp; Nota Pesanan</h2>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
                <?php if ($detail_order) : ?>
                    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Nota</button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notifikasi sukses atau error pembaruan status -->
        <?php if ($pesan_sukses !== '') : ?>
            <div class="alert alert-success no-print" role="status">
                <?= htmlspecialchars($pesan_sukses, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($pesan_error !== '') : ?>
            <div class="alert alert-error no-print" role="alert">
                <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if (!$detail_order) : ?>
            <div class="alert alert-error" role="alert">
                Data pesanan tidak ditemukan.
            </div>
            <p><a href="detail_pesanan.php" class="btn btn-secondary">Lihat Daftar Pesanan</a></p>
        <?php else : ?>
            <?php
            // Memisahkan isi kolom `alamat_jadwal` menjadi alamat dan jadwal jemput agar rapi
            $alamat_tampil = '-';
            $jadwal_tampil = '-';
            $raw_alamat_jadwal = trim((string) ($detail_order['alamat_jadwal'] ?? ''));

            if ($raw_alamat_jadwal !== '') {
                $baris_info = preg_split('/\r\n|\r|\n/', $raw_alamat_jadwal);
                $sisa_alamat = [];
                foreach ($baris_info as $baris) {
                    $baris = trim($baris);
                    if (stripos($baris, 'Alamat:') === 0) {
                        $sisa_alamat[] = trim(substr($baris, strlen('Alamat:')));
                    } elseif (stripos($baris, 'Jadwal:') === 0) {
                        $jadwal_tampil = trim(substr($baris, strlen('Jadwal:')));
                    } elseif ($baris !== '') {
                        $sisa_alamat[] = $baris;
                    }
                }
                if (count($sisa_alamat) > 0) {
                    $alamat_tampil = implode(', ', $sisa_alamat);
                }
            }

            // Menghitung ulang subtotal layanan untuk rincian struk
            $subtotal_layanan = (int) round((int) $detail_order['harga_dasar'] * (float) $detail_order['berat_jumlah']);
            $opsi_antar_teks  = $label_antar_jemput[$detail_order['opsi_antar_jemput']] ?? $detail_order['opsi_antar_jemput'];
            $pembayaran_teks  = $label_pembayaran[$detail_order['metode_pembayaran']] ?? $detail_order['metode_pembayaran'];
            ?>

            <!-- Kartu Nota Pesanan -->
            <article class="receipt-card" id="notaPesanan">
                <header class="receipt-header">
                    <div class="receipt-brand">
                        <h3>LaundryGo</h3>
                        <p>Nota Transaksi Laundry</p>
                    </div>
                    <div class="receipt-meta">
                        <p><strong>Kode Nota:</strong> <?= htmlspecialchars($detail_order['kode_nota'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>Tanggal Masuk:</strong> <?= htmlspecialchars(date('d-m-Y', strtotime($detail_order['tanggal_masuk'])), ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>Estimasi Selesai:</strong> <?= htmlspecialchars(date('d-m-Y', strtotime($detail_order['estimasi_selesai'])), ENT_QUOTES, 'UTF-8'); ?></p>
                        <p>
                            <strong>Status Saat Ini:</strong>
                            <span class="status-badge status-<?= strtolower(htmlspecialchars($detail_order['status_pesanan'], ENT_QUOTES, 'UTF-8')); ?>">
                                <?= htmlspecialchars($detail_order['status_pesanan'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </p>
                    </div>
                </header>

                <div class="receipt-grid">
                    <!-- Blok Data Pelanggan -->
                    <section class="receipt-block" aria-labelledby="infoPelangganTitle">
                        <h4 id="infoPelangganTitle">Data Pelanggan</h4>
                        <dl class="detail-list">
                            <dt>Nama Pelanggan</dt>
                            <dd><?= htmlspecialchars($detail_order['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></dd>

                            <dt>No. HP / WhatsApp</dt>
                            <dd><?= htmlspecialchars($detail_order['no_hp'], ENT_QUOTES, 'UTF-8'); ?></dd>

                            <dt>Alamat</dt>
                            <dd><?= htmlspecialchars($alamat_tampil, ENT_QUOTES, 'UTF-8'); ?></dd>
                        </dl>
                    </section>

                    <!-- Blok Rincian Cucian -->
                    <section class="receipt-block" aria-labelledby="infoCucianTitle">
                        <h4 id="infoCucianTitle">Rincian Cucian</h4>
                        <dl class="detail-list">
                            <dt>Jenis Layanan</dt>
                            <dd><?= htmlspecialchars($detail_order['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></dd>

                            <dt>Berat / Jumlah</dt>
                            <dd><?= htmlspecialchars($detail_order['berat_jumlah'] . ' ' . $detail_order['satuan'], ENT_QUOTES, 'UTF-8'); ?></dd>

                            <dt>Parfum</dt>
                            <dd><?= htmlspecialchars($detail_order['jenis_parfum'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        </dl>
                    </section>

                    <!-- Blok Info Antar-Jemput -->
                    <section class="receipt-block" aria-labelledby="infoAntarJemputTitle">
                        <h4 id="infoAntarJemputTitle">Info Antar-Jemput</h4>
                        <dl class="detail-list">
                            <dt>Jenis Antar-Jemput</dt>
                            <dd><?= htmlspecialchars($opsi_antar_teks, ENT_QUOTES, 'UTF-8'); ?></dd>

                            <dt>Jadwal Jemput / Antar</dt>
                            <dd><?= htmlspecialchars($jadwal_tampil, ENT_QUOTES, 'UTF-8'); ?></dd>
                        </dl>
                    </section>

                    <!-- Blok Rincian Biaya -->
                    <section class="receipt-block" aria-labelledby="infoBiayaTitle">
                        <h4 id="infoBiayaTitle">Rincian Biaya</h4>
                        <dl class="detail-list">
                            <dt>Tarif Dasar</dt>
                            <dd>Rp <?= number_format((int) $detail_order['harga_dasar'], 0, ',', '.'); ?> / <?= htmlspecialchars($detail_order['satuan'], ENT_QUOTES, 'UTF-8'); ?></dd>

                            <dt>Subtotal Layanan</dt>
                            <dd>Rp <?= number_format($subtotal_layanan, 0, ',', '.'); ?></dd>

                            <dt>Biaya Antar-Jemput</dt>
                            <dd>Rp <?= number_format((int) $detail_order['biaya_antar_jemput'], 0, ',', '.'); ?></dd>

                            <dt>Diskon</dt>
                            <dd>- Rp <?= number_format((int) $detail_order['diskon'], 0, ',', '.'); ?></dd>

                            <dt>Total Harga</dt>
                            <dd><strong>Rp <?= number_format((int) $detail_order['total_harga'], 0, ',', '.'); ?></strong></dd>

                            <dt>Metode Pembayaran</dt>
                            <dd><?= htmlspecialchars($pembayaran_teks, ENT_QUOTES, 'UTF-8'); ?></dd>
                        </dl>
                    </section>
                </div>
            </article>

            <!-- Form Ubah Status Pesanan (tidak ikut tercetak saat print) -->
            <section class="status-update-card no-print" id="formUpdateStatusSection" aria-labelledby="ubahStatusTitle">
                <h3 id="ubahStatusTitle">Perbarui Status Pesanan</h3>
                <form action="detail_pesanan.php?id=<?= (int) $detail_order['id_pesanan']; ?>" method="POST" class="status-form">
                    <div class="form-group">
                        <label for="status_pesanan" class="form-label">Status Cucian</label>
                        <select id="status_pesanan" name="status_pesanan" class="form-control" required>
                            <?php foreach ($daftar_status as $status_opsi) : ?>
                                <option value="<?= htmlspecialchars($status_opsi, ENT_QUOTES, 'UTF-8'); ?>" <?= $detail_order['status_pesanan'] === $status_opsi ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($status_opsi, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Status</button>
                    </div>
                </form>
            </section>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php
// Memanggil kerangka layout bagian bawah
require_once '../includes/footer.php';
?>
