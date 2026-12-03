<?php
/**
 * ============================================================================
 * File        : includes/footer.php
 * Fungsi      : Kerangka bagian bawah halaman admin (footer, JS, & penutup tag HTML).
 * Pemilik     : Tim Kolaborasi (UI/CSS & Backend PHP)
 * Catatan     : Sertakan file ini di paling bawah setiap halaman di folder pages/.
 * ============================================================================
 */

$base_url = $base_url ?? '..';
?>
            </main><!-- /.content-area -->

            <footer class="app-footer">
                <p>&copy; <?= date('Y'); ?> <strong>LaundryGo</strong> &mdash; Sistem Manajemen Kasir Laundry</p>
            </footer>
        </div><!-- /.main-wrapper -->
    </div><!-- /.app-layout -->

    <!-- Script Utama LaundryGo -->
    <script src="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8'); ?>/assets/js/script.js"></script>
</body>
</html>
