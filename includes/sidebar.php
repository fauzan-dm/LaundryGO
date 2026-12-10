<?php
/**
 * ============================================================================
 * File        : includes/sidebar.php
 * Fungsi      : Navigasi sidebar admin, topbar halaman, dan pembuka area konten utama.
 * Pemilik     : Tim Kolaborasi (UI/CSS & Backend PHP)
 * Catatan     : Atur variabel $active_menu sebelum memanggil file ini untuk
 *               menandai menu yang sedang aktif (contoh: 'dashboard', 'tambah_pesanan').
 * ============================================================================
 */

$base_url    = $base_url ?? '..';
$active_menu = $active_menu ?? 'dashboard';
$page_title  = $page_title ?? 'Dashboard';
$nama_admin  = $_SESSION['nama_lengkap'] ?? 'Admin Toko';
?>
    <!-- Sidebar Navigasi Admin (Kolom Kiri) -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <div class="brand-logo" aria-hidden="true">LG</div>
        <div class="brand-text">
          <span class="brand-name">LaundryGO</span>
          <span class="brand-sub">Admin Laundry</span>
        </div>
      </div>

      <nav class="sidebar-nav" aria-label="Menu Utama Admin">
        <ul>
          <li>
            <a href="dashboard.php" class="<?= $active_menu === 'dashboard' ? 'active' : ''; ?>">
              <span>Dashboard</span>
            </a>
          </li>
          <li>
            <a href="tambah_pesanan.php" class="<?= $active_menu === 'tambah_pesanan' ? 'active' : ''; ?>">
              <span>Tambah Pesanan</span>
            </a>
          </li>
          <li>
            <a href="detail_pesanan.php" class="<?= $active_menu === 'detail_pesanan' ? 'active' : ''; ?>">
              <span>Daftar &amp; Detail Pesanan</span>
            </a>
          </li>
          <li>
            <a href="layanan.php" class="<?= $active_menu === 'layanan' ? 'active' : ''; ?>">
              <span>Kelola Layanan</span>
            </a>
          </li>
          <li>
            <a href="../logout.php">
              <span>Keluar</span>
            </a>
          </li>
        </ul>
      </nav>
    </aside>

    <!-- Area Konten Utama (Kolom Kanan, melebar memenuhi sisa layar) -->
    <div class="main-wrapper">
      <header class="app-topbar">
        <div class="topbar-left">
          <span class="topbar-bubble" aria-hidden="true"></span>
          <div class="topbar-heading">
            <span class="topbar-brand">LaundryGO</span>
            <h1 class="topbar-title"><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
          </div>
        </div>

        <div class="topbar-right">
          <span class="topbar-badge"><?= htmlspecialchars($nama_admin, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      </header>

      <main class="content-area">
