<?php
/**
 * ============================================================================
 * File        : logout.php
 * Fungsi      : Menghapus seluruh sesi login Admin dan mengarahkan ke halaman login.
 * Pemilik     : Tim Backend (PHP)
 * Catatan     : Dipanggil saat admin menekan tombol "Keluar" di sidebar.
 * ============================================================================
 */

// Memulai session terlebih dahulu agar PHP mengenali sesi aktif yang akan dihapus
session_start();

// Mengosongkan semua variabel di dalam $_SESSION
$_SESSION = [];
session_unset();

// Menghapus sesi dari server secara permanen
session_destroy();

// Mengarahkan kembali ke halaman login utama
header('Location: index.php');
exit;
