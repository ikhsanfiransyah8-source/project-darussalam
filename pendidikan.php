<?php
require_once __DIR__ . '/config/helpers.php';
$site = getSiteSettings();
$pageTitle = 'Program Pendidikan';
$currentPage = 'pendidikan';
$metaDesc = 'Program dan jenjang pendidikan di Pondok Pesantren Darussalam Rajapolah Tasikmalaya: KMI, SMP Terpadu, SMA Terpadu, Ma\'had Aly, PAUD, Kurikulum Bilingual & Tahfidz.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span>Pendidikan</span>
    </div>
    <h1>Sistem &amp; Unit Pendidikan Darussalam</h1>
    <p>Memadukan kurikulum kepesantrenan modern KMI, kajian kitab kuning (Salafiyah), tahfidz Al-Qur'an, dan pendidikan formal nasional terakreditasi A.</p>
  </div>
</section>

<!-- UNIT PENDIDIKAN DETAIL -->
<section class="section bg-white">
  <div class="container" style="display:flex;flex-direction:column;gap:56px;">

    <!-- KMI -->
    <div class="split-grid" id="kmi">
      <div class="portrait-frame">
        <img src="<?= e(url('assets/images/berita/berita-global-teaching.jpg')) ?>" alt="KMI Darussalam" style="aspect-ratio:16/11;">
      </div>
      <div>
        <span class="section-eyebrow">Kepesantrenan Inti</span>
        <h2 class="section-title">Kulliyatul Mu'allimin / Mu'allimat Al-Islamiyah (KMI)</h2>
        <p>
          KMI merupakan tulang punggung pendidikan kepesantrenan di Pondok Pesantren Darussalam Rajapolah yang
          mengadopsi sistem Pondok Modern Darussalam Gontor dan dipadukan dengan kajian kitab kuning (Salafiyah).
        </p>
        <ul style="color:var(--text-muted);padding-left:20px;display:flex;flex-direction:column;gap:8px;">
          <li><strong>Program Reguler (6 Tahun):</strong> Untuk lulusan SD/MI bersamaan dengan jenjang SMP &amp; SMA Terpadu.</li>
          <li><strong>Program Intensif (4 Tahun):</strong> Untuk lulusan SMP/MTs yang masuk pada jenjang SMA Terpadu.</li>
          <li><strong>Bahasa Pengantar Bilingual:</strong> Pembiasaan aktif Bahasa Arab dan Bahasa Inggris di kelas dan asrama.</li>
          <li><strong>Pengabdian &amp; Praktik Mengajar:</strong> Santri kelas akhir (<em>Niha'i</em>) dibekali praktik mengajar (<em>Amaliyatut Tadris</em>) dan manajemen organisasi.</li>
        </ul>
      </div>
    </div>

    <!-- SMPT & SMAT -->
    <div class="cards-grid-2">
      <div class="card-panel" id="smpt" style="border-top:4px solid var(--emerald-800);">
        <span class="badge badge-success" style="margin-bottom:10px;">Terakreditasi A • Berdiri 2007</span>
        <h3 style="font-family:var(--font-serif);font-size:1.55rem;color:var(--emerald-900);">SMP Terpadu (SMPT) Darussalam</h3>
        <p>
          Jenjang pendidikan formal tingkat menengah pertama yang terintegrasi penuh dengan sistem asrama pondok.
          Santri mendapatkan ijazah resmi negara (Kemendikbudristek) sekaligus ijazah kepesantrenan.
        </p>
        <ul style="color:var(--text-muted);padding-left:18px;font-size:.93rem;display:flex;flex-direction:column;gap:6px;">
          <li>Kurikulum Merdeka / Nasional dipadukan dengan Dirosah Islamiyah.</li>
          <li>Pembinaan intensif dasar Bahasa Arab, Bahasa Inggris, dan Tahsin Al-Qur'an.</li>
          <li>Klub sains, matematika, literasi digital, dan kepemimpinan pelajar.</li>
        </ul>
        <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-primary btn-sm" style="margin-top:14px;">Daftar SMP Terpadu</a>
      </div>

      <div class="card-panel" id="smat" style="border-top:4px solid var(--gold-500);">
        <span class="badge badge-warning" style="margin-bottom:10px;">Terakreditasi A • Berdiri 2009</span>
        <h3 style="font-family:var(--font-serif);font-size:1.55rem;color:var(--emerald-900);">SMA Terpadu (SMAT) Darussalam</h3>
        <p>
          Jenjang menengah atas berasrama yang menyiapkan kader pemimpin umat berwawasan global serta siap
          melanjutkan studi ke PTN favorit, Universitas Islam Negeri, hingga Universitas Al-Azhar Mesir dan Timur Tengah.
        </p>
        <ul style="color:var(--text-muted);padding-left:18px;font-size:.93rem;display:flex;flex-direction:column;gap:6px;">
          <li>Bimbingan persiapan UTBK/SNBT dan seleksi Timur Tengah (TOAFL &amp; TOEFL).</li>
          <li>Pendalaman Kutubut Turats, Ushul Fiqh, Tafsir, Hadits, dan Retorika Dakwah.</li>
          <li>Pengalaman nyata berorganisasi di Organisasi Pelajar Pondok Pesantren Darussalam (OPPD).</li>
        </ul>
        <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-gold btn-sm" style="margin-top:14px;">Daftar SMA Terpadu</a>
      </div>
    </div>

    <!-- MAHAD ALY & PAUD -->
    <div class="cards-grid-2" id="mahad-aly">
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-building-columns"></i></div>
        <span class="edu-badge">Pendidikan Tinggi Pesantren</span>
        <h3>Ma'had Aly Darussalam</h3>
        <p>Lembaga pendidikan tinggi khas pesantren untuk pendalaman ilmu-ilmu keislaman (<em>tafaqquh fiddin</em>), pengkaderan ustadz/ustadzah, dan pengabdian pendidikan di lingkungan pondok dan masyarakat luas.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-children"></i></div>
        <span class="edu-badge">Pendidikan Usia Dini</span>
        <h3>PAUD Darussalam</h3>
        <p>Layanan pendidikan anak usia dini bernuansa islami untuk menanamkan kecintaan kepada Al-Qur'an, akhlak mulia, motorik, serta kemandirian sejak usia emas anak di sekitar lingkungan pesantren.</p>
      </div>
    </div>
  </div>
</section>

<!-- KURIKULUM UNGGULAN & TAHFIDZ -->
<section class="section bg-subtle" id="kurikulum">
  <div class="container">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-book-open-reader"></i> Pilar Kurikulum</span>
      <h2 class="section-title">Empat Pilar Keunggulan Kurikulum Darussalam</h2>
    </div>

    <div class="cards-grid-4">
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-book-quran"></i></div>
        <h3>Tahsin &amp; Tahfidz</h3>
        <p>Pembinaan makharijul huruf, tajwid, serta setoran hafalan Al-Qur'an harian yang terjadwal ba'da Subuh dan Maghrib.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-language"></i></div>
        <h3>Bilingual Arab-Inggris</h3>
        <p>Pemberian kosakata harian (<em>mufradat/vocabulary</em>), <em>muhadatsah</em>, dan latihan pidato tiga bahasa (<em>muhadhoroh</em>).</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-scroll"></i></div>
        <h3>Kajian Kitab Kuning</h3>
        <p>Kajian rutin kitab-kitab klasik mu'tabar bidang Nahwu, Shorof, Fiqih, Akhlak, Tauhid, dan Tafsir.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-laptop-code"></i></div>
        <h3>Sains &amp; Life Skill</h3>
        <p>Penguatan mata pelajaran umum, literasi komputer, kewirausahaan, serta keterampilan praktis abad 21.</p>
      </div>
    </div>
  </div>
</section>

<!-- JADWAL HARIAN & EKSTRAKURIKULER -->
<section class="section bg-white" id="ekskul">
  <div class="container split-grid" style="align-items:start;">
    <div>
      <span class="section-eyebrow"><i class="fa-regular fa-clock"></i> Disiplin 24 Jam</span>
      <h2 class="section-title">Jadwal Harian Santri</h2>
      <p>Kehidupan santri ditata secara disiplin dan seimbang antara ibadah, belajar, istirahat, dan pengembangan bakat.</p>

      <table class="clean-table">
        <thead>
          <tr><th>Waktu (WIB)</th><th>Kegiatan Santri</th></tr>
        </thead>
        <tbody>
          <tr><td><strong>03.30 – 05.30</strong></td><td>Qiyamul Lail, Shalat Subuh berjamaah, Halaqah Tahfidz &amp; Pemberian Kosakata</td></tr>
          <tr><td><strong>05.30 – 06.45</strong></td><td>Olahraga pagi, mandi, sarapan, dan persiapan masuk kelas</td></tr>
          <tr><td><strong>07.00 – 13.30</strong></td><td>Kegiatan Belajar Mengajar (KBM) KMI, SMP Terpadu &amp; SMA Terpadu (diselingi Dhuha &amp; Dzuhur)</td></tr>
          <tr><td><strong>13.30 – 15.15</strong></td><td>Makan siang, istirahat siang, dan persiapan Ashar</td></tr>
          <tr><td><strong>15.15 – 17.15</strong></td><td>Shalat Ashar berjamaah, Kajian Kitab Kuning / Ekstrakurikuler &amp; Olahraga</td></tr>
          <tr><td><strong>17.30 – 20.00</strong></td><td>Persiapan ke Masjid, Shalat Maghrib, Tadarus/Tahfidz, Makan malam &amp; Shalat Isya</td></tr>
          <tr><td><strong>20.00 – 21.45</strong></td><td>Belajar malam terpimpin (<em>Muwajjah</em>) / Latihan Pidato 3 Bahasa (<em>Muhadhoroh</em>)</td></tr>
          <tr><td><strong>22.00 – 03.30</strong></td><td>Istirahat malam di rayon asrama masing-masing</td></tr>
        </tbody>
      </table>
    </div>

    <div>
      <span class="section-eyebrow"><i class="fa-solid fa-medal"></i> Minat &amp; Bakat</span>
      <h2 class="section-title">Ekstrakurikuler &amp; Organisasi</h2>
      <p>Menyalurkan potensi kepemimpinan, seni islami, bahasa, dan olahraga santri melalui wadah resmi pesantren.</p>

      <div class="portrait-frame" style="margin-bottom:22px;">
        <img src="<?= e(url('assets/images/galeri/public-speaking-contest.jpg')) ?>" alt="Ekstrakurikuler Santri Darussalam" style="aspect-ratio:16/10;">
      </div>

      <div class="cards-grid-2" style="gap:14px;">
        <div class="step-card">
          <h4><i class="fa-solid fa-users-gear" style="color:var(--emerald-700);"></i> Kepemimpinan &amp; Bahasa</h4>
          <p>OPPD (Organisasi Pelajar), Pramuka, Pidato 3 Bahasa (Arab, Inggris, Indonesia), Jurnalistik &amp; Klub Debat.</p>
        </div>
        <div class="step-card">
          <h4><i class="fa-solid fa-futbol" style="color:var(--emerald-700);"></i> Olahraga &amp; Bela Diri</h4>
          <p>Sepak Bola/Futsal, Bola Voli, Bola Basket, Bulu Tangkis, Tenis Meja, dan Pencak Silat / Seni Bela Diri.</p>
        </div>
        <div class="step-card">
          <h4><i class="fa-solid fa-palette" style="color:var(--emerald-700);"></i> Seni &amp; Dakwah</h4>
          <p>Kaligrafi (Khat), Hadroh/Marawis, Tilawatil Qur'an (Qiro'ah), Nasyid, dan Teater Islami.</p>
        </div>
        <div class="step-card">
          <h4><i class="fa-solid fa-seedling" style="color:var(--emerald-700);"></i> Keterampilan (Life Skill)</h4>
          <p>Desain Grafis &amp; Multimedia, Komputer, Tata Boga/Kewirausahaan, dan Koperasi Santri.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
