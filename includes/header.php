<?php
/**
 * File        : includes/header.php
 * Fungsi      : Kerangka bagian atas halaman admin (tag <head>, CSS, & pembuka layout).
 * Pemilik     : Tim Kolaborasi (UI/CSS & Backend PHP)
 * Catatan     : Sebelum include file ini di folder pages/, Anda bisa mengatur:
 *               $page_title = 'Judul Halaman';
 *               $base_url   = '..'; // path relatif menuju root proyek
 */

$page_title = $page_title ?? 'LaundryGo - Manajemen Kasir Laundry';
$base_url   = $base_url ?? '..';
$clean_base = rtrim($base_url, '/') . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

  <!-- Stylesheet Utama LaundryGo -->
  <link rel="stylesheet" href="<?= htmlspecialchars($clean_base, ENT_QUOTES, 'UTF-8'); ?>assets/css/style.css">
</head>
<body class="admin-body">
  <div class="app-layout">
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
          <span class="topbar-badge">Khusus Admin Toko</span>
        </div>
      </header>

      <main class="content-area">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Stylesheet Utama LaundryGo -->
    <link rel="stylesheet" href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8'); ?>/assets/css/style.css">
</head>
<body class="admin-body">
    <!-- Pembungkus utama layout admin (Sidebar + Konten) -->
    <div class="app-layout">
