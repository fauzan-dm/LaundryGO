<?php
/**
 * ============================================================================
 * File        : config/koneksi.php
 * Fungsi      : Mengatur koneksi ke database MySQL lokal (Laragon) menggunakan mysqli.
 * Pemilik     : Tim Backend (PHP)
 * Catatan     : Sertakan file ini di halaman yang membutuhkan akses database
 *               dengan require_once (sesuaikan path relatifnya).
 * ============================================================================
 */

// Konfigurasi koneksi database default Laragon
$host     = 'localhost';
$username = 'root';
$password = '';
$database = 'db_laundrygo';

// Membuat koneksi menggunakan mysqli
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Mengatur karakter encoding agar mendukung teks dengan baik
mysqli_set_charset($koneksi, 'utf8mb4');
