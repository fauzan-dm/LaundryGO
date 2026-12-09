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
// Mengatur judul halaman, menu aktif di sidebar, dan path dasar aset
$page_title  = 'Tambah Pesanan';
$active_menu = 'tambah_pesanan';
$base_url    = '..';

// ----------------------------------------------------------------------------
// 1. Mengambil daftar layanan dari tabel `layanan` (Query SELECT)
// ----------------------------------------------------------------------------
$daftar_layanan = [];
$layanan_by_id  = [];

$sql_layanan   = 'SELECT id_layanan, nama_layanan, satuan, harga_standar FROM layanan ORDER BY id_layanan ASC';
$hasil_layanan = mysqli_query($koneksi, $sql_layanan);

if ($hasil_layanan) {
    while ($row = mysqli_fetch_assoc($hasil_layanan)) {
        $daftar_layanan[] = $row;
        $layanan_by_id[(int) $row['id_layanan']] = $row;
    }
}

// Daftar opsi parfum yang tersedia
$opsi_parfum = ['Lavender', 'Ocean Fresh', 'Sakura', 'Tanpa Parfum'];

// Daftar opsi antar-jemput: key sesuai ENUM database, label & biaya untuk tampilan/hitungan
$opsi_antar_jemput = [
    'Ambil Sendiri' => ['label' => 'Datang Sendiri', 'biaya' => 0],
    'Jemput Saja'   => ['label' => 'Jemput Saja',    'biaya' => 5000],
    'Antar Saja'    => ['label' => 'Antar Saja',     'biaya' => 5000],
    'Antar-Jemput'  => ['label' => 'Jemput & Antar', 'biaya' => 8000],
];

// Daftar metode pembayaran: key sesuai ENUM database, label sesuai tampilan kasir
$opsi_pembayaran = [
    'Cash'     => 'Tunai',
    'QRIS'     => 'QRIS',
    'Transfer' => 'Transfer',
];

// Nilai awal form agar tetap terisi jika terjadi error validasi
$error_pesan = '';
$form_data   = [
    'nama_pelanggan'     => '',
    'no_hp'              => '',
    'alamat'             => '',
    'id_layanan'         => '',
    'harga_dasar'        => '',
    'berat_jumlah'       => '',
    'parfum'             => 'Lavender',
    'jenis_antar_jemput' => 'Ambil Sendiri',
    'jadwal_jemput'      => '',
    'diskon'             => '0',
    'metode_pembayaran'  => 'Cash',
];

// ----------------------------------------------------------------------------
// 2. Proses Simpan Pesanan saat form dikirim (Method POST)
// ----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil dan merapikan seluruh input dari form
    $form_data['nama_pelanggan']     = trim($_POST['nama_pelanggan'] ?? '');
    $form_data['no_hp']              = trim($_POST['no_hp'] ?? '');
    $form_data['alamat']             = trim($_POST['alamat'] ?? '');
    $form_data['id_layanan']         = (string) ($_POST['id_layanan'] ?? '');
    $form_data['harga_dasar']        = trim($_POST['harga_dasar'] ?? '');
    $form_data['berat_jumlah']       = str_replace(',', '.', trim($_POST['berat_jumlah'] ?? ''));
    $form_data['parfum']             = trim($_POST['parfum'] ?? 'Lavender');
    $form_data['jenis_antar_jemput'] = trim($_POST['jenis_antar_jemput'] ?? 'Ambil Sendiri');
    $form_data['jadwal_jemput']      = trim($_POST['jadwal_jemput'] ?? '');
    $form_data['diskon']             = trim($_POST['diskon'] ?? '0');
    $form_data['metode_pembayaran']  = trim($_POST['metode_pembayaran'] ?? 'Cash');

    $id_layanan_terpilih = (int) $form_data['id_layanan'];
    $berat_jumlah        = (float) $form_data['berat_jumlah'];
    $diskon              = max(0, (int) $form_data['diskon']);

    // Validasi input wajib sebelum disimpan ke database
    if ($form_data['nama_pelanggan'] === '' || $form_data['no_hp'] === '') {
        $error_pesan = 'Nama pelanggan dan nomor HP wajib diisi.';
    } elseif (!isset($layanan_by_id[$id_layanan_terpilih])) {
        $error_pesan = 'Silakan pilih jenis layanan laundry yang valid.';
    } elseif ($berat_jumlah <= 0) {
        $error_pesan = 'Berat atau jumlah cucian harus lebih besar dari 0.';
    } elseif (!in_array($form_data['parfum'], $opsi_parfum, true)) {
        $error_pesan = 'Pilihan parfum tidak valid.';
    } elseif (!isset($opsi_antar_jemput[$form_data['jenis_antar_jemput']])) {
        $error_pesan = 'Opsi antar-jemput tidak valid.';
    } elseif (!isset($opsi_pembayaran[$form_data['metode_pembayaran']])) {
        $error_pesan = 'Metode pembayaran tidak valid.';
    } else {
        // Ambil detail layanan standar dari tabel `layanan`
        $data_layanan  = $layanan_by_id[$id_layanan_terpilih];
        $jenis_layanan = $data_layanan['nama_layanan'];
        $satuan        = $data_layanan['satuan'];

        // Logika Tarif Hybrid: gunakan harga input manual jika diisi, atau tarif standar jika kosong
        if ($form_data['harga_dasar'] !== '' && is_numeric($form_data['harga_dasar'])) {
            $harga_dasar = max(0, (int) $form_data['harga_dasar']);
        } else {
            $harga_dasar = (int) $data_layanan['harga_standar'];
        }

        // Hitung biaya layanan, biaya antar-jemput, dan total akhir (minimal Rp 0)
        $subtotal_layanan   = (int) round($harga_dasar * $berat_jumlah);
        $biaya_antar_jemput = (int) $opsi_antar_jemput[$form_data['jenis_antar_jemput']]['biaya'];
        $total_harga        = max(0, ($subtotal_layanan + $biaya_antar_jemput) - $diskon);

        // Buat kode nota unik otomatis (contoh: LG-20261205-4821, maksimal 20 karakter)
        $kode_nota = 'LG-' . date('Ymd') . '-' . random_int(1000, 9999);

        // Gabungkan alamat dan jadwal jemput/antar ke kolom `alamat_jadwal`
        $bagian_alamat_jadwal = [];
        if ($form_data['alamat'] !== '') {
            $bagian_alamat_jadwal[] = 'Alamat: ' . $form_data['alamat'];
        }
        if ($form_data['jadwal_jemput'] !== '') {
            $timestamp_jadwal = strtotime($form_data['jadwal_jemput']);
            $jadwal_rapi      = $timestamp_jadwal ? date('d-m-Y H:i', $timestamp_jadwal) : $form_data['jadwal_jemput'];
            $bagian_alamat_jadwal[] = 'Jadwal: ' . $jadwal_rapi;
        }
        $alamat_jadwal = implode("\n", $bagian_alamat_jadwal);

        // Tetapkan tanggal masuk hari ini, estimasi selesai (+2 hari), dan status awal 'Baru'
        $tanggal_masuk    = date('Y-m-d');
        $estimasi_selesai = date('Y-m-d', strtotime('+2 days'));
        $status_pesanan   = 'Baru';

        // Query INSERT menggunakan prepared statement untuk menyimpan transaksi pesanan
        $sql_insert = "INSERT INTO pesanan (
                kode_nota,
                nama_pelanggan,
                no_hp,
                jenis_layanan,
                satuan,
                berat_jumlah,
                jenis_parfum,
                opsi_antar_jemput,
                alamat_jadwal,
                harga_dasar,
                biaya_antar_jemput,
                diskon,
                total_harga,
                metode_pembayaran,
                tanggal_masuk,
                estimasi_selesai,
                status_pesanan
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql_insert);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'sssssdsssiiiissss',
                $kode_nota,
                $form_data['nama_pelanggan'],
                $form_data['no_hp'],
                $jenis_layanan,
                $satuan,
                $berat_jumlah,
                $form_data['parfum'],
                $form_data['jenis_antar_jemput'],
                $alamat_jadwal,
                $harga_dasar,
                $biaya_antar_jemput,
                $diskon,
                $total_harga,
                $form_data['metode_pembayaran'],
                $tanggal_masuk,
                $estimasi_selesai,
                $status_pesanan
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                // Jika berhasil tersimpan, arahkan kembali ke halaman dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                $error_pesan = 'Gagal menyimpan pesanan ke database: ' . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $error_pesan = 'Terjadi kesalahan sistem saat menyiapkan penyimpanan pesanan.';
        }
    }
}

// Memanggil kerangka layout bagian atas dan sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Bagian Form Tambah Pesanan -->
<section class="order-form-section" id="orderFormSection" aria-labelledby="formPesananTitle">
    <div class="section-header">
        <h2 class="section-title" id="formPesananTitle">Input Pesanan Laundry Baru</h2>
        <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    <!-- Pesan error validasi jika ada data yang kurang tepat -->
    <?php if ($error_pesan !== '') : ?>
        <div class="alert alert-error" role="alert">
            <?= htmlspecialchars($error_pesan, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="order-form" id="formTambahPesanan">
        <!-- Kelompok 1: Data Pelanggan -->
        <fieldset class="form-section">
            <legend class="form-section-title">1. Data Pelanggan</legend>

            <div class="form-group">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama_pelanggan"
                    name="nama_pelanggan"
                    class="form-control"
                    placeholder="Contoh: Budi Santoso"
                    value="<?= htmlspecialchars($form_data['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    class="form-control"
                    placeholder="Contoh: 081234567890"
                    value="<?= htmlspecialchars($form_data['no_hp'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="alamat" class="form-label">Alamat Pelanggan</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    class="form-control"
                    rows="3"
                    placeholder="Masukkan alamat lengkap (opsional jika ambil sendiri)"
                ><?= htmlspecialchars($form_data['alamat'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </fieldset>

        <!-- Kelompok 2: Detail Cucian (Tarif Hybrid Semi-Otomatis) -->
        <fieldset class="form-section">
            <legend class="form-section-title">2. Detail Cucian &amp; Tarif Hybrid</legend>

            <div class="form-group">
                <label for="id_layanan" class="form-label">Jenis Layanan</label>
                <select id="id_layanan" name="id_layanan" class="form-control" required>
                    <option value="">-- Pilih Jenis Layanan --</option>
                    <?php foreach ($daftar_layanan as $layanan) : ?>
                        <?php $selected = ((string) $layanan['id_layanan'] === $form_data['id_layanan']) ? 'selected' : ''; ?>
                        <option
                            value="<?= (int) $layanan['id_layanan']; ?>"
                            data-harga="<?= (int) $layanan['harga_standar']; ?>"
                            data-satuan="<?= htmlspecialchars($layanan['satuan'], ENT_QUOTES, 'UTF-8'); ?>"
                            <?= $selected; ?>
                        >
                            <?= htmlspecialchars($layanan['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?>
                            (Rp <?= number_format((int) $layanan['harga_standar'], 0, ',', '.'); ?> / <?= htmlspecialchars($layanan['satuan'], ENT_QUOTES, 'UTF-8'); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="harga_dasar" class="form-label">
                    Harga Dasar per <span id="labelSatuanHarga">Satuan</span> (Rp)
                </label>
                <input
                    type="number"
                    id="harga_dasar"
                    name="harga_dasar"
                    class="form-control"
                    min="0"
                    step="100"
                    placeholder="Terisi otomatis saat memilih layanan (bisa diubah manual)"
                    value="<?= htmlspecialchars($form_data['harga_dasar'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="berat_jumlah" class="form-label">
                    Berat / Jumlah (<span id="labelSatuanBerat">Kg / Pcs</span>)
                </label>
                <input
                    type="number"
                    id="berat_jumlah"
                    name="berat_jumlah"
                    class="form-control"
                    min="0.1"
                    step="0.01"
                    placeholder="Contoh: 2.5"
                    value="<?= htmlspecialchars($form_data['berat_jumlah'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="parfum" class="form-label">Pilihan Parfum</label>
                <select id="parfum" name="parfum" class="form-control" required>
                    <?php foreach ($opsi_parfum as $parfum) : ?>
                        <option value="<?= htmlspecialchars($parfum, ENT_QUOTES, 'UTF-8'); ?>" <?= $form_data['parfum'] === $parfum ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($parfum, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </fieldset>

        <!-- Kelompok 3: Opsi Antar-Jemput & Jadwal -->
        <fieldset class="form-section">
            <legend class="form-section-title">3. Opsi Antar-Jemput &amp; Jadwal</legend>

            <div class="form-group">
                <label for="jenis_antar_jemput" class="form-label">Jenis Antar-Jemput</label>
                <select id="jenis_antar_jemput" name="jenis_antar_jemput" class="form-control" required>
                    <?php foreach ($opsi_antar_jemput as $kode => $detail) : ?>
                        <option
                            value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8'); ?>"
                            data-biaya="<?= (int) $detail['biaya']; ?>"
                            <?= $form_data['jenis_antar_jemput'] === $kode ? 'selected' : ''; ?>
                        >
                            <?= htmlspecialchars($detail['label'], ENT_QUOTES, 'UTF-8'); ?>
                            (Rp <?= number_format((int) $detail['biaya'], 0, ',', '.'); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jadwal_jemput" class="form-label">Jadwal Jemput / Antar</label>
                <input
                    type="datetime-local"
                    id="jadwal_jemput"
                    name="jadwal_jemput"
                    class="form-control"
                    value="<?= htmlspecialchars($form_data['jadwal_jemput'], ENT_QUOTES, 'UTF-8'); ?>"
                >
            </div>
        </fieldset>

        <!-- Kelompok 4: Pembayaran, Diskon & Ringkasan Estimasi -->
        <fieldset class="form-section">
            <legend class="form-section-title">4. Pembayaran &amp; Diskon</legend>

            <div class="form-group">
                <label for="diskon" class="form-label">Diskon (Rp)</label>
                <input
                    type="number"
                    id="diskon"
                    name="diskon"
                    class="form-control"
                    min="0"
                    step="500"
                    value="<?= htmlspecialchars($form_data['diskon'], ENT_QUOTES, 'UTF-8'); ?>"
                >
            </div>

            <div class="form-group">
                <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="form-control" required>
                    <?php foreach ($opsi_pembayaran as $kode => $label) : ?>
                        <option value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8'); ?>" <?= $form_data['metode_pembayaran'] === $kode ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Ringkasan estimasi biaya sebelum tombol simpan ditekan -->
            <div class="price-summary" id="ringkasanHarga">
                <p>Subtotal Layanan: <strong id="previewSubtotal">Rp 0</strong></p>
                <p>Biaya Antar-Jemput: <strong id="previewAntarJemput">Rp 0</strong></p>
                <p>Diskon: <strong id="previewDiskon">Rp 0</strong></p>
                <p>Estimasi Total Harga: <strong id="previewTotal">Rp 0</strong></p>
            </div>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
        </div>
    </form>
</section>

<?php
// Memanggil kerangka layout bagian bawah
require_once '../includes/footer.php';
?>
