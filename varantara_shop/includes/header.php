<?php
// Pembuka halaman. Set $judul dan (untuk halaman admin) $admin_area = true sebelum memanggil file ini.
$pageTitle = e((string) ($judul ?? 'Beranda'));
$isAdminNav = !empty($admin_area) && !empty($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $pageTitle ?> | Varantara Shop</title>
  <link rel="stylesheet" href="<?= e(BASE) ?>/assets/css/style.css">
</head>
<body>
  <header class="nav">
    <a class="logo" href="<?= e(BASE) ?>/index.php">Varantara</a>

    <button
      class="burger"
      id="burger"
      type="button"
      aria-label="Buka menu"
      aria-controls="menu"
      aria-expanded="false"
    >
      Menu
    </button>

    <nav id="menu" aria-label="Navigasi utama">
      <?php if ($isAdminNav): ?>
        <a href="<?= e(BASE) ?>/admin/dashboard.php">Dashboard</a>
        <a href="<?= e(BASE) ?>/admin/produk.php">Kelola produk</a>
        <a href="<?= e(BASE) ?>/index.php">Lihat toko</a>
        <a href="<?= e(BASE) ?>/admin/logout.php">Keluar</a>
      <?php else: ?>
        <a href="<?= e(BASE) ?>/index.php">Beranda</a>
        <a href="<?= e(BASE) ?>/produk.php">Koleksi</a>
        <a href="<?= e(BASE) ?>/admin/login.php">Masuk admin</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="wrap">