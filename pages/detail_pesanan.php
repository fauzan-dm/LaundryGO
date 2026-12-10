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
$id_pesanan   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mode_detail  = ($id_pesanan > 0);
$page_title   = $mode_detail ? 'Detail & Nota Pesanan' : 'Daftar & Detail Pesanan';

$pesan_sukses = '';
$pesan_error  = '';
$detail_order = null;
$daftar_order = [];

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

    // Proses koreksi berat aktual & diskon saat form penyesuaian dikirim (Method POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'koreksi_biaya') {
        $berat_input  = str_replace(',', '.', trim($_POST['berat_jumlah'] ?? ''));
        $diskon_input = trim($_POST['diskon'] ?? '0');

        $berat_baru  = is_numeric($berat_input) ? (float) $berat_input : 0.0;
        $diskon_baru = is_numeric($diskon_input) ? max(0, (int) $diskon_input) : -1;

        if ($berat_baru < 0.1) {
            $pesan_error = 'Berat / jumlah aktual minimal harus 0.1.';
        } elseif ($diskon_baru < 0) {
            $pesan_error = 'Nominal diskon tidak boleh kurang dari 0.';
        } else {
            // Ambil harga_standar dari tabel layanan dan biaya_antar_jemput pesanan terkait
            $sql_tarif = "SELECT
                    p.harga_dasar,
                    p.biaya_antar_jemput,
                    l.harga_standar
                FROM pesanan AS p
                LEFT JOIN layanan AS l ON p.jenis_layanan = l.nama_layanan
                WHERE p.id_pesanan = ?
                LIMIT 1";

            $stmt_tarif = mysqli_prepare($koneksi, $sql_tarif);
            $data_tarif = null;

            if ($stmt_tarif) {
                mysqli_stmt_bind_param($stmt_tarif, 'i', $id_pesanan);
                mysqli_stmt_execute($stmt_tarif);
                $res_tarif  = mysqli_stmt_get_result($stmt_tarif);
                $data_tarif = mysqli_fetch_assoc($res_tarif);
                mysqli_stmt_close($stmt_tarif);
            }

            if (!$data_tarif) {
                $pesan_error = 'Data pesanan tidak ditemukan untuk dihitung ulang.';
            } else {
                // Gunakan harga_standar dari tabel layanan (fallback ke harga_dasar pesanan jika layanan tidak ada)
                $harga_satuan       = !empty($data_tarif['harga_standar']) ? (int) $data_tarif['harga_standar'] : (int) $data_tarif['harga_dasar'];
                $biaya_antar_jemput = (int) $data_tarif['biaya_antar_jemput'];

                // Hitung ulang total_harga secara otomatis (minimal Rp 0)
                $total_baru = (int) round(max(0, ($berat_baru * $harga_satuan) + $biaya_antar_jemput - $diskon_baru));

                // Query UPDATE berat_jumlah, diskon, dan total_harga menggunakan prepared statement
                $sql_koreksi  = 'UPDATE pesanan SET berat_jumlah = ?, diskon = ?, total_harga = ? WHERE id_pesanan = ?';
                $stmt_koreksi = mysqli_prepare($koneksi, $sql_koreksi);

                if ($stmt_koreksi) {
                    mysqli_stmt_bind_param($stmt_koreksi, 'diii', $berat_baru, $diskon_baru, $total_baru, $id_pesanan);
                    if (mysqli_stmt_execute($stmt_koreksi)) {
                        $pesan_sukses = 'Berat aktual dan total tagihan berhasil diperbarui (Rp ' . number_format($total_baru, 0, ',', '.') . ').';
                    } else {
                        $pesan_error = 'Gagal menyimpan penyesuaian berat dan diskon.';
                    }
                    mysqli_stmt_close($stmt_koreksi);
                } else {
                    $pesan_error = 'Terjadi gangguan sistem saat menyiapkan pembaruan biaya.';
                }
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

<section class="detail-page" id="orderDetailSection">
  <div class="detail-header-card no-print">
    <div>
      <span class="detail-kicker">Manajemen Nota &amp; Status Cucian</span>
      <h2 class="detail-title"><?= $mode_detail ? 'Detail &amp; Nota Pesanan' : 'Daftar &amp; Detail Pesanan'; ?></h2>
      <p class="detail-subtitle">
        Lihat seluruh pesanan masuk, buka nota lengkap, cetak struk, atau perbarui status cucian pelanggan.
      </p>
    </div>
    <div class="detail-actions">
      <a href="dashboard.php" class="detail-btn-secondary">Kembali ke Dashboard</a>
      <?php if ($mode_detail) : ?>
        <a href="detail_pesanan.php" class="detail-btn-secondary">Semua Pesanan</a>
      <?php endif; ?>
      <a href="tambah_pesanan.php" class="detail-btn-primary">+ Pesanan Baru</a>
      <?php if ($mode_detail && $detail_order) : ?>
        <button type="button" onclick="window.print()" class="detail-btn-print">Cetak Nota</button>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!$mode_detail) : ?>
    <!-- ================================================================== -->
    <!-- MODE A: Tabel Daftar Seluruh Pesanan                               -->
    <!-- ================================================================== -->
    <div class="detail-card" id="ordersListSection">
      <div class="detail-card-top">
        <h3 class="detail-card-title">Daftar Seluruh Pesanan</h3>
        <span class="detail-pill">Mode Daftar</span>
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
                    <a href="detail_pesanan.php?id=<?= (int) $order['id_pesanan']; ?>" class="detail-btn-secondary">
                      Lihat Detail &amp; Nota
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else : ?>
              <tr>
                <td colspan="8" class="table-empty">Belum ada data pesanan</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php else : ?>
    <!-- ================================================================== -->
    <!-- MODE B: Tampilan Detail & Nota 1 Pesanan (?id=...)                 -->
    <!-- ================================================================== -->
    <?php if ($pesan_sukses !== '') : ?>
      <div class="auth-note no-print" role="status">
        <?= htmlspecialchars($pesan_sukses, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <?php if ($pesan_error !== '') : ?>
      <div class="auth-note no-print" role="alert">
        <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <?php if (!$detail_order) : ?>
      <div class="detail-card">
        <p class="table-empty">Data pesanan tidak ditemukan.</p>
        <div class="detail-actions">
          <a href="detail_pesanan.php" class="detail-btn-secondary">Lihat Daftar Pesanan</a>
        </div>
      </div>
    <?php else : ?>
      <?php
      // Memisahkan isi kolom `alamat_jadwal` menjadi alamat dan jadwal jemput agar rapi
      $alamat_tampil     = '-';
      $jadwal_tampil     = '-';
      $raw_alamat_jadwal = trim((string) ($detail_order['alamat_jadwal'] ?? ''));

      if ($raw_alamat_jadwal !== '') {
          $baris_info  = preg_split('/\r\n|\r|\n/', $raw_alamat_jadwal);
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

      // Menghitung ulang subtotal layanan agar sinkron dengan harga layanan dan berat terbaru
      $tarif_satuan     = !empty($detail_order['harga_standar']) ? (int) $detail_order['harga_standar'] : (int) $detail_order['harga_dasar'];
      $subtotal_layanan = (int) round((float) $detail_order['berat_jumlah'] * $tarif_satuan);
      $opsi_antar_teks  = $label_antar_jemput[$detail_order['opsi_antar_jemput']] ?? $detail_order['opsi_antar_jemput'];
      $pembayaran_teks  = $label_pembayaran[$detail_order['metode_pembayaran']] ?? $detail_order['metode_pembayaran'];
      ?>

      <div class="detail-grid">
        <!-- Kartu Nota Lengkap -->
        <article class="detail-card nota-card" id="notaPesanan">
          <div class="detail-card-top">
            <div>
              <span class="nota-tag">Nota LaundryGO</span>
              <h3 class="detail-card-title">Rincian Pesanan <?= htmlspecialchars($detail_order['kode_nota'], ENT_QUOTES, 'UTF-8'); ?></h3>
            </div>
            <button type="button" onclick="window.print()" class="detail-btn-print no-print">
              Cetak Nota
            </button>
          </div>

          <div class="nota-info-grid">
            <div class="nota-box">
              <span class="nota-label">Kode Nota</span>
              <strong class="nota-value"><?= htmlspecialchars($detail_order['kode_nota'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Tanggal Masuk</span>
              <strong class="nota-value"><?= htmlspecialchars(date('d-m-Y', strtotime($detail_order['tanggal_masuk'])), ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Estimasi Selesai</span>
              <strong class="nota-value"><?= htmlspecialchars(date('d-m-Y', strtotime($detail_order['estimasi_selesai'])), ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Status Saat Ini</span>
              <strong class="nota-value status-badge"><?= htmlspecialchars($detail_order['status_pesanan'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Nama Pelanggan</span>
              <strong class="nota-value"><?= htmlspecialchars($detail_order['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">No. HP / WhatsApp</span>
              <strong class="nota-value"><?= htmlspecialchars($detail_order['no_hp'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Alamat</span>
              <strong class="nota-value"><?= htmlspecialchars($alamat_tampil, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Jenis Layanan</span>
              <strong class="nota-value"><?= htmlspecialchars($detail_order['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Berat / Jumlah</span>
              <strong class="nota-value"><?= htmlspecialchars($detail_order['berat_jumlah'] . ' ' . $detail_order['satuan'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Parfum</span>
              <strong class="nota-value"><?= htmlspecialchars($detail_order['jenis_parfum'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Antar-Jemput</span>
              <strong class="nota-value"><?= htmlspecialchars($opsi_antar_teks, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Jadwal Jemput / Antar</span>
              <strong class="nota-value"><?= htmlspecialchars($jadwal_tampil, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Tarif Dasar</span>
              <strong class="nota-value">Rp <?= number_format($tarif_satuan, 0, ',', '.'); ?> / <?= htmlspecialchars($detail_order['satuan'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Subtotal Layanan</span>
              <strong class="nota-value">Rp <?= number_format($subtotal_layanan, 0, ',', '.'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Biaya Antar-Jemput</span>
              <strong class="nota-value">Rp <?= number_format((int) $detail_order['biaya_antar_jemput'], 0, ',', '.'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Diskon</span>
              <strong class="nota-value">- Rp <?= number_format((int) $detail_order['diskon'], 0, ',', '.'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Metode Pembayaran</span>
              <strong class="nota-value"><?= htmlspecialchars($pembayaran_teks, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>

            <div class="nota-box">
              <span class="nota-label">Total Tagihan</span>
              <strong class="nota-value nota-total">Rp <?= number_format((int) $detail_order['total_harga'], 0, ',', '.'); ?></strong>
            </div>
          </div>
        </article>

        <!-- Kolom Kanan: Panel Ubah Status & Panel Koreksi Berat/Diskon -->
        <div class="order-form no-print">
          <!-- Form Ubah Status Pesanan -->
          <aside class="detail-card status-card" id="formUpdateStatusSection">
            <div class="detail-card-top">
              <h3 class="detail-card-title">Perbarui Status Pesanan</h3>
              <span class="detail-pill">Admin</span>
            </div>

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

              <button type="submit" class="detail-btn-primary detail-btn-full">
                Simpan Status Pesanan
              </button>
            </form>
          </aside>

          <!-- Form Koreksi Berat Aktual & Diskon -->
          <aside class="detail-card status-card" id="formKoreksiBiayaSection">
            <div class="detail-card-top">
              <h3 class="detail-card-title">Koreksi Berat Aktual &amp; Diskon</h3>
              <span class="detail-pill">Penyesuaian</span>
            </div>

            <form action="detail_pesanan.php?id=<?= (int) $detail_order['id_pesanan']; ?>" method="POST" class="status-form">
              <input type="hidden" name="aksi" value="koreksi_biaya">

              <div class="form-group">
                <label for="berat_jumlah" class="form-label">
                  Berat / Jumlah Aktual (<?= htmlspecialchars($detail_order['satuan'], ENT_QUOTES, 'UTF-8'); ?>)
                </label>
                <input
                  type="number"
                  id="berat_jumlah"
                  name="berat_jumlah"
                  class="form-control"
                  step="0.1"
                  min="0.1"
                  value="<?= htmlspecialchars((string) ((float) $detail_order['berat_jumlah']), ENT_QUOTES, 'UTF-8'); ?>"
                  required
                >
              </div>

              <div class="form-group">
                <label for="diskon" class="form-label">Diskon (Rp)</label>
                <input
                  type="number"
                  id="diskon"
                  name="diskon"
                  class="form-control"
                  step="100"
                  min="0"
                  value="<?= (int) $detail_order['diskon']; ?>"
                  required
                >
              </div>

              <button type="submit" class="detail-btn-primary detail-btn-full">
                Simpan Penyesuaian
              </button>
            </form>
          </aside>
        </div>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php
// Memanggil kerangka layout bagian bawah
require_once '../includes/footer.php';
?>
