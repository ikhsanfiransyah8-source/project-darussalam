<?php
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$pageTitle = 'Berita & Artikel';
$currentPage = 'berita';

$kategoriList = ['Berita Pondok', 'Artikel Islami', 'Prestasi Santri', 'Pengumuman'];
$selectedKat = trim($_GET['kategori'] ?? '');
$keyword = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;

$where = ["`status` = 'published'"];
$params = [];

if ($selectedKat !== '' && in_array($selectedKat, $kategoriList, true)) {
    $where[] = "`kategori` = ?";
    $params[] = $selectedKat;
}
if ($keyword !== '') {
    $where[] = "(`judul` LIKE ? OR `ringkasan` LIKE ? OR `konten` LIKE ?)";
    $like = '%' . $keyword . '%';
    array_push($params, $like, $like, $like);
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM `berita` WHERE {$whereSql}");
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT `id`, `judul`, `slug`, `kategori`, `ringkasan`, `gambar`, `penulis`, `views`, `tanggal_terbit`
        FROM `berita`
        WHERE {$whereSql}
        ORDER BY `tanggal_terbit` DESC, `id` DESC
        LIMIT {$perPage} OFFSET {$offset}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span>Berita &amp; Artikel</span>
    </div>
    <h1>Berita, Prestasi &amp; Artikel Islami</h1>
    <p>Kabar terkini kegiatan santri, pengumuman resmi pesantren, prestasi akademik, serta khazanah tulisan edukatif dari Pondok Pesantren Darussalam Rajapolah.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-bar">
      <div class="filter-pills">
        <a href="<?= e(url('berita.php')) ?>" class="filter-pill <?= $selectedKat === '' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($kategoriList as $kat): ?>
          <a href="<?= e(url('berita.php?kategori=' . urlencode($kat))) ?>"
             class="filter-pill <?= $selectedKat === $kat ? 'active' : '' ?>">
            <?= e($kat) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form method="get" action="berita.php" class="search-box">
        <?php if ($selectedKat !== ''): ?>
          <input type="hidden" name="kategori" value="<?= e($selectedKat) ?>">
        <?php endif; ?>
        <input type="text" name="q" value="<?= e($keyword) ?>" class="form-control" placeholder="Cari berita atau artikel...">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-magnifying-glass"></i></button>
      </form>
    </div>

    <?php if (empty($articles)): ?>
      <div class="card-panel" style="text-align:center;padding:54px 24px;">
        <i class="fa-regular fa-newspaper" style="font-size:2.4rem;color:var(--text-light);margin-bottom:12px;"></i>
        <h3>Belum Ada Berita Ditemukan</h3>
        <p>Tidak ditemukan artikel yang cocok dengan kata kunci atau kategori yang dipilih.</p>
        <a href="<?= e(url('berita.php')) ?>" class="btn btn-outline btn-sm">Tampilkan Semua Berita</a>
      </div>
    <?php else: ?>
      <div class="cards-grid-3">
        <?php foreach ($articles as $item): ?>
          <article class="news-card">
            <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" class="news-thumb">
              <img src="<?= e(url($item['gambar'])) ?>" alt="<?= e($item['judul']) ?>" loading="lazy">
              <span class="news-cat"><?= e($item['kategori']) ?></span>
            </a>
            <div class="news-body">
              <div class="news-meta">
                <span><i class="fa-regular fa-calendar"></i> <?= e(formatTanggalIndo($item['tanggal_terbit'])) ?></span>
                <span><i class="fa-regular fa-eye"></i> <?= (int)$item['views'] ?></span>
              </div>
              <h3>
                <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>">
                  <?= e($item['judul']) ?>
                </a>
              </h3>
              <p><?= e(mb_strimwidth($item['ringkasan'], 0, 130, '...')) ?></p>
              <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" class="edu-link">
                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <div style="display:flex;justify-content:center;gap:8px;margin-top:40px;flex-wrap:wrap;">
          <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php
              $qParams = ['page' => $p];
              if ($selectedKat !== '') $qParams['kategori'] = $selectedKat;
              if ($keyword !== '') $qParams['q'] = $keyword;
            ?>
            <a href="<?= e(url('berita.php?' . http_build_query($qParams))) ?>"
               class="filter-pill <?= $p === $page ? 'active' : '' ?>">
              <?= $p ?>
            </a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
