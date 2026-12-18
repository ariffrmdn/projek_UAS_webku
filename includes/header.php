<?php
require_once __DIR__ . "/auth.php";
$judul_halaman = $judul_halaman ?? "WEBKU";
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul_halaman) ?> · WEBKU</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
    <a class="brand" href="<?= BASE_URL ?>/dashboard.php"><span class="brand-mark">W</span><span>WEBKU<small>RUANG KERJAMU</small></span></a>
    <p class="nav-label">MENU UTAMA</p>
    <nav>
        <a href="<?= BASE_URL ?>/dashboard.php">◫ <span>Dashboard</span></a>
        <a href="<?= BASE_URL ?>/tasks/index.php">☷ <span>Daftar Tugas</span></a>
        <a href="<?= BASE_URL ?>/categories/index.php">▦ <span>Kategori</span></a>
        <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
        <a href="<?= BASE_URL ?>/admin/users.php">♙ <span>Kelola Pengguna</span></a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-bottom">
        <div class="user-mini"><span class="avatar"><?= h(strtoupper(substr($_SESSION["nama"] ?? "U", 0, 1))) ?></span><div><strong><?= h($_SESSION["nama"] ?? "Pengguna") ?></strong><small><?= h(ucfirst($_SESSION["role"] ?? "user")) ?></small></div></div>
        <a class="logout" href="<?= BASE_URL ?>/logout.php">↗ Keluar akun</a>
    </div>
</aside>
<main class="main-content">
<header class="topbar"><span>Ruang produktif pribadi</span><span class="date-label"><?= date("d M Y") ?></span></header>
<?php tampil_flash(); ?>
