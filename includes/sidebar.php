<!-- Sidebar Navigasi Admin -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo" aria-hidden="true">LG</div>
    <div class="brand-text">
      <span class="brand-name">LaundryGO</span>
      <span class="brand-sub">Admin Laundry</span>
    </div>
  </div>

  <!-- Biarkan daftar menu navigasi dan link aslinya tetap utuh di bawah sini -->
<?php
/**
 * ============================================================================
 * File        : includes/sidebar.php
 * Fungsi      : Navigasi sidebar responsif dan topbar untuk halaman admin.
 * Pemilik     : Tim Kolaborasi (UI/CSS & Backend PHP)
 * Catatan     : Atur variabel $active_menu sebelum memanggil file ini untuk
 *               menandai menu yang sedang aktif (contoh: 'dashboard', 'tambah_pesanan').
 * ============================================================================
 */

$base_url    = $base_url ?? '..';
$active_menu = $active_menu ?? 'dashboard';
$page_title  = $page_title ?? 'Dashboard';
$nama_admin  = $_SESSION['nama_lengkap'] ?? 'Admin Kasir';
$inisial_admin = strtoupper(substr($nama_admin, 0, 1));
?>
        <!-- Sidebar Navigasi Admin -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo" aria-hidden="true">LG</div>
                <div class="brand-text">
                    <span class="brand-name">LaundryGo</span>
                    <span class="brand-tagline">Kasir &amp; Operasional</span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Menu Utama Admin">
                <p class="nav-label">Menu Utama</p>
                <ul class="nav-list">
                    <li>
                        <a href="dashboard.php"
                           class="nav-link <?= $active_menu === 'dashboard' ? 'is-active' : ''; ?>">
                            <span class="nav-dot" aria-hidden="true"></span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="tambah_pesanan.php"
                           class="nav-link <?= $active_menu === 'tambah_pesanan' ? 'is-active' : ''; ?>">
                            <span class="nav-dot" aria-hidden="true"></span>
                            <span>Tambah Pesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="detail_pesanan.php"
                           class="nav-link <?= $active_menu === 'detail_pesanan' ? 'is-active' : ''; ?>">
                            <span class="nav-dot" aria-hidden="true"></span>
                            <span>Daftar &amp; Detail Pesanan</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <a href="../logout.php" class="nav-link nav-logout">
                    <span class="nav-dot" aria-hidden="true"></span>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Overlay untuk tampilan mobile saat sidebar terbuka -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Area Konten Utama -->
        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <h1 class="topbar-title"><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
                </div>

                <div class="topbar-right">
                    <div class="admin-badge">
                        <span class="admin-avatar" aria-hidden="true"><?= htmlspecialchars($inisial_admin, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="admin-name"><?= htmlspecialchars($nama_admin, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>
            </header>

            <main class="content-area">
