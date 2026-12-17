<?php
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM `berita` WHERE `slug` = ? AND `status` = 'published' LIMIT 1");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan';
    $currentPage = 'berita-detail';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="card-panel" style="text-align:center;padding:60px 24px;"><h2>Artikel Tidak Ditemukan</h2><p>Maaf, berita atau artikel yang Anda cari tidak tersedia atau telah dipindahkan.</p><a href="' . e(url('berita.php')) . '" class="btn btn-primary">Kembali ke Daftar Berita</a></div></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Tambah jumlah pembaca
$pdo->prepare("UPDATE `berita` SET `views` = `views` + 1 WHERE `id` = ?")->execute([$article['id']]);
$article['views']++;

// Artikel terkait
$relStmt = $pdo->prepare(
    "SELECT `judul`, `slug`, `gambar`, `tanggal_terbit`, `kategori`
     FROM `berita`
     WHERE `status` = 'published' AND `id` != ?
     ORDER BY `tanggal_terbit` DESC
     LIMIT 4"
);
$relStmt->execute([$article['id']]);
$related = $relStmt->fetchAll();

$pageTitle = $article['judul'];
$currentPage = 'berita-detail';
$metaDesc = $article['ringkasan'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern" style="padding:48px 0;">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <a href="<?= e(url('berita.php')) ?>">Berita &amp; Artikel</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span><?= e($article['kategori']) ?></span>
    </div>
    <h1 style="max-width:900px;font-size:clamp(1.65rem,3vw,2.4rem);"><?= e($article['judul']) ?></h1>
    <div style="display:flex;flex-wrap:wrap;gap:18px;margin-top:14px;font-size:.88rem;color:rgba(255,255,255,.82);">
      <span><i class="fa-regular fa-user" style="color:var(--gold-400);"></i> <?= e($article['penulis']) ?></span>
      <span><i class="fa-regular fa-calendar" style="color:var(--gold-400);"></i> <?= e(formatTanggalIndo($article['tanggal_terbit'])) ?></span>
      <span><i class="fa-regular fa-eye" style="color:var(--gold-400);"></i> <?= (int)$article['views'] ?> kali dibaca</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container article-layout">
    <article class="card-panel">
      <img src="<?= e(url($article['gambar'])) ?>" alt="<?= e($article['judul']) ?>" class="article-hero-img">

      <div class="article-content">
        <?= $article['konten'] ?>
      </div>

      <hr style="border:none;border-top:1px solid var(--border);margin:30px 0 22px;">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
        <a href="<?= e(url('berita.php')) ?>" class="btn btn-outline btn-sm">
          <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
        </a>
        <div style="display:flex;align-items:center;gap:8px;">
          <span style="font-size:.84rem;color:var(--text-light);font-weight:600;">Bagikan:</span>
          <a class="btn btn-sm btn-outline" target="_blank" rel="noopener"
             href="https://wa.me/?text=<?= urlencode($article['judul'] . ' - Pondok Pesantren Darussalam Tasikmalaya') ?>">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp
          </a>
        </div>
      </div>
    </article>

    <aside>
      <div class="sidebar-box">
        <h4>Berita &amp; Artikel Lainnya</h4>
        <?php foreach ($related as $rel): ?>
          <a href="<?= e(url('berita-detail.php?slug=' . urlencode($rel['slug']))) ?>" class="related-item">
            <img src="<?= e(url($rel['gambar'])) ?>" alt="<?= e($rel['judul']) ?>">
            <div>
              <h5><?= e(mb_strimwidth($rel['judul'], 0, 65, '...')) ?></h5>
              <span><?= e(formatTanggalIndo($rel['tanggal_terbit'])) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="sidebar-box bg-emerald geo-pattern" style="border:none;">
        <h4 style="color:#fff;border-color:rgba(255,255,255,.2);">Pendaftaran Santri Baru</h4>
        <p style="color:rgba(255,255,255,.84);font-size:.9rem;">
          Bergabunglah bersama keluarga besar Pondok Pesantren Darussalam Rajapolah Tasikmalaya untuk jenjang SMP Terpadu, SMA Terpadu, dan KMI.
        </p>
        <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-gold btn-sm" style="width:100%;">
          <i class="fa-solid fa-user-plus"></i> Daftar PSB Online
        </a>
      </div>
    </aside>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
