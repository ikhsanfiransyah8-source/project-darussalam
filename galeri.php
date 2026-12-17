<?php
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$site = getSiteSettings();
$pageTitle = 'Galeri Foto & Video';
$currentPage = 'galeri';

$kategoriList = ['Kegiatan Santri', 'Fasilitas', 'Pembelajaran', 'Prestasi & Acara'];
$selectedKat = trim($_GET['kategori'] ?? '');

if ($selectedKat !== '' && in_array($selectedKat, $kategoriList, true)) {
    $stmt = $pdo->prepare("SELECT * FROM `galeri` WHERE `kategori` = ? ORDER BY `tanggal` DESC, `id` DESC");
    $stmt->execute([$selectedKat]);
    $photos = $stmt->fetchAll();
} else {
    $selectedKat = '';
    $photos = $pdo->query("SELECT * FROM `galeri` ORDER BY `tanggal` DESC, `id` DESC")->fetchAll();
}

$videos = $pdo->query("SELECT * FROM `galeri_video` ORDER BY `tanggal` DESC, `id` DESC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span>Galeri Foto &amp; Video</span>
    </div>
    <h1>Galeri Kehidupan, Video Profil &amp; Fasilitas Pondok</h1>
    <p>Dokumentasi foto dan video YouTube suasana pembelajaran, tahfidz Al-Qur'an, kegiatan ekstrakurikuler, serta lingkungan asri Pondok Pesantren Darussalam Rajapolah Tasikmalaya.</p>
  </div>
</section>

<!-- Quick Anchor -->
<div class="bg-white" style="border-bottom:1px solid var(--border);padding:15px 0;">
  <div class="container filter-pills">
    <a href="#galeri-foto" class="filter-pill">Galeri Foto (<?= count($photos) ?>)</a>
    <a href="#galeri-video" class="filter-pill">Video Profil &amp; YouTube (<?= count($videos) ?>)</a>
    <a href="<?= e(url('brosur-psb.php')) ?>" target="_blank" class="filter-pill"><i class="fa-solid fa-file-pdf"></i> Brosur Resmi PSB</a>
  </div>
</div>

<!-- GALERI FOTO -->
<section class="section" id="galeri-foto">
  <div class="container">
    <div class="filter-bar">
      <div class="filter-pills">
        <a href="<?= e(url('galeri.php')) ?>" class="filter-pill <?= $selectedKat === '' ? 'active' : '' ?>">Semua Foto</a>
        <?php foreach ($kategoriList as $kat): ?>
          <a href="<?= e(url('galeri.php?kategori=' . urlencode($kat))) ?>"
             class="filter-pill <?= $selectedKat === $kat ? 'active' : '' ?>">
            <?= e($kat) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <span style="font-size:.88rem;color:var(--text-light);">Menampilkan <strong><?= count($photos) ?></strong> dokumentasi foto</span>
    </div>

    <?php if (empty($photos)): ?>
      <div class="card-panel" style="text-align:center;padding:50px;">
        <p>Belum ada foto pada kategori ini.</p>
      </div>
    <?php else: ?>
      <div class="gallery-grid">
        <?php foreach ($photos as $foto): ?>
          <div class="gallery-item"
               data-lightbox
               data-src="<?= e(url($foto['gambar'])) ?>"
               data-title="<?= e($foto['judul']) ?>"
               data-desc="<?= e($foto['deskripsi']) ?>"
               data-category="<?= e($foto['kategori']) ?>">
            <img src="<?= e(url($foto['gambar'])) ?>" alt="<?= e($foto['judul']) ?>" loading="lazy">
            <div class="gallery-overlay">
              <span><?= e($foto['kategori']) ?> • <?= e(formatTanggalIndo($foto['tanggal'])) ?></span>
              <h4><?= e($foto['judul']) ?></h4>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- GALERI VIDEO & PROFIL YOUTUBE -->
<section class="section bg-white" id="galeri-video">
  <div class="container">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:34px;">
      <div>
        <span class="section-eyebrow"><i class="fa-brands fa-youtube"></i> Dokumentasi Video</span>
        <h2 class="section-title" style="margin-bottom:0;">Video Profil &amp; Kegiatan Pesantren</h2>
      </div>
      <a href="https://www.youtube.com/results?search_query=Pondok+Pesantren+Darussalam+Rajapolah+Tasikmalaya"
         target="_blank" rel="noopener" class="btn btn-outline btn-sm">
        <i class="fa-brands fa-youtube" style="color:#dc2626;"></i> Kunjungi Channel YouTube
      </a>
    </div>

    <?php if (empty($videos)): ?>
      <div class="card-panel" style="text-align:center;padding:44px;">
        <p>Belum ada video yang ditambahkan.</p>
      </div>
    <?php else: ?>
      <div class="cards-grid-3">
        <?php foreach ($videos as $vid): ?>
          <?php
            $ytId = !empty($vid['youtube_id']) ? $vid['youtube_id'] : extractYoutubeId($vid['youtube_url'] ?? '');
            if ($ytId && (empty($vid['thumbnail']) || strpos((string)$vid['thumbnail'], 'uploads/') !== 0)) {
                $thumbSrc = "https://img.youtube.com/vi/{$ytId}/maxresdefault.jpg";
                $thumbFallback = "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
            } elseif (!empty($vid['thumbnail'])) {
                $thumbSrc = strpos($vid['thumbnail'], 'http') === 0 ? $vid['thumbnail'] : url($vid['thumbnail']);
                $thumbFallback = url('assets/images/hero-campus.jpg');
            } else {
                $thumbSrc = url('assets/images/hero-campus.jpg');
                $thumbFallback = $thumbSrc;
            }
          ?>
          <article class="video-card"
                   data-video-trigger
                   data-youtube-id="<?= e($ytId ?? '') ?>"
                   data-youtube-url="<?= e($vid['youtube_url']) ?>"
                   data-video-title="<?= e($vid['judul']) ?>"
                   data-video-desc="<?= e($vid['deskripsi']) ?>"
                   data-video-poster="<?= e($thumbFallback) ?>">
            <div class="video-thumb">
              <img src="<?= e($thumbSrc) ?>" alt="<?= e($vid['judul']) ?>" loading="lazy"
                   onerror="this.onerror=null;this.src='<?= e($thumbFallback) ?>';">
              <div class="video-play-btn" aria-hidden="true"><i class="fa-solid fa-play"></i></div>
              <span class="news-cat"><?= e($vid['kategori']) ?></span>
              <?php if (!empty($vid['durasi'])): ?>
                <span class="video-duration"><i class="fa-regular fa-clock"></i> <?= e($vid['durasi']) ?></span>
              <?php endif; ?>
            </div>
            <div class="news-body">
              <div class="news-meta">
                <span><i class="fa-regular fa-calendar"></i> <?= e(formatTanggalIndo($vid['tanggal'])) ?></span>
                <span><i class="fa-brands fa-youtube" style="color:#dc2626;"></i> YouTube</span>
              </div>
              <h3 style="margin-bottom:8px;"><?= e($vid['judul']) ?></h3>
              <p style="margin-bottom:14px;"><?= e(mb_strimwidth((string)$vid['deskripsi'], 0, 120, '...')) ?></p>
              <span class="edu-link">Tonton Video <i class="fa-solid fa-circle-play"></i></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Banner Unduh Brosur PSB -->
    <div class="cta-banner geo-pattern" style="margin-top:48px;">
      <div>
        <h2>Unduh Brosur Resmi PSB <?= e($site['tahun_ajaran_psb']) ?></h2>
        <p>Dapatkan ringkasan lengkap profil lembaga, jenjang pendidikan, kurikulum, estimasi biaya, beasiswa, dan panduan pendaftaran dalam format Brosur PDF siap cetak.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?= e(url('brosur-psb.php')) ?>" target="_blank" class="btn btn-gold btn-lg">
          <i class="fa-solid fa-file-pdf"></i> Lihat / Unduh Brosur PDF
        </a>
        <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-ghost-white btn-lg">
          <i class="fa-solid fa-user-plus"></i> Daftar PSB Online
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Lightbox Foto Modal -->
<div class="lightbox" id="galleryLightbox" role="dialog" aria-modal="true">
  <div class="lightbox-content">
    <button class="lightbox-close" aria-label="Tutup">&times;</button>
    <img id="lbImage" src="" alt="">
    <div class="lightbox-info">
      <span class="badge badge-success" id="lbCategory" style="margin-bottom:8px;"></span>
      <h3 id="lbTitle" style="margin-bottom:6px;"></h3>
      <p id="lbDesc" style="margin:0;"></p>
    </div>
  </div>
</div>

<!-- Lightbox Video YouTube Modal -->
<div class="lightbox" id="videoLightbox" role="dialog" aria-modal="true">
  <div class="lightbox-content video-modal-content">
    <button class="lightbox-close" id="videoModalClose" aria-label="Tutup">&times;</button>
    <div class="video-player-stage" id="videoPlayerStage"></div>
    <div class="lightbox-info">
      <h3 id="vidModalTitle" style="margin-bottom:6px;"></h3>
      <p id="vidModalDesc" style="margin:0;"></p>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
