<?php
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$site = getSiteSettings();

$pageTitle = 'Beranda';
$currentPage = 'index';
$metaDesc = 'Website Resmi Pondok Pesantren Darussalam Rajapolah Tasikmalaya — Mencetak generasi unggul, berakhlak mulia, berwawasan global, berlandaskan Panca Jiwa Pondok.';

// Ambil hingga 8 berita terbaru untuk slider horizontal
$latestNews = $pdo->query(
    "SELECT `id`, `judul`, `slug`, `kategori`, `ringkasan`, `gambar`, `penulis`, `views`, `tanggal_terbit`
     FROM `berita`
     WHERE `status` = 'published'
     ORDER BY `tanggal_terbit` DESC, `id` DESC
     LIMIT 8"
)->fetchAll();

// Ambil 6 galeri foto terbaru
$latestGallery = $pdo->query(
    "SELECT `id`, `judul`, `kategori`, `deskripsi`, `gambar`, `tanggal`
     FROM `galeri`
     ORDER BY `tanggal` DESC, `id` DESC
     LIMIT 6"
)->fetchAll();

// Ambil 3 video profil terbaru
$latestVideos = $pdo->query(
    "SELECT * FROM `galeri_video` ORDER BY `tanggal` DESC, `id` DESC LIMIT 3"
)->fetchAll();

$heroImage = !empty($site['hero_image']) ? $site['hero_image'] : 'assets/images/hero-darussalam.jpg';
$pimpinanImg = !empty($site['pimpinan_image']) ? $site['pimpinan_image'] : 'assets/images/pimpinan-pondok.png';
$isPngPimpinan = strtolower((string)pathinfo($pimpinanImg, PATHINFO_EXTENSION)) === 'png';

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero geo-pattern">
  <img src="<?= e(url($heroImage)) ?>" alt="Pondok Pesantren Darussalam Rajapolah Tasikmalaya" class="hero-bg">
  <div class="hero-overlay"></div>
  <div class="container hero-grid">
    <div class="hero-content">
      <div class="hero-top-meta">
        <span class="hero-arab">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</span>
        <span class="hero-pill">
          <i class="fa-solid fa-star-and-crescent"></i>
          Pesantren Modern • Terakreditasi A • Wakaf Umat
        </span>
      </div>
      <h1 class="hero-title">
        Mencetak Kader Umat <span>Unggul, Berakhlak &amp; Berwawasan Global</span>
      </h1>
      <p class="hero-desc">
        Pondok Pesantren Darussalam Rajapolah Tasikmalaya memadukan sistem pendidikan modern
        <strong>KMI ala Gontor</strong>, kajian <strong>Kitab Kuning (Salafiyah)</strong>,
        <strong>Tahfidz Al-Qur'an</strong>, serta <strong>SMP &amp; SMA Terpadu</strong> berlandaskan
        Al-Qur'an dan As-Sunnah 'ala Manhaj Ahlussunnah wal Jama'ah.
      </p>
      <div class="hero-actions">
        <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-gold btn-lg">
          <i class="fa-solid fa-user-plus"></i> Daftar PSB <?= e($site['tahun_ajaran_psb']) ?>
        </a>
        <a href="<?= e(url('brosur-psb.php')) ?>" target="_blank" class="btn btn-ghost-white btn-lg">
          <i class="fa-solid fa-file-pdf"></i> Brosur PSB
        </a>
        <a href="<?= e(url('profil.php')) ?>" class="btn btn-ghost-white btn-lg">
          <i class="fa-solid fa-mosque"></i> Profil Pondok
        </a>
      </div>
    </div>

    <aside class="hero-showcase" aria-label="Ringkasan Kampus dan PSB">
      <div class="hero-showcase-media">
        <img src="<?= e(url($heroImage)) ?>" alt="Pondok Pesantren Darussalam Rajapolah">
        <span class="hero-showcase-badge"><i class="fa-solid fa-location-dot"></i> Darussalam Rajapolah, Tasikmalaya</span>
      </div>
      <div class="hero-showcase-body">
        <div class="hero-showcase-row">
          <span class="hs-dot"></span>
          <strong>PSB <?= e($site['tahun_ajaran_psb']) ?> Sedang Dibuka</strong>
        </div>
        <p class="hero-showcase-sub"><?= e($site['gelombang_aktif']) ?></p>
        <div class="hero-showcase-tags">
          <span>KMI 6 &amp; 4 Thn</span>
          <span>SMP Terpadu</span>
          <span>SMA Terpadu</span>
          <span>Ma'had Aly</span>
        </div>
        <div class="hero-showcase-foot">
          <a href="<?= e(url('psb.php#cek-status')) ?>" class="hs-link">
            <i class="fa-solid fa-magnifying-glass"></i> Cek Status &amp; Cetak Kartu PSB <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </aside>
  </div>
</section>

<!-- FLOATING TRUST STATS -->
<section class="stats-strip">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-icon"><i class="fa-solid fa-landmark"></i></div>
        <div>
          <div class="stat-num">Sejak 2007</div>
          <div class="stat-label">Dedikasi Pendidikan Islam</div>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
        <div>
          <div class="stat-num">Akreditasi A</div>
          <div class="stat-label">SMP &amp; SMA Terpadu Unggul</div>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-icon"><i class="fa-solid fa-book-quran"></i></div>
        <div>
          <div class="stat-num">3 Kurikulum</div>
          <div class="stat-label">KMI, Nasional &amp; Tahfidz</div>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-icon"><i class="fa-solid fa-tree-city"></i></div>
        <div>
          <div class="stat-num">3,1 Hektar</div>
          <div class="stat-label">Kawasan Asri Lahan Wakaf</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WIDGET JADWAL SHALAT TASIKMALAYA & TANGGAL HIJRIAH -->
<?php $prayerCompact = false; require_once __DIR__ . '/includes/jadwal-shalat.php'; ?>

<!-- SAMBUTAN PIMPINAN PONDOK -->
<section class="section bg-white">
  <div class="container split-grid reveal">
    <div class="portrait-frame <?= $isPngPimpinan ? 'portrait-pimpinan' : '' ?>">
      <img src="<?= e(url($pimpinanImg)) ?>" alt="Pimpinan Pondok Pesantren Darussalam Rajapolah">
      <div class="portrait-caption">
        <strong><?= e($site['pimpinan']) ?></strong>
        <span>Pimpinan Pondok Pesantren Darussalam Rajapolah</span>
      </div>
    </div>

    <div>
      <span class="section-eyebrow"><i class="fa-solid fa-feather-pointed"></i> Sambutan Pengantar</span>
      <h2 class="section-title">Ahlan wa Sahlan di Pondok Pesantren Darussalam Tasikmalaya</h2>
      <p>
        Assalamu'alaikum Warahmatullahi Wabarakatuh. Puji dan syukur kita panjatkan ke hadirat Allah SWT
        atas limpahan rahmat, taufik, dan hidayah-Nya. Pondok Pesantren Darussalam Rajapolah hadir sebagai
        amanah wakaf umat untuk mendidik generasi muslim yang <em>tafaqquh fiddin</em>, berilmu luas,
        mandiri, serta siap berkontribusi bagi agama, bangsa, dan peradaban dunia.
      </p>
      <div class="quote-box">
        “Pendidikan pesantren bukan sekadar transfer ilmu pengetahuan, melainkan pembentukan jiwa,
        adab, keteladanan, dan kemandirian yang dijalani sepanjang 24 jam dalam naungan Panca Jiwa Pondok.”
      </div>
      <p>
        Dengan memadukan kurikulum Kulliyatul Mu'allimin/Mu'allimat Al-Islamiyah (KMI), penguasaan bahasa
        Arab dan Inggris aktif, kajian Kutubut Turats, serta pendidikan formal SMP Terpadu dan SMA Terpadu,
        kami berkomitmen mengantarkan santri meraih prestasi di tingkat nasional maupun internasional.
      </p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px;">
        <a href="<?= e(url('profil.php#sambutan')) ?>" class="btn btn-primary">
          Baca Profil Lengkap <i class="fa-solid fa-arrow-right"></i>
        </a>
        <a href="<?= e(url('profil.php#sejarah')) ?>" class="btn btn-outline">
          Sejarah Pendirian
        </a>
      </div>
    </div>
  </div>
</section>

<!-- PANCA JIWA & MOTTO PONDOK -->
<section class="section bg-emerald geo-pattern">
  <div class="container reveal">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-compass"></i> Nilai &amp; Falsafah Pendidikan</span>
      <h2 class="section-title">Panca Jiwa Pondok Pesantren Darussalam</h2>
      <p class="section-lead">
        Lima jiwa luhur yang ditanamkan dalam seluruh sendi kehidupan santri, guru, dan pengabdian di Pondok Pesantren Darussalam Rajapolah.
      </p>
    </div>

    <div class="panca-grid">
      <div class="panca-card">
        <div class="panca-num">01</div>
        <h3>Keikhlasan</h3>
        <p>Sepi ing pamrih, semata-mata beribadah dan mencari ridha Allah SWT dalam setiap amal dan pembelajaran.</p>
      </div>
      <div class="panca-card">
        <div class="panca-num">02</div>
        <h3>Kesederhanaan</h3>
        <p>Hidup bersahaja, wajar, tidak berlebih-lebihan, namun mengandung kekuatan batin dan keteguhan jiwa.</p>
      </div>
      <div class="panca-card">
        <div class="panca-num">03</div>
        <h3>Kemandirian</h3>
        <p>Mampu menolong diri sendiri (berdikari), disiplin mengurus kebutuhan pribadi dan organisasi pesantren.</p>
      </div>
      <div class="panca-card">
        <div class="panca-num">04</div>
        <h3>Ukhuwah Islamiyah</h3>
        <p>Persaudaraan Islam yang erat lintas suku dan daerah, saling menghargai dalam suasana kekeluargaan asrama.</p>
      </div>
      <div class="panca-card">
        <div class="panca-num">05</div>
        <h3>Kebebasan</h3>
        <p>Berpikir terbuka, berwawasan luas, dan bebas memilih jalan pengabdian positif di atas koridor syariat.</p>
      </div>
    </div>

    <div class="motto-bar">
      <div class="motto-bar-title"><i class="fa-solid fa-gem"></i> Motto Pondok Pesantren Darussalam:</div>
      <div class="motto-pills">
        <span class="motto-pill">1. Berbudi Tinggi</span>
        <span class="motto-pill">2. Berbadan Sehat</span>
        <span class="motto-pill">3. Berpengetahuan Luas</span>
        <span class="motto-pill">4. Berpikiran Bebas / Terbuka</span>
      </div>
    </div>
  </div>
</section>

<!-- UNIT & PROGRAM PENDIDIKAN -->
<section class="section">
  <div class="container reveal">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-graduation-cap"></i> Sistem Pendidikan Terpadu</span>
      <h2 class="section-title">Jenjang &amp; Program Unggulan Darussalam</h2>
      <p class="section-lead">
        Integrasi utuh antara kurikulum nasional Kemendikbudristek, kepesantrenan KMI, kajian kitab kuning, dan tahfidz Al-Qur'an.
      </p>
    </div>

    <div class="cards-grid-3">
      <article class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-mosque"></i></div>
        <span class="edu-badge">Sistem Modern Gontor</span>
        <h3>KMI (Kulliyatul Mu'allimin Al-Islamiyah)</h3>
        <p>Program pendidikan kepesantrenan 6 tahun (reguler) dan 4 tahun (intensif) dengan pengantar Bahasa Arab &amp; Inggris aktif serta pembinaan kader pendidik umat.</p>
        <a href="<?= e(url('pendidikan.php#kmi')) ?>" class="edu-link">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </article>

      <article class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-school"></i></div>
        <span class="edu-badge">Terakreditasi A</span>
        <h3>SMP Terpadu Darussalam</h3>
        <p>Pendidikan formal setingkat menengah pertama (berdiri 2007) yang memadukan sains, literasi digital, pembinaan karakter islami, dan bahasa asing.</p>
        <a href="<?= e(url('pendidikan.php#smpt')) ?>" class="edu-link">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </article>

      <article class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-user-graduate"></i></div>
        <span class="edu-badge">Terakreditasi A</span>
        <h3>SMA Terpadu Darussalam</h3>
        <p>Pendidikan menengah atas berasrama (berdiri 2009) yang mempersiapkan lulusan masuk perguruan tinggi unggulan dalam negeri maupun Timur Tengah.</p>
        <a href="<?= e(url('pendidikan.php#smat')) ?>" class="edu-link">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </article>

      <article class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-book-quran"></i></div>
        <span class="edu-badge">Program Khusus</span>
        <h3>Tahsin &amp; Tahfidz Al-Qur'an</h3>
        <p>Bimbingan intensif membaca Al-Qur'an bersanad, tahsin tajwid, dan program hafalan Al-Qur'an bertahap dengan ujian tasmi' berkala.</p>
        <a href="<?= e(url('pendidikan.php#kurikulum')) ?>" class="edu-link">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </article>

      <article class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-scroll"></i></div>
        <span class="edu-badge">Tafaqquh Fiddin</span>
        <h3>Kajian Kitab Kuning (Salafiyah)</h3>
        <p>Pengkajian Kutubut Turats Al-Islamiyah meliputi fiqih, aqidah, akhlak, nahwu-shorof, tafsir, dan hadits guna memperkuat sanad keilmuan santri.</p>
        <a href="<?= e(url('pendidikan.php#kurikulum')) ?>" class="edu-link">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </article>

      <article class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-building-columns"></i></div>
        <span class="edu-badge">Lanjutan &amp; Usia Dini</span>
        <h3>Ma'had Aly &amp; PAUD Darussalam</h3>
        <p>Pengembangan pendidikan lanjutan kader ulama (Ma'had Aly) serta pembinaan generasi sejak usia dini (PAUD) di bawah naungan Yayasan Darussalam.</p>
        <a href="<?= e(url('pendidikan.php#mahad-aly')) ?>" class="edu-link">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </article>
    </div>
  </div>
</section>

<!-- BERITA & ARTIKEL TERBARU (SLIDER HORIZONTAL) -->
<section class="section bg-white">
  <div class="container reveal">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:30px;">
      <div>
        <span class="section-eyebrow"><i class="fa-regular fa-newspaper"></i> Kabar Pesantren</span>
        <h2 class="section-title" style="margin-bottom:0;">Berita, Prestasi &amp; Artikel Terbaru</h2>
      </div>
      <div class="news-header-actions">
        <div class="news-slider-controls" aria-label="Navigasi Slider Berita">
          <button type="button" class="slider-btn" id="newsPrev" aria-label="Berita Sebelumnya">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button type="button" class="slider-btn" id="newsNext" aria-label="Berita Berikutnya">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
        <a href="<?= e(url('berita.php')) ?>" class="btn btn-outline btn-sm">
          Lihat Semua Berita <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>

    <div class="news-slider-wrap">
      <div class="news-slider" id="newsSlider" tabindex="0" aria-label="Daftar Berita Terbaru">
        <?php foreach ($latestNews as $item): ?>
          <article class="news-card">
            <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" class="news-thumb" draggable="false">
              <img src="<?= e(url($item['gambar'])) ?>" alt="<?= e($item['judul']) ?>" loading="lazy" draggable="false">
              <span class="news-cat"><?= e($item['kategori']) ?></span>
            </a>
            <div class="news-body">
              <div class="news-meta">
                <span><i class="fa-regular fa-calendar"></i> <?= e(formatTanggalIndo($item['tanggal_terbit'])) ?></span>
                <span><i class="fa-regular fa-eye"></i> <?= (int)$item['views'] ?></span>
              </div>
              <h3>
                <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" draggable="false">
                  <?= e($item['judul']) ?>
                </a>
              </h3>
              <p><?= e(mb_strimwidth($item['ringkasan'], 0, 128, '...')) ?></p>
              <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" class="edu-link" draggable="false">
                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="slider-dots" id="newsDots" aria-label="Indikator Halaman Berita"></div>
      <div class="slider-hint">
        <i class="fa-solid fa-arrows-left-right"></i> Geser ke samping atau klik tombol panah untuk melihat berita lainnya
      </div>
    </div>
  </div>
</section>

<!-- GALERI KEHIDUPAN SANTRI & VIDEO PROFIL -->
<section class="section bg-subtle">
  <div class="container reveal">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:36px;">
      <div>
        <span class="section-eyebrow"><i class="fa-regular fa-images"></i> Dokumentasi Visual</span>
        <h2 class="section-title" style="margin-bottom:0;">Potret Kehidupan &amp; Fasilitas Pondok</h2>
      </div>
      <a href="<?= e(url('galeri.php')) ?>" class="btn btn-outline btn-sm">
        Buka Galeri Lengkap <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="gallery-grid">
      <?php foreach ($latestGallery as $foto): ?>
        <div class="gallery-item"
             data-lightbox
             data-src="<?= e(url($foto['gambar'])) ?>"
             data-title="<?= e($foto['judul']) ?>"
             data-desc="<?= e($foto['deskripsi']) ?>"
             data-category="<?= e($foto['kategori']) ?>">
          <img src="<?= e(url($foto['gambar'])) ?>" alt="<?= e($foto['judul']) ?>" loading="lazy">
          <div class="gallery-overlay">
            <span><?= e($foto['kategori']) ?></span>
            <h4><?= e($foto['judul']) ?></h4>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($latestVideos)): ?>
      <div style="margin-top:52px;">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:26px;">
          <div>
            <span class="section-eyebrow"><i class="fa-brands fa-youtube"></i> Video Profil &amp; Dokumentasi</span>
            <h3 style="font-family:var(--font-serif);font-size:1.75rem;color:var(--emerald-950);margin:0;">Tonton Suasana Pondok Pesantren Darussalam</h3>
          </div>
          <a href="<?= e(url('galeri.php#galeri-video')) ?>" class="btn btn-outline btn-sm">
            Lihat Semua Video <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
        <div class="cards-grid-3">
          <?php foreach ($latestVideos as $vid): ?>
            <?php
              $ytId = !empty($vid['youtube_id']) ? $vid['youtube_id'] : extractYoutubeId($vid['youtube_url'] ?? '');
              if ($ytId && (empty($vid['thumbnail']) || strpos((string)$vid['thumbnail'], 'uploads/') !== 0)) {
                  $thumbSrc = "https://img.youtube.com/vi/{$ytId}/maxresdefault.jpg";
                  $thumbFallback = "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
              } elseif (!empty($vid['thumbnail'])) {
                  $thumbSrc = strpos($vid['thumbnail'], 'http') === 0 ? $vid['thumbnail'] : url($vid['thumbnail']);
                  $thumbFallback = url('assets/images/galeri/masjid-ummahatul-muminin.jpg');
              } else {
                  $thumbSrc = url('assets/images/galeri/masjid-ummahatul-muminin.jpg');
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
                <h3 style="margin-bottom:8px;"><?= e($vid['judul']) ?></h3>
                <p style="margin-bottom:12px;"><?= e(mb_strimwidth((string)$vid['deskripsi'], 0, 108, '...')) ?></p>
                <span class="edu-link">Tonton Video <i class="fa-solid fa-circle-play"></i></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- TESTIMONI WALI SANTRI & SEBARAN ALUMNI -->
<?php require_once __DIR__ . '/includes/testimoni-alumni.php'; ?>

<!-- ALUR PSB & CTA BANNER -->
<section class="section bg-subtle">
  <div class="container reveal">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-route"></i> Penerimaan Santri Baru <?= e($site['tahun_ajaran_psb']) ?></span>
      <h2 class="section-title">Alur Pendaftaran Santri Baru (PSB)</h2>
      <p class="section-lead">Proses pendaftaran dirancang praktis secara daring (online) dan transparan dari mana saja.</p>
    </div>

    <div class="steps-grid" style="margin-bottom:46px;">
      <div class="step-card">
        <div class="step-num">1</div>
        <h4>Isi Formulir Online</h4>
        <p>Lengkapi biodata calon santri, pilihan jenjang (SMPT/SMAT/KMI), dan kontak orang tua melalui portal PSB.</p>
      </div>
      <div class="step-card">
        <div class="step-num">2</div>
        <h4>Simpan Nomor Pendaftaran</h4>
        <p>Sistem menerbitkan Nomor Pendaftaran resmi untuk pemantauan status verifikasi dan seleksi.</p>
      </div>
      <div class="step-card">
        <div class="step-num">3</div>
        <h4>Konfirmasi &amp; Pemberkasan</h4>
        <p>Konfirmasi kepada panitia PSB melalui WhatsApp resmi serta melengkapi Akta, KK, NISN, dan pas foto.</p>
      </div>
      <div class="step-card">
        <div class="step-num">4</div>
        <h4>Mengikuti Tes Seleksi</h4>
        <p>Tes membaca Al-Qur'an, tes potensi akademik dasar, serta wawancara calon santri &amp; wali santri.</p>
      </div>
      <div class="step-card">
        <div class="step-num">5</div>
        <h4>Pengumuman Kelulusan</h4>
        <p>Cek hasil kelulusan secara mandiri melalui fitur Cek Status PSB atau pengumuman resmi panitia.</p>
      </div>
      <div class="step-card">
        <div class="step-num">6</div>
        <h4>Daftar Ulang &amp; Masuk Asrama</h4>
        <p>Menyelesaikan administrasi daftar ulang dan persiapan kedatangan santri baru di Kampus Darussalam.</p>
      </div>
    </div>

    <div class="cta-banner geo-pattern">
      <div>
        <h2>Mari Bergabung Bersama Keluarga Besar Darussalam</h2>
        <p>Pendaftaran <?= e($site['gelombang_aktif']) ?> sedang berlangsung. Segera daftarkan putra-putri Anda untuk mendapatkan pendidikan terbaik dunia dan akhirat.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-gold btn-lg">
          <i class="fa-solid fa-pen-to-square"></i> Isi Formulir PSB
        </a>
        <a href="<?= e(url('brosur-psb.php')) ?>" target="_blank" class="btn btn-ghost-white btn-lg">
          <i class="fa-solid fa-file-pdf"></i> Unduh Brosur PSB
        </a>
      </div>
    </div>
  </div>
</section>

<!-- LIVE LOKASI KAMPUS -->
<section class="section bg-white" id="live-lokasi">
  <div class="container reveal">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-satellite-dish"></i> Peta Interaktif &amp; GPS Real-Time</span>
      <h2 class="section-title">Live Lokasi Pondok Pesantren Darussalam</h2>
      <p class="section-lead">
        Pantau titik lokasi kampus secara interaktif, aktifkan GPS perangkat Anda untuk melihat jarak, rute jalan, dan estimasi waktu tempuh secara langsung.
      </p>
    </div>
    <?php $liveMapId = 'homeLiveMap'; require __DIR__ . '/includes/live-map.php'; ?>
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
