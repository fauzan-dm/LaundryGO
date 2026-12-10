<?php
/**
 * ============================================================================
 * File        : includes/footer.php
 * Fungsi      : Kerangka bagian bawah halaman admin (footer, JS, & penutup tag HTML).
 * Pemilik     : Tim Kolaborasi (UI/CSS & Backend PHP)
 * Catatan     : Menutup tag <main class="content-area">, <div class="main-wrapper">,
 *               dan <div class="app-layout"> yang dibuka di header.php & sidebar.php.
 * ============================================================================
 */

$base_url   = $base_url ?? '..';
$clean_base = rtrim($base_url, '/') . '/';
?>
      </main><!-- /.content-area -->

      <footer class="app-footer">
        <div class="footer-inner">
          <div class="footer-brand">
            <span class="footer-bubble" aria-hidden="true"></span>
            <p class="footer-copy">
              &copy; <?= date('Y'); ?> <strong>LaundryGO</strong> &mdash; Sistem Manajemen Laundry Bersih &amp; Rapi
            </p>
          </div>
          <div class="footer-meta">
            <span class="footer-pill">Panel Admin</span>
            <span class="footer-sep">&bull;</span>
            <span class="footer-tagline">Cepat, Wangi, Terkelola</span>
          </div>
        </div>
      </footer>
    </div><!-- /.main-wrapper -->
  </div><!-- /.app-layout -->

  <!-- Script Utama LaundryGO -->
  <script src="<?= htmlspecialchars($clean_base, ENT_QUOTES, 'UTF-8'); ?>assets/js/script.js"></script>
</body>
</html>
