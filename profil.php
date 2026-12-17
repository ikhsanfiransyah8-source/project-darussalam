<?php
require_once __DIR__ . '/config/helpers.php';
$site = getSiteSettings();
$pageTitle = 'Profil Pesantren';
$currentPage = 'profil';
$metaDesc = 'Profil lengkap Pondok Pesantren Darussalam Rajapolah Tasikmalaya: Sambutan Pimpinan, Visi & Misi, Panca Jiwa, Sejarah Singkat, Struktur Organisasi, dan Fasilitas.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span>Profil Pesantren</span>
    </div>
    <h1>Profil Pondok Pesantren Darussalam</h1>
    <p>Mengenal lebih dekat falsafah pendidikan, sejarah perjuangan wakaf, visi-misi, struktur kelembagaan, dan fasilitas kampus Darussalam Rajapolah Tasikmalaya.</p>
  </div>
</section>

<!-- Quick Anchor Pills -->
<div class="bg-white" style="border-bottom:1px solid var(--border);padding:16px 0;">
  <div class="container filter-pills">
    <a href="#sambutan" class="filter-pill">Sambutan Pimpinan</a>
    <a href="#visi-misi" class="filter-pill">Visi &amp; Misi</a>
    <a href="#panca-jiwa" class="filter-pill">Panca Jiwa &amp; Motto</a>
    <a href="#sejarah" class="filter-pill">Sejarah Singkat</a>
    <a href="#struktur" class="filter-pill">Identitas &amp; Struktur</a>
    <a href="#fasilitas" class="filter-pill">Fasilitas Ponpes</a>
  </div>
</div>

<!-- SAMBUTAN -->
<?php
$pimpinanImg = !empty($site['pimpinan_image']) ? $site['pimpinan_image'] : 'assets/images/pimpinan-pondok.png';
$isPngPimpinan = strtolower((string)pathinfo($pimpinanImg, PATHINFO_EXTENSION)) === 'png';
?>
<section class="section bg-white" id="sambutan">
  <div class="container split-grid">
    <div class="portrait-frame <?= $isPngPimpinan ? 'portrait-pimpinan' : '' ?>">
      <img src="<?= e(url($pimpinanImg)) ?>" alt="Dr. KH. Ahmad Deni Rustandi, M.Ag.">
      <div class="portrait-caption">
        <strong><?= e($site['pimpinan']) ?></strong>
        <span>Pendiri &amp; Pimpinan Pondok Pesantren Darussalam Rajapolah</span>
      </div>
    </div>

    <div>
      <span class="section-eyebrow"><i class="fa-solid fa-feather-pointed"></i> Sambutan Pengantar</span>
      <h2 class="section-title">Menjaga Amanah Wakaf &amp; Mencetak Kader Peradaban</h2>
      <p>
        Segala puji bagi Allah SWT yang telah melimpahkan nikmat iman, Islam, dan kesehatan kepada kita semua.
        Shalawat serta salam semoga senantiasa tercurah kepada junjungan alam Nabi Muhammad SAW, keluarga,
        sahabat, dan seluruh umatnya hingga akhir zaman.
      </p>
      <p>
        Pondok Pesantren Darussalam Rajapolah Tasikmalaya lahir dari tekad tulus untuk menghadirkan lembaga
        pendidikan Islam modern yang berakar kuat pada tradisi salafiyah dan nilai-nilai keikhlasan wakaf.
        Kami menyadari bahwa tantangan masa depan menuntut generasi muslim yang tidak hanya cakap secara intelektual
        dan fasih berbahasa internasional, melainkan juga kokoh aqidahnya, luhur budi pekertinya, serta mandiri jiwanya.
      </p>
      <div class="quote-box">
        “Pondok ini berdiri di atas dan untuk semua golongan, berpijak pada tanah wakaf umat, dengan cita-cita
        melahirkan alumni yang siap mengabdi di tengah masyarakat serta menjadi perekat persatuan umat dan bangsa.”
      </div>
      <p>
        Kami mengucapkan terima kasih kepada seluruh wali santri, para muwakif, alumni, serta masyarakat yang terus
        memberikan kepercayaan dan doa terbaik bagi kemajuan Pondok Pesantren Darussalam Rajapolah.
      </p>
    </div>
  </div>
</section>

<!-- VISI & MISI -->
<section class="section bg-subtle" id="visi-misi">
  <div class="container">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-bullseye"></i> Arah &amp; Tujuan Lembaga</span>
      <h2 class="section-title">Visi &amp; Misi Pondok Pesantren Darussalam</h2>
    </div>

    <div class="cards-grid-2">
      <div class="card-panel" style="border-top:4px solid var(--gold-500);">
        <span class="badge badge-warning" style="margin-bottom:12px;">VISI PONDOK</span>
        <h3 style="font-family:var(--font-serif);font-size:1.45rem;color:var(--emerald-900);margin-bottom:14px;">
          Menjadi Pesantren Unggul Berprestasi
        </h3>
        <p style="font-size:1.02rem;line-height:1.8;color:var(--text-main);">
          “Terwujudnya Pondok Pesantren Darussalam Rajapolah Tasikmalaya yang unggul berprestasi berdasarkan
          <strong>Panca Jiwa Pondok</strong> (Keikhlasan, Kesederhanaan, Kemandirian, Ukhuwah Islamiyah, Keterbukaan)
          dan <strong>Motto Pondok</strong> (Berbudi Tinggi, Berbadan Sehat, Berpengetahuan Luas dan Berpikiran Terbuka)
          dengan berlandaskan <strong>Al-Qur’an dan As-Sunnah ‘ala Manhaj Ahlussunnah wal Jama’ah</strong>.”
        </p>
      </div>

      <div class="card-panel" style="border-top:4px solid var(--emerald-800);">
        <span class="badge badge-success" style="margin-bottom:12px;">MISI PONDOK</span>
        <ol style="margin:0;padding-left:20px;display:flex;flex-direction:column;gap:10px;color:var(--text-muted);font-size:0.95rem;">
          <li>Melaksanakan kurikulum yang memadai dengan berbasis kepesantrenan.</li>
          <li>Mewujudkan pengembangan kurikulum pendidikan yang unggul dan adaptif.</li>
          <li>Melaksanakan kajian <em>Dirosah Islamiyah</em> dan Kajian <em>Kutubut Turats Al-Islamiyah</em>.</li>
          <li>Melaksanakan proses pembelajaran secara <em>bilingual</em> (Bahasa Arab dan Bahasa Inggris).</li>
          <li>Mewujudkan peningkatan prestasi akademik dan non-akademik di tingkat lokal, nasional, dan internasional.</li>
          <li>Membentuk santri/santriwati yang berkarakter kuat dan berakhlak mulia lahir batin.</li>
          <li>Mewujudkan santri yang siap guna di masyarakat serta alumni yang bertakwa dan berkualitas.</li>
          <li>Menjadi lembaga pendidikan Islam berkualitas di dalam maupun luar negeri yang berguna bagi Agama, Negara, dan Bangsa.</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- PANCA JIWA & MOTTO -->
<section class="section bg-emerald geo-pattern" id="panca-jiwa">
  <div class="container">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-heart"></i> Jiwa Pesantren</span>
      <h2 class="section-title">Panca Jiwa &amp; Motto Pondok</h2>
    </div>
    <div class="panca-grid">
      <div class="panca-card"><div class="panca-num">01</div><h3>Keikhlasan</h3><p>Menjadikan setiap aktivitas belajar, mengajar, dan berkhidmat murni karena Allah SWT.</p></div>
      <div class="panca-card"><div class="panca-num">02</div><h3>Kesederhanaan</h3><p>Sikap bersahaja yang melahirkan jiwa besar, tenang, tabah, dan tidak konsumtif.</p></div>
      <div class="panca-card"><div class="panca-num">03</div><h3>Kemandirian</h3><p>Santri berdikari dalam mengurus diri dan berlatih memimpin organisasi pelajar secara mandiri.</p></div>
      <div class="panca-card"><div class="panca-num">04</div><h3>Ukhuwah Islamiyah</h3><p>Suasana persaudaraan yang tulus dalam kehidupan asrama 24 jam tanpa sekat perbedaan.</p></div>
      <div class="panca-card"><div class="panca-num">05</div><h3>Kebebasan</h3><p>Berpikiran terbuka dan luas dalam memilih lapangan pengabdian di masyarakat.</p></div>
    </div>
    <div class="motto-bar">
      <div class="motto-bar-title">Motto Pondok:</div>
      <div class="motto-pills">
        <span class="motto-pill">Berbudi Tinggi</span>
        <span class="motto-pill">Berbadan Sehat</span>
        <span class="motto-pill">Berpengetahuan Luas</span>
        <span class="motto-pill">Berpikiran Terbuka</span>
      </div>
    </div>
  </div>
</section>

<!-- SEJARAH SINGKAT -->
<section class="section bg-white" id="sejarah">
  <div class="container">
    <div class="section-header">
      <span class="section-eyebrow"><i class="fa-solid fa-clock-rotate-left"></i> Jejak Langkah</span>
      <h2 class="section-title">Sejarah Singkat Pondok Pesantren Darussalam</h2>
      <p class="section-lead">Perjalanan inspiratif berdirinya pesantren dari tanah wakaf sederhana hingga menjadi salah satu lembaga pendidikan Islam terkemuka di Jawa Barat.</p>
    </div>

    <div class="timeline">
      <div class="timeline-item">
        <div class="timeline-year">2004 – 2006 • Rintisan Gagasan &amp; Tanah Wakaf</div>
        <h4>Semangat Membangkitkan Pendidikan Pesantren</h4>
        <p>Sepulang menimba ilmu dari Pondok Modern Darussalam Gontor (lulusan 1999) dan ISID Gontor (2002), Ustadz Ahmad Deni Rustandi bersama para tokoh pendiri (KH. Asep Dudung, H. Asep Nawawi Suherman, dan KH. Iing Badrudin) menggagas pendirian pesantren modern di atas tanah wakaf keluarga di Kampung Narunggul, Rajapolah yang awalnya berupa area persawahan dan kandang ayam.</p>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2007 • Berdirinya Pesantren &amp; SMP Terpadu</div>
        <h4>Operasional Resmi Pondok Pesantren Darussalam</h4>
        <p>Pondok Pesantren Darussalam Rajapolah resmi beroperasi pada tahun 2007 dengan sistem KMI ala Gontor yang dipadukan dengan pendirian SMP Terpadu (SMPT) Darussalam.</p>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2009 • Pembukaan SMA Terpadu Darussalam</div>
        <h4>Menuntaskan Pendidikan Menengah 6 Tahun</h4>
        <p>Untuk menjaga kesinambungan pembinaan kader santri selama 6 tahun penuh, dibuka jenjang SMA Terpadu (SMAT) Darussalam yang kini keduanya telah meraih predikat <strong>Terakreditasi A</strong>.</p>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2015 – Sekarang • Pengembangan Kawasan &amp; Cabang</div>
        <h4>Perluasan Wakaf &amp; Kiprah Alumni Global</h4>
        <p>Area lahan wakaf berkembang pesat dari sekitar 1.400 m² hingga mencapai lebih dari 31.010 m² (3,1 Ha) dilengkapi masjid representatif, asrama putra/putri, ruang kelas modern, PAUD, Ma'had Aly, serta pengembangan cabang Darussalam 2 Afiah dengan ribuan santri dan alumni di berbagai penjuru negeri dan mancanegara.</p>
      </div>
    </div>
  </div>
</section>

<!-- IDENTITAS & STRUKTUR -->
<section class="section bg-subtle" id="struktur">
  <div class="container">
    <div class="section-header">
      <span class="section-eyebrow"><i class="fa-solid fa-sitemap"></i> Identitas &amp; Kelembagaan</span>
      <h2 class="section-title">Identitas Pondok &amp; Struktur Organisasi</h2>
    </div>

    <div class="cards-grid-2">
      <div>
        <table class="clean-table">
          <thead>
            <tr><th colspan="2">Identitas Resmi Pondok Pesantren</th></tr>
          </thead>
          <tbody>
            <tr><td><strong>Nama Lembaga</strong></td><td>Pondok Pesantren Darussalam Rajapolah</td></tr>
            <tr><td><strong>Tahun Berdiri</strong></td><td>2007 M</td></tr>
            <tr><td><strong>Pimpinan Pondok</strong></td><td><?= e($site['pimpinan']) ?></td></tr>
            <tr><td><strong>Alamat Lengkap</strong></td><td><?= e($site['alamat']) ?></td></tr>
            <tr><td><strong>Luas Lahan Wakaf</strong></td><td>&plusmn; 31.010 m&sup2; (3,1 Hektar)</td></tr>
            <tr><td><strong>Telepon / WhatsApp</strong></td><td><?= e($site['telepon']) ?></td></tr>
            <tr><td><strong>Email Resmi</strong></td><td><?= e($site['email']) ?></td></tr>
            <tr><td><strong>Website</strong></td><td>www.darussalam-tasik.or.id</td></tr>
          </tbody>
        </table>
      </div>

      <div class="card-panel">
        <h3 style="color:var(--emerald-900);margin-bottom:14px;">Struktur Kelembagaan Utama</h3>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="padding:14px;border-radius:10px;background:var(--emerald-50);border-left:4px solid var(--emerald-800);">
            <strong>Badan Wakaf Pondok Pesantren Darussalam</strong>
            <p style="margin:3px 0 0;font-size:.86rem;">Lembaga tertinggi penjaga amanah wakaf, arah kebijakan strategis, dan keberlanjutan pesantren.</p>
          </div>
          <div style="padding:14px;border-radius:10px;background:var(--gold-100);border-left:4px solid var(--gold-600);">
            <strong>Pimpinan Pondok — Dr. KH. Ahmad Deni Rustandi, M.Ag.</strong>
            <p style="margin:3px 0 0;font-size:.86rem;">Pemegang mandat pengelolaan harian, pengasuhan santri, dan pembinaan kader pendidik.</p>
          </div>
          <div style="padding:14px;border-radius:10px;background:var(--bg-subtle);border-left:4px solid var(--emerald-700);">
            <strong>Lembaga Pendidikan &amp; Pengasuhan</strong>
            <p style="margin:3px 0 0;font-size:.86rem;">Direktorat KMI, Kepala SMP Terpadu, Kepala SMA Terpadu, Mudir Ma'had Aly, PAUD, serta Bagian Pengasuhan Santri &amp; OPPD.</p>
          </div>
          <div style="padding:14px;border-radius:10px;background:var(--bg-subtle);border-left:4px solid var(--emerald-600);">
            <strong>Unit Usaha Mandiri &amp; Kesejahteraan</strong>
            <p style="margin:3px 0 0;font-size:.86rem;">Koperasi Pesantren (Kopontren), Dapur Umum, Pos Kesehatan Pesantren (Poskestren), dan Unit Wakaf Produktif.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FASILITAS PONPES -->
<section class="section bg-white" id="fasilitas">
  <div class="container">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-building"></i> Sarana &amp; Prasarana</span>
      <h2 class="section-title">Fasilitas Penunjang Kehidupan Santri</h2>
      <p class="section-lead">Lingkungan belajar berasrama yang bersih, aman, nyaman, dan kondusif selama 24 jam.</p>
    </div>

    <div class="cards-grid-4">
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-mosque"></i></div>
        <h3>Masjid Jami Representatif</h3>
        <p>Pusat ibadah shalat berjamaah, kajian kitab kuning, halaqah tahfidz, dan pembinaan ruhani santri.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-bed"></i></div>
        <h3>Asrama Putra &amp; Putri Terpisah</h3>
        <p>Gedung rayon asrama yang bersih, tertib, dan didampingi wali kamar (musyrif/musyrifah) 24 jam.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
        <h3>Ruang Kelas &amp; Lab Komputer</h3>
        <p>Gedung belajar modern, laboratorium komputer, perpustakaan islami, dan sarana multimedia.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-heart-pulse"></i></div>
        <h3>Poskestren &amp; Dapur Umum</h3>
        <p>Klinik kesehatan santri (Poskestren), dapur umum higienis dengan menu bergizi, serta koperasi santri.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-basketball"></i></div>
        <h3>Sarana Olahraga Lengkap</h3>
        <p>Lapangan sepak bola/futsal, bola basket, bola voli, bulu tangkis, tenis meja, dan arena bela diri.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-microphone-lines"></i></div>
        <h3>Auditorium &amp; Aula Pertemuan</h3>
        <p>Ruang serbaguna untuk latihan pidato 3 bahasa (Muhadhoroh), seminar, dan pertemuan wali santri.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-book-open"></i></div>
        <h3>Perpustakaan &amp; Literasi</h3>
        <p>Koleksi kitab turats, literatur Arab-Inggris, buku pelajaran nasional, dan ruang baca tenang.</p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h3>Keamanan &amp; Lingkungan Asri</h3>
        <p>Sistem keamanan terpadu 24 jam di kawasan hijau Rajapolah Tasikmalaya yang sejuk dan asri.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
