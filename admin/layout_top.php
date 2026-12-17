<?php
$admin = requireAdmin();
$adminPage = $adminPage ?? 'index';
$adminTitle = $adminTitle ?? 'Dashboard';

$pdo = getDB();
$unreadPesan = (int)$pdo->query("SELECT COUNT(*) FROM `pesan_kontak` WHERE `status_baca` = 0")->fetchColumn();
$pendingPsb  = (int)$pdo->query("SELECT COUNT(*) FROM `psb_pendaftar` WHERE `status_pendaftaran` = 'Menunggu Verifikasi'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?> | Admin Darussalam Tasikmalaya</title>
  <link rel="icon" type="image/svg+xml" href="../assets/images/logo.svg">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="../assets/images/logo.svg" alt="Logo">
      <div>
        <strong>DARUSSALAM</strong>
        <span>Panel Admin CMS</span>
      </div>
    </div>

    <ul class="side-nav">
      <li><a href="index.php" class="<?= $adminPage === 'index' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li>
        <a href="psb.php" class="<?= $adminPage === 'psb' ? 'active' : '' ?>">
          <i class="fa-solid fa-user-graduate"></i> Pendaftar PSB
          <?php if ($pendingPsb > 0): ?><span class="badge badge-warning" style="margin-left:auto;"><?= $pendingPsb ?></span><?php endif; ?>
        </a>
      </li>
      <li><a href="berita.php" class="<?= $adminPage === 'berita' ? 'active' : '' ?>"><i class="fa-regular fa-newspaper"></i> Berita &amp; Artikel</a></li>
      <li><a href="galeri.php" class="<?= $adminPage === 'galeri' ? 'active' : '' ?>"><i class="fa-regular fa-images"></i> Galeri Foto</a></li>
      <li>
        <a href="pesan.php" class="<?= $adminPage === 'pesan' ? 'active' : '' ?>">
          <i class="fa-regular fa-envelope"></i> Pesan Masuk
          <?php if ($unreadPesan > 0): ?><span class="badge badge-danger" style="margin-left:auto;"><?= $unreadPesan ?></span><?php endif; ?>
        </a>
      </li>
      <li><a href="pengaturan.php" class="<?= $adminPage === 'pengaturan' ? 'active' : '' ?>"><i class="fa-solid fa-gear"></i> Pengaturan</a></li>
    </ul>

    <div class="side-footer">
      <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website</a>
      <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <h2><?= e($adminTitle) ?></h2>
      <div class="admin-user">
        <i class="fa-solid fa-circle-user" style="color:var(--emerald-800);font-size:1.2rem;"></i>
        <span><?= e($admin['nama_lengkap']) ?></span>
      </div>
    </header>
    <div class="admin-content">
