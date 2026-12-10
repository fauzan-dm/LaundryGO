<?php
/**
 * ============================================================================
 * File        : pages/layanan.php
 * Fungsi      : Halaman CRUD Master Data Layanan Laundry (Tambah, Tampil,
 *               Edit, dan Hapus dengan validasi riwayat transaksi).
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

// Mengatur judul halaman, menu aktif di sidebar, dan path dasar aset
$page_title  = 'Kelola Layanan';
$active_menu = 'layanan';
$base_url    = '..';

// Daftar satuan yang sah sesuai ENUM di tabel `layanan`
$opsi_satuan = ['Kg', 'Pcs'];

$pesan_sukses = '';
$pesan_error  = '';
$mode_edit    = false;

$form_data = [
    'id_layanan'    => 0,
    'nama_layanan'  => '',
    'satuan'        => 'Kg',
    'harga_standar' => '',
];

// ----------------------------------------------------------------------------
// 1. Proses Form POST (Tambah, Edit, atau Hapus Layanan)
// ----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = trim($_POST['aksi'] ?? '');

    if ($aksi === 'tambah' || $aksi === 'edit') {
        $id_layanan    = (int) ($_POST['id_layanan'] ?? 0);
        $nama_layanan  = trim($_POST['nama_layanan'] ?? '');
        $satuan        = trim($_POST['satuan'] ?? '');
        $harga_input   = trim($_POST['harga_standar'] ?? '');
        $harga_standar = is_numeric($harga_input) ? (int) $harga_input : 0;

        // Simpan kembali isi form agar admin tidak perlu mengetik ulang jika gagal
        $form_data = [
            'id_layanan'    => $id_layanan,
            'nama_layanan'  => $nama_layanan,
            'satuan'        => $satuan,
            'harga_standar' => $harga_input,
        ];
        if ($aksi === 'edit') {
            $mode_edit = true;
        }

        // Validasi input wajib
        if ($nama_layanan === '') {
            $pesan_error = 'Nama layanan wajib diisi.';
        } elseif (!in_array($satuan, $opsi_satuan, true)) {
            $pesan_error = 'Satuan harus dipilih antara Kg atau Pcs.';
        } elseif ($harga_input === '' || !is_numeric($harga_input) || $harga_standar <= 0) {
            $pesan_error = 'Harga standar harus berupa angka lebih dari 0.';
        } elseif ($aksi === 'edit' && $id_layanan <= 0) {
            $pesan_error = 'ID layanan tidak valid untuk diperbarui.';
        } else {
            // Cek apakah nama layanan sudah terdaftar agar tidak ganda
            $sql_cek  = 'SELECT id_layanan FROM layanan WHERE LOWER(nama_layanan) = LOWER(?) AND id_layanan <> ? LIMIT 1';
            $stmt_cek = mysqli_prepare($koneksi, $sql_cek);
            $duplikat = false;

            if ($stmt_cek) {
                $id_pengecualian = ($aksi === 'edit') ? $id_layanan : 0;
                mysqli_stmt_bind_param($stmt_cek, 'si', $nama_layanan, $id_pengecualian);
                mysqli_stmt_execute($stmt_cek);
                $hasil_cek = mysqli_stmt_get_result($stmt_cek);
                $duplikat  = (bool) mysqli_fetch_assoc($hasil_cek);
                mysqli_stmt_close($stmt_cek);
            }

            if ($duplikat) {
                $pesan_error = 'Nama layanan "' . $nama_layanan . '" sudah ada di daftar.';
            } elseif ($aksi === 'tambah') {
                // Query INSERT layanan baru menggunakan prepared statement
                $sql_insert  = 'INSERT INTO layanan (nama_layanan, satuan, harga_standar) VALUES (?, ?, ?)';
                $stmt_insert = mysqli_prepare($koneksi, $sql_insert);

                if ($stmt_insert) {
                    mysqli_stmt_bind_param($stmt_insert, 'ssi', $nama_layanan, $satuan, $harga_standar);
                    if (mysqli_stmt_execute($stmt_insert)) {
                        $pesan_sukses = 'Layanan "' . $nama_layanan . '" berhasil ditambahkan.';
                        $form_data    = [
                            'id_layanan'    => 0,
                            'nama_layanan'  => '',
                            'satuan'        => 'Kg',
                            'harga_standar' => '',
                        ];
                    } else {
                        $pesan_error = 'Gagal menambahkan layanan baru ke database.';
                    }
                    mysqli_stmt_close($stmt_insert);
                } else {
                    $pesan_error = 'Terjadi gangguan sistem saat menyiapkan penambahan layanan.';
                }
            } else {
                // Query UPDATE layanan yang dipilih menggunakan prepared statement
                $sql_update  = 'UPDATE layanan SET nama_layanan = ?, satuan = ?, harga_standar = ? WHERE id_layanan = ?';
                $stmt_update = mysqli_prepare($koneksi, $sql_update);

                if ($stmt_update) {
                    mysqli_stmt_bind_param($stmt_update, 'ssii', $nama_layanan, $satuan, $harga_standar, $id_layanan);
                    if (mysqli_stmt_execute($stmt_update)) {
                        $pesan_sukses = 'Data layanan "' . $nama_layanan . '" berhasil diperbarui.';
                        $mode_edit    = false;
                        $form_data    = [
                            'id_layanan'    => 0,
                            'nama_layanan'  => '',
                            'satuan'        => 'Kg',
                            'harga_standar' => '',
                        ];
                    } else {
                        $pesan_error = 'Gagal memperbarui data layanan.';
                    }
                    mysqli_stmt_close($stmt_update);
                } else {
                    $pesan_error = 'Terjadi gangguan sistem saat menyiapkan pembaruan layanan.';
                }
            }
        }
    } elseif ($aksi === 'hapus') {
        $id_hapus = (int) ($_POST['id_layanan'] ?? 0);

        if ($id_hapus <= 0) {
            $pesan_error = 'ID layanan tidak valid untuk dihapus.';
        } else {
            // Ambil nama layanan terlebih dahulu untuk pengecekan riwayat transaksi
            $sql_cari  = 'SELECT id_layanan, nama_layanan FROM layanan WHERE id_layanan = ? LIMIT 1';
            $stmt_cari = mysqli_prepare($koneksi, $sql_cari);
            $layanan_ditemukan = null;

            if ($stmt_cari) {
                mysqli_stmt_bind_param($stmt_cari, 'i', $id_hapus);
                mysqli_stmt_execute($stmt_cari);
                $res_cari          = mysqli_stmt_get_result($stmt_cari);
                $layanan_ditemukan = mysqli_fetch_assoc($res_cari);
                mysqli_stmt_close($stmt_cari);
            }

            if (!$layanan_ditemukan) {
                $pesan_error = 'Data layanan tidak ditemukan atau sudah dihapus sebelumnya.';
            } else {
                // Cek apakah layanan ini sudah pernah dipakai di tabel `pesanan`
                $sql_pakai  = 'SELECT COUNT(*) AS total_transaksi FROM pesanan WHERE jenis_layanan = ?';
                $stmt_pakai = mysqli_prepare($koneksi, $sql_pakai);
                $jumlah_riwayat = 0;

                if ($stmt_pakai) {
                    mysqli_stmt_bind_param($stmt_pakai, 's', $layanan_ditemukan['nama_layanan']);
                    mysqli_stmt_execute($stmt_pakai);
                    $res_pakai      = mysqli_stmt_get_result($stmt_pakai);
                    $data_pakai     = mysqli_fetch_assoc($res_pakai);
                    $jumlah_riwayat = (int) ($data_pakai['total_transaksi'] ?? 0);
                    mysqli_stmt_close($stmt_pakai);
                }

                if ($jumlah_riwayat > 0) {
                    // Tolak penghapusan secara ramah jika sudah ada riwayat transaksi
                    $pesan_error = 'Layanan "' . $layanan_ditemukan['nama_layanan'] . '" tidak dapat dihapus karena sudah memiliki ' . $jumlah_riwayat . ' riwayat transaksi di pesanan.';
                } else {
                    // Aman untuk dihapus karena belum pernah digunakan pada transaksi mana pun
                    $sql_hapus  = 'DELETE FROM layanan WHERE id_layanan = ?';
                    $stmt_hapus = mysqli_prepare($koneksi, $sql_hapus);

                    if ($stmt_hapus) {
                        mysqli_stmt_bind_param($stmt_hapus, 'i', $id_hapus);
                        if (mysqli_stmt_execute($stmt_hapus)) {
                            $pesan_sukses = 'Layanan "' . $layanan_ditemukan['nama_layanan'] . '" berhasil dihapus.';
                        } else {
                            $pesan_error = 'Gagal menghapus layanan dari database.';
                        }
                        mysqli_stmt_close($stmt_hapus);
                    } else {
                        $pesan_error = 'Terjadi gangguan sistem saat menyiapkan penghapusan layanan.';
                    }
                }
            }
        }
    }
}

// ----------------------------------------------------------------------------
// 2. Mode Edit via URL (?edit=ID) jika bukan hasil submit POST yang sukses
// ----------------------------------------------------------------------------
if (isset($_GET['edit']) && $pesan_sukses === '' && !$mode_edit) {
    $id_edit = (int) $_GET['edit'];
    if ($id_edit > 0) {
        $sql_edit  = 'SELECT id_layanan, nama_layanan, satuan, harga_standar FROM layanan WHERE id_layanan = ? LIMIT 1';
        $stmt_edit = mysqli_prepare($koneksi, $sql_edit);

        if ($stmt_edit) {
            mysqli_stmt_bind_param($stmt_edit, 'i', $id_edit);
            mysqli_stmt_execute($stmt_edit);
            $res_edit  = mysqli_stmt_get_result($stmt_edit);
            $data_edit = mysqli_fetch_assoc($res_edit);
            mysqli_stmt_close($stmt_edit);

            if ($data_edit) {
                $mode_edit = true;
                $form_data = [
                    'id_layanan'    => (int) $data_edit['id_layanan'],
                    'nama_layanan'  => $data_edit['nama_layanan'],
                    'satuan'        => $data_edit['satuan'],
                    'harga_standar' => (string) $data_edit['harga_standar'],
                ];
            } else {
                $pesan_error = 'Data layanan yang akan diedit tidak ditemukan.';
            }
        }
    }
}

// ----------------------------------------------------------------------------
// 3. Query SELECT untuk menampilkan daftar seluruh layanan
// ----------------------------------------------------------------------------
$daftar_layanan = [];
$sql_daftar     = 'SELECT id_layanan, nama_layanan, satuan, harga_standar FROM layanan ORDER BY id_layanan ASC';
$hasil_daftar   = mysqli_query($koneksi, $sql_daftar);

if ($hasil_daftar) {
    while ($row = mysqli_fetch_assoc($hasil_daftar)) {
        $daftar_layanan[] = $row;
    }
}

// Memanggil kerangka layout bagian atas dan sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<section class="dashboard-page" id="layananPage">
  <!-- Banner Header Halaman -->
  <div class="dash-banner">
    <div class="dash-banner-text">
      <span class="dash-kicker">Master Data Tarif</span>
      <h2 class="dash-heading">Kelola Layanan Laundry</h2>
      <p class="dash-desc">
        Tambah layanan baru, sesuaikan tarif standar, atau hapus layanan yang belum memiliki riwayat transaksi.
      </p>
    </div>
    <div class="dash-actions">
      <a href="dashboard.php" class="detail-btn-secondary">Kembali ke Dashboard</a>
    </div>
  </div>

  <!-- Pesan Sukses atau Peringatan -->
  <?php if ($pesan_sukses !== '') : ?>
    <div class="auth-note" role="status">
      <?= htmlspecialchars($pesan_sukses, ENT_QUOTES, 'UTF-8'); ?>
    </div>
  <?php endif; ?>

  <?php if ($pesan_error !== '') : ?>
    <div class="auth-note" role="alert">
      <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8'); ?>
    </div>
  <?php endif; ?>

  <!-- Grid 2 Kolom: Daftar Layanan (Kiri) & Form Tambah/Edit (Kanan) -->
  <div class="detail-grid">
    <!-- Tabel Daftar Layanan -->
    <div class="dash-card">
      <div class="dash-card-header">
        <h3 class="dash-card-title">Daftar Layanan &amp; Tarif Standar</h3>
        <span class="dash-card-badge"><?= count($daftar_layanan); ?> Layanan</span>
      </div>

      <div class="table-responsive">
        <table class="data-table" id="tabelLayanan">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Layanan</th>
              <th>Satuan</th>
              <th>Harga Standar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($daftar_layanan) > 0) : ?>
              <?php foreach ($daftar_layanan as $index => $layanan) : ?>
                <tr>
                  <td><?= $index + 1; ?></td>
                  <td><?= htmlspecialchars($layanan['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <span class="feature-tag"><?= htmlspecialchars($layanan['satuan'], ENT_QUOTES, 'UTF-8'); ?></span>
                  </td>
                  <td>Rp <?= number_format((int) $layanan['harga_standar'], 0, ',', '.'); ?></td>
                  <td>
                    <div class="detail-actions">
                      <a href="layanan.php?edit=<?= (int) $layanan['id_layanan']; ?>" class="detail-btn-secondary">
                        Edit
                      </a>
                      <form
                        action="layanan.php"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus layanan ini?');"
                      >
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id_layanan" value="<?= (int) $layanan['id_layanan']; ?>">
                        <button type="submit" class="detail-btn-secondary">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else : ?>
              <tr>
                <td colspan="5" class="table-empty">Belum ada data layanan</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Form Tambah / Edit Layanan -->
    <aside class="order-card" id="formLayananCard">
      <div class="order-card-head">
        <h3 class="order-card-title"><?= $mode_edit ? 'Edit Layanan' : 'Tambah Layanan Baru'; ?></h3>
        <span class="order-pill"><?= $mode_edit ? 'Mode Edit' : 'Baru'; ?></span>
      </div>

      <form action="layanan.php" method="POST" class="order-form" id="formLayanan">
        <input type="hidden" name="aksi" value="<?= $mode_edit ? 'edit' : 'tambah'; ?>">
        <?php if ($mode_edit) : ?>
          <input type="hidden" name="id_layanan" value="<?= (int) $form_data['id_layanan']; ?>">
        <?php endif; ?>

        <div class="form-group">
          <label for="nama_layanan" class="form-label">Nama Layanan</label>
          <input
            type="text"
            id="nama_layanan"
            name="nama_layanan"
            class="form-control"
            placeholder="Contoh: Cuci Bedcover"
            value="<?= htmlspecialchars($form_data['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="satuan" class="form-label">Satuan</label>
          <select id="satuan" name="satuan" class="form-control" required>
            <?php foreach ($opsi_satuan as $satuan_opsi) : ?>
              <option value="<?= htmlspecialchars($satuan_opsi, ENT_QUOTES, 'UTF-8'); ?>" <?= $form_data['satuan'] === $satuan_opsi ? 'selected' : ''; ?>>
                <?= htmlspecialchars($satuan_opsi, ENT_QUOTES, 'UTF-8'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="harga_standar" class="form-label">Harga Standar (Rp)</label>
          <input
            type="number"
            id="harga_standar"
            name="harga_standar"
            class="form-control"
            min="0"
            step="100"
            placeholder="Contoh: 12000"
            value="<?= htmlspecialchars($form_data['harga_standar'], ENT_QUOTES, 'UTF-8'); ?>"
            required
          >
        </div>

        <div class="order-submit-row">
          <button type="submit" class="order-btn-primary">
            <?= $mode_edit ? 'Simpan Perubahan' : 'Tambah Layanan'; ?>
          </button>
          <?php if ($mode_edit) : ?>
            <a href="layanan.php" class="order-btn-secondary">Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </aside>
  </div>
</section>

<?php
// Memanggil kerangka layout bagian bawah
require_once '../includes/footer.php';
?>
