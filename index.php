<?php
if (!empty($_GET['q']) && $_GET['q'] === 'info') {
    phpinfo();
    exit;
/**
 * ============================================================================
 * File        : index.php
 * Fungsi      : Halaman depan publik LaundryGo (tanpa login) berisi daftar
 *               layanan & tarif, form pemesanan mandiri pelanggan, dan pelacakan
 *               status pesanan berdasarkan kode nota.
 * Pemilik     : Tim Kolaborasi (Backend PHP untuk logika data, UI/CSS untuk desain)
 * Catatan     : Pelanggan dapat memesan langsung dari halaman ini; admin masuk
 *               melalui tombol "Login Admin" menuju login.php.
 * ============================================================================
 */

// Memanggil file koneksi database MySQL
require_once 'config/koneksi.php';

// ----------------------------------------------------------------------------
// 1. Mengambil daftar layanan & tarif dari tabel `layanan` (Query SELECT)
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

// Opsi standar parfum, antar-jemput, dan pembayaran (sesuai ENUM database)
$opsi_parfum = ['Lavender', 'Ocean Fresh', 'Sakura', 'Tanpa Parfum'];

$opsi_antar_jemput = [
    'Ambil Sendiri' => ['label' => 'Datang Sendiri', 'biaya' => 0],
    'Jemput Saja'   => ['label' => 'Jemput Saja',    'biaya' => 5000],
    'Antar Saja'    => ['label' => 'Antar Saja',     'biaya' => 5000],
    'Antar-Jemput'  => ['label' => 'Jemput & Antar', 'biaya' => 8000],
];

$opsi_pembayaran = [
    'Cash'     => 'Tunai',
    'QRIS'     => 'QRIS',
    'Transfer' => 'Transfer',
];

// Variabel status form pemesanan mandiri
$error_pesan        = '';
$nota_berhasil      = '';
$total_nota_sukses  = 0;

$form_data = [
    'nama_pelanggan'     => '',
    'no_hp'              => '',
    'alamat'             => '',
    'id_layanan'         => '',
    'berat_jumlah'       => '',
    'parfum'             => 'Lavender',
    'jenis_antar_jemput' => 'Ambil Sendiri',
    'jadwal_jemput'      => '',
    'metode_pembayaran'  => 'Cash',
];

// ----------------------------------------------------------------------------
// 2. Proses Pemesanan Mandiri Pelanggan (Method POST)
// ----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data['nama_pelanggan']     = trim($_POST['nama_pelanggan'] ?? '');
    $form_data['no_hp']              = trim($_POST['no_hp'] ?? '');
    $form_data['alamat']             = trim($_POST['alamat'] ?? '');
    $form_data['id_layanan']         = (string) ($_POST['id_layanan'] ?? '');
    $form_data['berat_jumlah']       = str_replace(',', '.', trim($_POST['berat_jumlah'] ?? ''));
    $form_data['parfum']             = trim($_POST['parfum'] ?? 'Lavender');
    $form_data['jenis_antar_jemput'] = trim($_POST['jenis_antar_jemput'] ?? 'Ambil Sendiri');
    $form_data['jadwal_jemput']      = trim($_POST['jadwal_jemput'] ?? '');
    $form_data['metode_pembayaran']  = trim($_POST['metode_pembayaran'] ?? 'Cash');

    $id_layanan_terpilih = (int) $form_data['id_layanan'];
    $berat_jumlah        = (float) $form_data['berat_jumlah'];

    // Validasi input pelanggan sebelum disimpan ke database
    if ($form_data['nama_pelanggan'] === '' || $form_data['no_hp'] === '') {
        $error_pesan = 'Nama lengkap dan nomor WhatsApp wajib diisi.';
    } elseif ($form_data['jenis_antar_jemput'] !== 'Ambil Sendiri' && $form_data['alamat'] === '') {
        $error_pesan = 'Alamat penjemputan/pengantaran wajib diisi untuk layanan kurir.';
    } elseif (!isset($layanan_by_id[$id_layanan_terpilih])) {
        $error_pesan = 'Silakan pilih layanan laundry yang tersedia.';
    } elseif ($berat_jumlah <= 0) {
        $error_pesan = 'Estimasi berat atau jumlah cucian harus lebih besar dari 0.';
    } elseif (!in_array($form_data['parfum'], $opsi_parfum, true)) {
        $error_pesan = 'Pilihan parfum tidak valid.';
    } elseif (!isset($opsi_antar_jemput[$form_data['jenis_antar_jemput']])) {
        $error_pesan = 'Opsi antar-jemput tidak valid.';
    } elseif (!isset($opsi_pembayaran[$form_data['metode_pembayaran']])) {
        $error_pesan = 'Metode pembayaran tidak valid.';
    } else {
        $data_layanan  = $layanan_by_id[$id_layanan_terpilih];
        $jenis_layanan = $data_layanan['nama_layanan'];
        $satuan        = $data_layanan['satuan'];
        $harga_dasar   = (int) $data_layanan['harga_standar'];

        // Hitung estimasi biaya (diskon otomatis 0 untuk pemesanan mandiri)
        $subtotal_layanan   = (int) round($harga_dasar * $berat_jumlah);
        $biaya_antar_jemput = (int) $opsi_antar_jemput[$form_data['jenis_antar_jemput']]['biaya'];
        $diskon             = 0;
        $total_harga        = max(0, ($subtotal_layanan + $biaya_antar_jemput) - $diskon);

        // Buat kode nota unik otomatis (contoh: LG-20261205-4821)
        $kode_nota = 'LG-' . date('Ymd') . '-' . random_int(1000, 9999);

        // Gabungkan alamat dan jadwal jemput ke dalam kolom `alamat_jadwal`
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

        $tanggal_masuk    = date('Y-m-d');
        $estimasi_selesai = date('Y-m-d', strtotime('+2 days'));
        $status_pesanan   = 'Baru';

        // Query INSERT menggunakan prepared statement untuk menyimpan order mandiri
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
                $nota_berhasil     = $kode_nota;
                $total_nota_sukses = $total_harga;

                // Kosongkan kembali form setelah berhasil disimpan
                $form_data = [
                    'nama_pelanggan'     => '',
                    'no_hp'              => '',
                    'alamat'             => '',
                    'id_layanan'         => '',
                    'berat_jumlah'       => '',
                    'parfum'             => 'Lavender',
                    'jenis_antar_jemput' => 'Ambil Sendiri',
                    'jadwal_jemput'      => '',
                    'metode_pembayaran'  => 'Cash',
                ];
            } else {
                $error_pesan = 'Maaf, pesanan gagal dikirim. Silakan coba beberapa saat lagi.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $error_pesan = 'Terjadi gangguan sistem saat memproses pesanan.';
        }
    }
}

// ----------------------------------------------------------------------------
// 3. Proses Cek Status Pesanan Pelanggan (Method GET)
// ----------------------------------------------------------------------------
$kode_cari       = trim($_GET['kode_nota'] ?? '');
$sudah_mencari   = isset($_GET['kode_nota']);
$hasil_lacak     = null;

if ($sudah_mencari && $kode_cari !== '') {
    // Query SELECT menggunakan prepared statement untuk melacak status berdasarkan kode_nota
    $sql_lacak = "SELECT
            kode_nota,
            nama_pelanggan,
            jenis_layanan,
            berat_jumlah,
            satuan,
            total_harga,
            metode_pembayaran,
            tanggal_masuk,
            estimasi_selesai,
            status_pesanan
        FROM pesanan
        WHERE kode_nota = ?
        LIMIT 1";

    $stmt_lacak = mysqli_prepare($koneksi, $sql_lacak);
    if ($stmt_lacak) {
        mysqli_stmt_bind_param($stmt_lacak, 's', $kode_cari);
        mysqli_stmt_execute($stmt_lacak);
        $res_lacak   = mysqli_stmt_get_result($stmt_lacak);
        $hasil_lacak = mysqli_fetch_assoc($res_lacak);
        mysqli_stmt_close($stmt_lacak);
    }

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryGo &mdash; Pesan Laundry &amp; Lacak Status Cucian</title>

    <!-- Stylesheet Utama LaundryGo -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="public-body">
    <!-- Navigasi Atas (Navbar Publik) -->
    <header class="public-navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="navbar-brand">
                <span class="brand-logo" aria-hidden="true">LG</span>
                <span class="brand-name">LaundryGo</span>
            </a>

            <nav class="navbar-menu" aria-label="Navigasi Utama">
                <a href="#layanan" class="navbar-link">Layanan &amp; Tarif</a>
                <a href="#pesan" class="navbar-link">Pesan Sekarang</a>
                <a href="#lacak" class="navbar-link">Cek Status</a>
                <a href="login.php" class="btn btn-secondary">Login Admin</a>
            </nav>
        </div>
    </header>

    <main class="public-main">
        <!-- Bagian Sambutan / Hero -->
        <section class="hero-section" aria-labelledby="heroTitle">
            <div class="container hero-content">
                <h1 class="hero-title" id="heroTitle">Cuci Bersih, Rapi, &amp; Wangi Tanpa Ribet</h1>
                <p class="hero-subtitle">
                    Pesan layanan laundry kiloan maupun satuan secara online, pilih jadwal jemput-antar, dan pantau status cucian Anda kapan saja.
                </p>
                <div class="hero-actions">
                    <a href="#pesan" class="btn btn-primary">Pesan Sekarang</a>
                    <a href="#lacak" class="btn btn-secondary">Lacak Cucian</a>
                </div>
            </div>
        </section>

        <!-- Bagian 1: Daftar Layanan & Tarif dari Database -->
        <section class="public-section" id="layanan" aria-labelledby="layananHeading">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title" id="layananHeading">Layanan &amp; Tarif Standar</h2>
                    <p class="section-subtitle">Daftar tarif resmi LaundryGo per kilogram maupun satuan.</p>
                </div>

                <?php if (count($daftar_layanan) > 0) : ?>
                    <div class="services-grid">
                        <?php foreach ($daftar_layanan as $layanan) : ?>
                            <article class="service-card">
                                <h3 class="service-name"><?= htmlspecialchars($layanan['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="service-price">
                                    Rp <?= number_format((int) $layanan['harga_standar'], 0, ',', '.'); ?>
                                    <span class="service-unit">/ <?= htmlspecialchars($layanan['satuan'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p>Daftar layanan belum tersedia saat ini.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Bagian 2: Form Pemesanan Mandiri Pelanggan (Method POST) -->
        <section class="public-section" id="pesan" aria-labelledby="pesanHeading">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title" id="pesanHeading">Form Pemesanan Mandiri</h2>
                    <p class="section-subtitle">Isi data berikut untuk memesan laundry atau penjemputan cucian.</p>
                </div>

                <!-- Notifikasi Kode Nota saat pesanan mandiri berhasil dikirim -->
                <?php if ($nota_berhasil !== '') : ?>
                    <div class="alert alert-success nota-success-box" role="status">
                        <h3>Pesanan Berhasil Dikirim!</h3>
                        <p>Simpan kode nota berikut untuk melacak status cucian Anda:</p>
                        <p class="nota-code-highlight"><strong><?= htmlspecialchars($nota_berhasil, ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <p>Estimasi Total Tagihan: <strong>Rp <?= number_format($total_nota_sukses, 0, ',', '.'); ?></strong></p>
                        <p>
                            <a href="index.php?kode_nota=<?= urlencode($nota_berhasil); ?>#lacak" class="btn btn-secondary">
                                Lacak Pesanan Ini Sekarang
                            </a>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Pesan error jika validasi form gagal -->
                <?php if ($error_pesan !== '') : ?>
                    <div class="alert alert-error" role="alert">
                        <?= htmlspecialchars($error_pesan, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="index.php#pesan" method="POST" class="order-form" id="formPesanMandiri">
                    <fieldset class="form-section">
                        <legend class="form-section-title">Data Pelanggan</legend>

                        <div class="form-group">
                            <label for="nama_pelanggan" class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                id="nama_pelanggan"
                                name="nama_pelanggan"
                                class="form-control"
                                placeholder="Masukkan nama Anda"
                                value="<?= htmlspecialchars($form_data['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="no_hp" class="form-label">Nomor WhatsApp / HP</label>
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
                            <label for="alamat" class="form-label">Alamat Penjemputan / Pengantaran</label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat lengkap (wajib diisi jika memilih layanan jemput atau antar)"
                            ><?= htmlspecialchars($form_data['alamat'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend class="form-section-title">Detail Cucian &amp; Layanan</legend>

                        <div class="form-group">
                            <label for="id_layanan" class="form-label">Pilih Layanan</label>
                            <select id="id_layanan" name="id_layanan" class="form-control" required>
                                <option value="">-- Pilih Layanan Laundry --</option>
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
                            <label for="berat_jumlah" class="form-label">
                                Estimasi Berat / Jumlah (<span id="labelSatuanBerat">Kg / Pcs</span>)
                            </label>
                            <input
                                type="number"
                                id="berat_jumlah"
                                name="berat_jumlah"
                                class="form-control"
                                min="0.1"
                                step="0.01"
                                placeholder="Contoh: 3 atau 2.5"
                                value="<?= htmlspecialchars($form_data['berat_jumlah'], ENT_QUOTES, 'UTF-8'); ?>"
                                required
                            >
                            <small class="form-hint">
                                Keterangan: Khusus layanan kiloan, berat akhir akan ditimbang ulang secara akurat oleh kurir saat menjemput cucian.
                            </small>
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

                    <fieldset class="form-section">
                        <legend class="form-section-title">Antar-Jemput &amp; Pembayaran</legend>

                        <div class="form-group">
                            <label for="jenis_antar_jemput" class="form-label">Opsi Antar-Jemput</label>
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
                            <label for="jadwal_jemput" class="form-label">Jadwal Penjemputan / Pengantaran</label>
                            <input
                                type="datetime-local"
                                id="jadwal_jemput"
                                name="jadwal_jemput"
                                class="form-control"
                                value="<?= htmlspecialchars($form_data['jadwal_jemput'], ENT_QUOTES, 'UTF-8'); ?>"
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

                        <!-- Pratinjau estimasi biaya otomatis -->
                        <div class="price-summary" id="ringkasanHargaPublik">
                            <p>Estimasi Biaya Layanan: <strong id="previewSubtotal">Rp 0</strong></p>
                            <p>Biaya Antar-Jemput: <strong id="previewAntarJemput">Rp 0</strong></p>
                            <p>Estimasi Total Tagihan: <strong id="previewTotal">Rp 0</strong></p>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Bagian 3: Cek Status Pesanan (Method GET) -->
        <section class="public-section" id="lacak" aria-labelledby="lacakHeading">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title" id="lacakHeading">Cek Status Pesanan</h2>
                    <p class="section-subtitle">Masukkan kode nota Anda untuk memantau proses cucian secara langsung.</p>
                </div>

                <form action="index.php#lacak" method="GET" class="track-form" id="formLacakPesanan">
                    <div class="form-group">
                        <label for="kode_nota" class="form-label">Kode Nota</label>
                        <input
                            type="text"
                            id="kode_nota"
                            name="kode_nota"
                            class="form-control"
                            placeholder="Contoh: LG-20261205-4821"
                            value="<?= htmlspecialchars($kode_cari, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-primary">Lacak Pesanan</button>
                </form>

                <?php if ($sudah_mencari) : ?>
                    <?php if ($kode_cari === '') : ?>
                        <div class="alert alert-error" role="alert">
                            Silakan masukkan kode nota terlebih dahulu.
                        </div>
                    <?php elseif ($hasil_lacak) : ?>
                        <article class="track-result-card" id="hasilLacakPesanan">
                            <h3>Hasil Pelacakan Pesanan</h3>
                            <dl class="detail-list">
                                <dt>Kode Nota</dt>
                                <dd><?= htmlspecialchars($hasil_lacak['kode_nota'], ENT_QUOTES, 'UTF-8'); ?></dd>

                                <dt>Nama Pelanggan</dt>
                                <dd><?= htmlspecialchars($hasil_lacak['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></dd>

                                <dt>Jenis Layanan</dt>
                                <dd>
                                    <?= htmlspecialchars($hasil_lacak['jenis_layanan'], ENT_QUOTES, 'UTF-8'); ?>
                                    (<?= htmlspecialchars($hasil_lacak['berat_jumlah'] . ' ' . $hasil_lacak['satuan'], ENT_QUOTES, 'UTF-8'); ?>)
                                </dd>

                                <dt>Status Cucian Saat Ini</dt>
                                <dd>
                                    <span class="status-badge status-<?= strtolower(htmlspecialchars($hasil_lacak['status_pesanan'], ENT_QUOTES, 'UTF-8')); ?>">
                                        <?= htmlspecialchars($hasil_lacak['status_pesanan'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </dd>

                                <dt>Estimasi Selesai</dt>
                                <dd><?= htmlspecialchars(date('d-m-Y', strtotime($hasil_lacak['estimasi_selesai'])), ENT_QUOTES, 'UTF-8'); ?></dd>

                                <dt>Total Tagihan</dt>
                                <dd><strong>Rp <?= number_format((int) $hasil_lacak['total_harga'], 0, ',', '.'); ?></strong></dd>
                            </dl>
                        </article>
                    <?php else : ?>
                        <div class="alert alert-error" role="alert">
                            Pesanan dengan kode nota <strong><?= htmlspecialchars($kode_cari, ENT_QUOTES, 'UTF-8'); ?></strong> tidak ditemukan. Periksa kembali kode nota Anda.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="app-footer">
        <p>&copy; <?= date('Y'); ?> <strong>LaundryGo</strong> &mdash; Layanan Laundry Bersih &amp; Terpercaya</p>
    </footer>

    <!-- Script Utama LaundryGo -->
    <script src="assets/js/script.js"></script>
</body>
</html>
