<?php
/**
 * ============================================================================
 * File        : includes/header.php
 * Fungsi      : Kerangka bagian atas halaman admin (tag <head>, CSS, & pembuka layout).
 * Pemilik     : Tim Kolaborasi (UI/CSS & Backend PHP)
 * Catatan     : Sebelum include file ini di folder pages/, Anda bisa mengatur:
 *               $page_title = 'Judul Halaman';
 *               $base_url   = '..'; // path relatif menuju root proyek
 * ============================================================================
 */

$page_title = $page_title ?? 'LaundryGO - Manajemen Kasir Laundry';
$base_url   = $base_url ?? '..';
$clean_base = rtrim($base_url, '/') . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

  <!-- Stylesheet Utama LaundryGO -->
  <link rel="stylesheet" href="<?= htmlspecialchars($clean_base, ENT_QUOTES, 'UTF-8'); ?>assets/css/style.css">
</head>
<body class="admin-body">
  <!-- Pembungkus utama layout admin: Sidebar (kiri) + Main Wrapper (kanan) -->
  <div class="app-layout">
