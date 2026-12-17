<?php
require_once dirname(__DIR__) . '/config/helpers.php';
$site = getSiteSettings();
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = isset($pageTitle)
    ? $pageTitle . ' | ' . $site['nama_pesantren']
    : $site['nama_pesantren'] . ' Tasikmalaya';
$metaDesc = $metaDesc ?? $site['tagline'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($metaDesc) ?>">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/images/logo.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css?v=19')) ?>">
  <noscript><style>#pagePreloader{display:none!important;}</style></noscript>
  <script>
    (function () {
      try {
        var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
        var isReload = nav && nav.type === 'reload';
        if (sessionStorage.getItem('ds_preloader_shown') === '1' && !isReload) {
          document.documentElement.classList.add('skip-preloader');
        }
      } catch (e) {}
    })();
  </script>
</head>
<body class="is-loading">
  <!-- Preloader / Splash Loading Awal -->
  <div class="preloader" id="pagePreloader" role="status" aria-label="Memuat halaman">
    <div class="preloader-inner">
      <div class="preloader-emblem">
        <img src="<?= e(url('assets/images/logo.svg')) ?>" alt="Logo Pondok Pesantren Darussalam">
      </div>
      <div class="preloader-arab">أَهْلاً وَسَهْلاً</div>
      <div class="preloader-title">PONDOK PESANTREN DARUSSALAM</div>
      <div class="preloader-sub">Rajapolah • Tasikmalaya</div>
      <div class="preloader-bar"><span id="preloaderBar"></span></div>
    </div>
  </div>
  <script>
    (function () {
      var pre = document.getElementById('pagePreloader');
      if (!pre) return;
      var closed = false;
      function closePre() {
        if (closed) return;
        closed = true;
        try { sessionStorage.setItem('ds_preloader_shown', '1'); } catch (e) {}
        pre.classList.add('is-hidden');
        document.body.classList.remove('is-loading');
        setTimeout(function () { if (pre && pre.parentNode) pre.parentNode.removeChild(pre); }, 450);
      }
      if (document.documentElement.classList.contains('skip-preloader')) {
        closePre();
        return;
      }
      // Tutup cepat begitu DOM siap (+ batas maksimal keras 1.2 detik agar tidak pernah macet)
      document.addEventListener('DOMContentLoaded', function () { setTimeout(closePre, 450); });
      window.addEventListener('load', closePre);
      setTimeout(closePre, 1200);
    })();
  </script>

  <!-- Top Info Bar -->
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-left">
        <span class="hide-sm"><i class="fa-solid fa-location-dot"></i> Rajapolah, Kab. Tasikmalaya, Jawa Barat</span>
        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $site['telepon'])) ?>"><i class="fa-brands fa-whatsapp"></i> <?= e($site['telepon']) ?></a>
        <a href="mailto:<?= e($site['email']) ?>" class="hide-sm"><i class="fa-regular fa-envelope"></i> <?= e($site['email']) ?></a>
      </div>
      <div class="topbar-right">
        <span class="topbar-badge hide-sm"><i class="fa-solid fa-bullhorn"></i> PSB <?= e($site['tahun_ajaran_psb']) ?> Dibuka</span>
        <a href="<?= e(url('admin/login.php')) ?>" class="topbar-admin" title="Login Administrator"><i class="fa-solid fa-lock"></i> Portal Admin</a>
      </div>
    </div>
  </div>

  <!-- Main Sticky Navbar -->
  <header class="navbar-wrap" id="mainHeader">
    <div class="container navbar">
      <a href="<?= e(url('index.php')) ?>" class="brand">
        <img src="<?= e(url('assets/images/logo.svg')) ?>" alt="Logo Darussalam" class="brand-logo">
        <div class="brand-text">
          <span class="brand-sub">Pondok Pesantren</span>
          <strong class="brand-name">DARUSSALAM</strong>
          <span class="brand-loc">Rajapolah • Tasikmalaya</span>
        </div>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Buka Menu Navigasi" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <nav class="nav-menu" id="navMenu">
        <ul class="nav-list">
          <li><a href="<?= e(url('index.php')) ?>" class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">Beranda</a></li>

          <li class="has-dropdown">
            <a href="<?= e(url('profil.php')) ?>" class="nav-link <?= $currentPage === 'profil' ? 'active' : '' ?>">
              Profil <i class="fa-solid fa-chevron-down"></i>
            </a>
            <ul class="dropdown">
              <li><a href="<?= e(url('profil.php#sambutan')) ?>">Sambutan Pimpinan</a></li>
              <li><a href="<?= e(url('profil.php#visi-misi')) ?>">Visi &amp; Misi</a></li>
              <li><a href="<?= e(url('profil.php#panca-jiwa')) ?>">Panca Jiwa &amp; Motto</a></li>
              <li><a href="<?= e(url('profil.php#sejarah')) ?>">Sejarah Singkat</a></li>
              <li><a href="<?= e(url('profil.php#struktur')) ?>">Struktur &amp; Identitas</a></li>
              <li><a href="<?= e(url('profil.php#fasilitas')) ?>">Fasilitas Ponpes</a></li>
            </ul>
          </li>

          <li class="has-dropdown">
            <a href="<?= e(url('pendidikan.php')) ?>" class="nav-link <?= $currentPage === 'pendidikan' ? 'active' : '' ?>">
              Pendidikan <i class="fa-solid fa-chevron-down"></i>
            </a>
            <ul class="dropdown">
              <li><a href="<?= e(url('pendidikan.php#kmi')) ?>">KMI / Kepesantrenan</a></li>
              <li><a href="<?= e(url('pendidikan.php#smpt')) ?>">SMP Terpadu Darussalam</a></li>
              <li><a href="<?= e(url('pendidikan.php#smat')) ?>">SMA Terpadu Darussalam</a></li>
              <li><a href="<?= e(url('pendidikan.php#mahad-aly')) ?>">Ma'had Aly &amp; PAUD</a></li>
              <li><a href="<?= e(url('pendidikan.php#kurikulum')) ?>">Kurikulum &amp; Tahfidz</a></li>
              <li><a href="<?= e(url('pendidikan.php#ekskul')) ?>">Jadwal &amp; Ekstrakurikuler</a></li>
            </ul>
          </li>

          <li><a href="<?= e(url('berita.php')) ?>" class="nav-link <?= in_array($currentPage, ['berita', 'berita-detail']) ? 'active' : '' ?>">Berita &amp; Artikel</a></li>
          <li><a href="<?= e(url('galeri.php')) ?>" class="nav-link <?= $currentPage === 'galeri' ? 'active' : '' ?>">Galeri</a></li>
          <li><a href="<?= e(url('kontak.php')) ?>" class="nav-link <?= $currentPage === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
          <li class="nav-cta-item">
            <a href="<?= e(url('psb.php')) ?>" class="btn btn-gold btn-sm <?= $currentPage === 'psb' ? 'active-cta' : '' ?>">
              <i class="fa-solid fa-user-graduate"></i> PSB Online
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </header>
  <main>
