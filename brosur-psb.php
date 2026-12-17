<?php
/**
 * Brosur Resmi Penerimaan Santri Baru (PSB) — Siap Cetak & Simpan PDF (A4)
 * Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 */
require_once __DIR__ . '/config/helpers.php';
$site = getSiteSettings();

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$psbUrl = $scheme . '://' . $host . url('psb.php#formulir');
$heroImage = !empty($site['hero_image']) ? $site['hero_image'] : 'assets/images/hero-campus.jpg';
$pimpinanImg = !empty($site['pimpinan_image']) ? $site['pimpinan_image'] : 'assets/images/pimpinan-pondok.png';
$hasCustomPimpinan = strtolower((string)pathinfo($pimpinanImg, PATHINFO_EXTENSION)) === 'png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brosur Resmi PSB <?= e($site['tahun_ajaran_psb']) ?> | <?= e($site['nama_pesantren']) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/images/logo.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <style>
    :root {
      --emerald-950: #06281d;
      --emerald-900: #083929;
      --emerald-800: #0b4f3a;
      --emerald-700: #0f6b4e;
      --emerald-50:  #f2f9f6;
      --gold-600:    #a67c24;
      --gold-500:    #c89b3c;
      --gold-400:    #e0b85a;
      --border:      #d7e2dc;
      --text:        #16241f;
      --muted:       #4e625b;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 22px 16px 48px;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: #e9f0ec;
      color: var(--text);
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* Toolbar Atas */
    .toolbar {
      max-width: 860px;
      margin: 0 auto 18px;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 12px 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      box-shadow: 0 6px 20px rgba(6, 40, 29, 0.06);
    }
    .toolbar-msg { font-size: 0.86rem; color: var(--muted); }
    .toolbar-btns { display: flex; gap: 10px; flex-wrap: wrap; }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 9px;
      font-size: 0.86rem;
      font-weight: 700;
      text-decoration: none;
      border: 1.5px solid transparent;
      cursor: pointer;
    }
    .btn-primary { background: var(--emerald-800); color: #fff; }
    .btn-gold { background: linear-gradient(135deg, var(--gold-500), var(--gold-600)); color: #fff; }
    .btn-outline { background: #fff; color: var(--emerald-800); border-color: var(--border); }

    /* Halaman Brosur A4 */
    .brochure-page {
      max-width: 860px;
      margin: 0 auto 24px;
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 20px 50px rgba(6, 40, 29, 0.14);
      border: 1px solid var(--border);
    }

    /* Cover Header */
    .cover-banner {
      position: relative;
      background: linear-gradient(125deg, var(--emerald-950) 0%, var(--emerald-800) 100%);
      color: #fff;
      padding: 28px 32px;
      overflow: hidden;
      border-bottom: 5px solid var(--gold-500);
    }
    .cover-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.22;
    }
    .cover-inner {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }
    .cover-brand {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 12px;
    }
    .cover-brand img { width: 58px; height: 58px; }
    .cover-arab {
      font-family: 'Amiri', serif;
      font-size: 1.35rem;
      color: #f4d382;
      line-height: 1.1;
    }
    .cover-title {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.9rem;
      margin: 4px 0 6px;
      line-height: 1.15;
      color: #fff;
    }
    .cover-title span { color: #f4d382; }
    .cover-sub {
      font-size: 0.88rem;
      color: rgba(255, 255, 255, 0.88);
      max-width: 540px;
      margin: 0 0 14px;
      line-height: 1.5;
    }
    .cover-pill {
      display: inline-block;
      background: rgba(224, 184, 90, 0.22);
      border: 1px solid #f4d382;
      color: #f4d382;
      padding: 5px 13px;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 700;
    }
    .cover-pimpinan {
      width: 150px;
      flex-shrink: 0;
      text-align: center;
      background: rgba(6, 40, 29, 0.65);
      border: 1.5px solid rgba(224, 184, 90, 0.45);
      border-radius: 12px;
      padding: 10px 8px 8px;
    }
    .cover-pimpinan img {
      width: 112px;
      height: 128px;
      object-fit: <?= $hasCustomPimpinan ? 'contain' : 'cover' ?>;
      object-position: bottom center;
      margin: 0 auto 6px;
      display: block;
    }
    .cover-pimpinan strong { display: block; font-size: 0.7rem; color: #fff; line-height: 1.25; }
    .cover-pimpinan span { display: block; font-size: 0.64rem; color: #f4d382; margin-top: 2px; }

    /* Content Pad */
    .pad { padding: 24px 30px 28px; }
    .sec-tag {
      display: inline-block;
      font-size: 0.7rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--emerald-800);
      background: var(--emerald-50);
      border: 1px solid #cce3d8;
      padding: 4px 11px;
      border-radius: 999px;
      margin-bottom: 8px;
    }
    h2.sec-h {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.3rem;
      color: var(--emerald-950);
      margin: 0 0 12px;
    }

    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }

    .mini-card {
      background: #fafcfa;
      border: 1px solid var(--border);
      border-top: 3px solid var(--emerald-800);
      border-radius: 10px;
      padding: 13px 14px;
    }
    .mini-card.gold { border-top-color: var(--gold-500); }
    .mini-card h4 { margin: 0 0 5px; font-size: 0.9rem; color: var(--emerald-950); }
    .mini-card p { margin: 0; font-size: 0.79rem; color: var(--muted); line-height: 1.5; }

    .panca-strip {
      background: var(--emerald-950);
      color: #fff;
      border-radius: 12px;
      padding: 14px 18px;
      margin: 18px 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }
    .panca-strip strong { color: #f4d382; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; }
    .panca-pills { display: flex; flex-wrap: wrap; gap: 7px; }
    .panca-pills span {
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(224, 184, 90, 0.35);
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 600;
    }

    .photo-strip {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      margin: 18px 0 4px;
    }
    .photo-strip figure {
      margin: 0;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid var(--border);
    }
    .photo-strip img { width: 100%; height: 112px; object-fit: cover; display: block; }
    .photo-strip figcaption {
      padding: 6px 8px;
      font-size: 0.73rem;
      font-weight: 700;
      color: var(--emerald-900);
      background: var(--emerald-50);
      text-align: center;
    }

    table.summary-fee {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.82rem;
      margin-bottom: 14px;
    }
    table.summary-fee th, table.summary-fee td {
      padding: 9px 10px;
      border: 1px solid var(--border);
      text-align: left;
    }
    table.summary-fee th { background: var(--emerald-900); color: #fff; font-weight: 700; }
    table.summary-fee td:not(:first-child) { font-weight: 700; color: var(--emerald-900); }

    .cta-bottom {
      margin-top: 18px;
      background: linear-gradient(125deg, var(--emerald-950) 0%, var(--emerald-800) 100%);
      color: #fff;
      border-radius: 12px;
      padding: 18px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
    }
    .cta-bottom h3 { margin: 0 0 6px; font-family: 'Playfair Display', Georgia, serif; font-size: 1.2rem; color: #f4d382; }
    .cta-bottom p { margin: 0; font-size: 0.8rem; color: rgba(255, 255, 255, 0.88); line-height: 1.5; }
    .qr-box {
      background: #fff;
      border-radius: 10px;
      padding: 8px;
      text-align: center;
      flex-shrink: 0;
    }
    #brosurQr img, #brosurQr canvas { width: 92px !important; height: 92px !important; display: block; margin: 0 auto; }
    .qr-box small { display: block; margin-top: 4px; font-size: 0.65rem; font-weight: 700; color: var(--emerald-950); }

    @page { size: A4 portrait; margin: 8mm; }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none !important; }
      .brochure-page { box-shadow: none; border: none; border-radius: 0; margin: 0; max-width: 100%; page-break-after: always; }
      .brochure-page:last-of-type { page-break-after: auto; }
    }
    @media (max-width: 680px) {
      .cover-inner, .cta-bottom { flex-direction: column; text-align: center; }
      .grid-2, .grid-3, .grid-4, .photo-strip { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <div class="toolbar-msg">
      <i class="fa-solid fa-file-pdf" style="color:#dc2626;"></i>
      <strong>Brosur Resmi PSB <?= e($site['tahun_ajaran_psb']) ?></strong> — Klik <em>Simpan PDF / Cetak</em> untuk mengunduh versi PDF.
    </div>
    <div class="toolbar-btns">
      <a href="<?= e(url('psb.php')) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
      <a href="<?= e(url('psb.php#formulir')) ?>" class="btn btn-gold"><i class="fa-solid fa-pen-to-square"></i> Daftar Online</a>
      <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-download"></i> Simpan PDF / Cetak</button>
    </div>
  </div>

  <!-- HALAMAN 1: PROFIL, JENJANG & KEUNGGULAN -->
  <div class="brochure-page">
    <div class="cover-banner">
      <img src="<?= e(url($heroImage)) ?>" alt="Kampus Darussalam" class="cover-bg">
      <div class="cover-inner">
        <div>
          <div class="cover-brand">
            <img src="<?= e(url('assets/images/logo.svg')) ?>" alt="Logo Darussalam">
            <div>
              <div class="cover-arab">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</div>
              <div style="font-size:.76rem;letter-spacing:.12em;text-transform:uppercase;color:#f4d382;font-weight:700;">
                Penerimaan Santri Baru (PSB) Tahun Ajaran <?= e($site['tahun_ajaran_psb']) ?>
              </div>
            </div>
          </div>
          <h1 class="cover-title">PONDOK PESANTREN <span>DARUSSALAM</span> RAJAPOLAH</h1>
          <p class="cover-sub">
            Mencetak kader umat unggul berprestasi berdasarkan Panca Jiwa Pondok dan Motto Pondok, berlandaskan Al-Qur'an &amp; As-Sunnah 'ala Manhaj Ahlussunnah wal Jama'ah.
          </p>
          <span class="cover-pill"><i class="fa-solid fa-bullhorn"></i> <?= e($site['gelombang_aktif']) ?></span>
        </div>
        <div class="cover-pimpinan">
          <img src="<?= e(url($pimpinanImg)) ?>" alt="Pimpinan Pondok">
          <strong><?= e($site['pimpinan']) ?></strong>
          <span>Pimpinan Pondok</span>
        </div>
      </div>
    </div>

    <div class="pad">
      <div class="panca-strip">
        <strong><i class="fa-solid fa-compass"></i> Panca Jiwa Pondok:</strong>
        <div class="panca-pills">
          <span>1. Keikhlasan</span>
          <span>2. Kesederhanaan</span>
          <span>3. Kemandirian</span>
          <span>4. Ukhuwah Islamiyah</span>
          <span>5. Kebebasan</span>
        </div>
      </div>

      <span class="sec-tag">Jenjang &amp; Unit Pendidikan</span>
      <h2 class="sec-h">Integrasi Pendidikan Modern KMI, Salafiyah &amp; Sekolah Formal</h2>
      <div class="grid-4" style="margin-bottom:18px;">
        <div class="mini-card">
          <h4>KMI (6 &amp; 4 Tahun)</h4>
          <p>Sistem modern ala Gontor dengan bahasa pengantar Arab &amp; Inggris aktif.</p>
        </div>
        <div class="mini-card gold">
          <h4>SMP Terpadu</h4>
          <p>Terakreditasi A. Memadukan kurikulum nasional, tahsin, dan pembinaan akhlak.</p>
        </div>
        <div class="mini-card gold">
          <h4>SMA Terpadu</h4>
          <p>Terakreditasi A. Siap lanjut ke PTN favorit, UIN, hingga Univ. Al-Azhar Mesir.</p>
        </div>
        <div class="mini-card">
          <h4>Ma'had Aly &amp; PAUD</h4>
          <p>Pengkaderan ulama tafaqquh fiddin serta pendidikan islami sejak usia dini.</p>
        </div>
      </div>

      <span class="sec-tag">4 Pilar Kurikulum &amp; Pembinaan</span>
      <div class="grid-2">
        <div class="mini-card">
          <h4><i class="fa-solid fa-book-quran" style="color:var(--emerald-700);"></i> Tahsin &amp; Tahfidz Al-Qur'an</h4>
          <p>Halaqah harian ba'da Subuh &amp; Maghrib dengan uji tasmi' berkala dan wisuda tahfidz.</p>
        </div>
        <div class="mini-card">
          <h4><i class="fa-solid fa-language" style="color:var(--emerald-700);"></i> Bilingual Arab – Inggris</h4>
          <p>Pembiasaan bahasa resmi asrama, kosakata harian, dan latihan pidato 3 bahasa (<em>Muhadhoroh</em>).</p>
        </div>
        <div class="mini-card">
          <h4><i class="fa-solid fa-scroll" style="color:var(--emerald-700);"></i> Kajian Kitab Kuning (Turats)</h4>
          <p>Kajian kitab klasik bidang Fiqih, Nahwu-Shorof, Tauhid, Akhlak, Tafsir, dan Hadits.</p>
        </div>
        <div class="mini-card">
          <h4><i class="fa-solid fa-medal" style="color:var(--emerald-700);"></i> Organisasi &amp; Ekstrakurikuler</h4>
          <p>OPPD, Pramuka, Olahraga (Futsal, Voli, Basket, Bela Diri), Kaligrafi, Hadroh, &amp; Multimedia.</p>
        </div>
      </div>

      <div class="photo-strip">
        <figure>
          <img src="<?= e(url('assets/images/berita/berita-panca-jiwa.jpg')) ?>" alt="Kajian Santri Darussalam">
          <figcaption>Kajian &amp; Pembinaan Santri</figcaption>
        </figure>
        <figure>
          <img src="<?= e(url('assets/images/galeri/masjid-ummahatul-muminin.jpg')) ?>" alt="Masjid Ummahatul Mu'minin">
          <figcaption>Masjid Ummahatul Mu'minin</figcaption>
        </figure>
        <figure>
          <img src="<?= e(url('assets/images/galeri/public-speaking-contest.jpg')) ?>" alt="Public Speaking Contest">
          <figcaption>Public Speaking 3 Bahasa</figcaption>
        </figure>
      </div>
    </div>
  </div>

  <!-- HALAMAN 2: BIAYA, BEASISWA, SYARAT & ALUR PSB -->
  <div class="brochure-page">
    <div class="pad">
      <span class="sec-tag">Estimasi Biaya Pendidikan <?= e($site['tahun_ajaran_psb']) ?></span>
      <h2 class="sec-h">Ringkasan Biaya Masuk &amp; Syahriah Bulanan</h2>

      <table class="summary-fee">
        <thead>
          <tr>
            <th>Jenjang Pendidikan</th>
            <th>Estimasi Biaya Awal (Daftar Ulang)</th>
            <th>Estimasi Syahriah / Bulan</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>SMP Terpadu (SMPT) + KMI</strong></td>
            <td>Rp 7.750.000</td>
            <td>Rp 1.200.000 / bulan</td>
          </tr>
          <tr>
            <td><strong>SMA Terpadu (SMAT) + KMI</strong></td>
            <td>Rp 8.200.000</td>
            <td>Rp 1.250.000 / bulan</td>
          </tr>
          <tr>
            <td><strong>KMI Intensif / Ma'had Aly</strong></td>
            <td>Rp 5.850.000</td>
            <td>Rp 1.050.000 / bulan</td>
          </tr>
        </tbody>
      </table>
      <p style="font-size:.76rem;color:var(--muted);margin:-6px 0 18px;">
        * Biaya bulanan sudah mencakup makan bergizi 3x sehari, asrama, SPP formal &amp; KMI, pembinaan tahfidz/bahasa, dan Poskestren. Tersedia skema angsuran daftar ulang &amp; potongan khusus alumni SMPT.
      </p>

      <div class="grid-2" style="margin-bottom:18px;">
        <div class="mini-card gold">
          <h4><i class="fa-solid fa-award" style="color:var(--gold-600);"></i> Program Beasiswa &amp; Keringanan</h4>
          <p>
            • <strong>Beasiswa Tahfidz</strong> (hafalan 5–30 juz mutqin, potongan hingga 100% SPP).<br>
            • <strong>Beasiswa Prestasi</strong> (juara OSN, KSM, MTQ, pidato/olahraga).<br>
            • <strong>Subsidi Yatim &amp; Dhuafa</strong> dari dana wakaf &amp; zakat umat.
          </p>
        </div>
        <div class="mini-card">
          <h4><i class="fa-regular fa-file-lines" style="color:var(--emerald-700);"></i> Persyaratan Berkas PSB</h4>
          <p>
            1. Mengisi formulir PSB Online di website resmi.<br>
            2. Pas Foto 3x4 (unggah digital &amp; cetak saat daftar ulang).<br>
            3. Fotokopi / Scan Kartu Keluarga (KK) &amp; Akta Kelahiran.<br>
            4. NISN / Fotokopi Rapor terakhir / Ijazah (menyusul).
          </p>
        </div>
      </div>

      <span class="sec-tag">Alur Pendaftaran Online</span>
      <div class="grid-3">
        <div class="mini-card">
          <h4>1. Daftar &amp; Upload Berkas</h4>
          <p>Isi biodata di portal PSB online dan unggah Pas Foto, KK, serta Akta Kelahiran.</p>
        </div>
        <div class="mini-card">
          <h4>2. Cetak Kartu &amp; Tes Seleksi</h4>
          <p>Cetak Kartu PSB (QR Code), konfirmasi WA Panitia, dan ikuti tes BTQ &amp; wawancara.</p>
        </div>
        <div class="mini-card">
          <h4>3. Pengumuman &amp; Daftar Ulang</h4>
          <p>Cek status kelulusan secara mandiri online lalu selesaikan daftar ulang &amp; masuk asrama.</p>
        </div>
      </div>

      <div class="cta-bottom">
        <div>
          <h3>Daftar Santri Baru Sekarang Juga!</h3>
          <p>
            <strong>Alamat:</strong> <?= e($site['alamat']) ?><br>
            <strong>WhatsApp / Panitia PSB:</strong> <?= e($site['telepon']) ?> &nbsp;|&nbsp; <strong>Email:</strong> <?= e($site['email']) ?><br>
            <strong>Website:</strong> www.darussalam-tasik.or.id &nbsp;|&nbsp; <strong>Layanan:</strong> Senin – Ahad, 08.00 – 16.00 WIB
          </p>
        </div>
        <div class="qr-box">
          <div id="brosurQr"></div>
          <small>Scan Daftar PSB</small>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const el = document.getElementById('brosurQr');
      if (el && typeof QRCode !== 'undefined') {
        new QRCode(el, {
          text: <?= json_encode($psbUrl, JSON_UNESCAPED_SLASHES) ?>,
          width: 96,
          height: 96,
          colorDark: '#06281d',
          colorLight: '#ffffff',
          correctLevel: QRCode.CorrectLevel.M
        });
      }
    });
  </script>
</body>
</html>
