<?php
/**
 * Halaman Cetak / Simpan PDF Kartu Bukti Pendaftaran Santri Baru (PSB)
 * Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 */
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$site = getSiteSettings();

$isAdmin = !empty($_SESSION['admin_user']);
$row = null;

if ($isAdmin && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM `psb_pendaftar` WHERE `id` = ? LIMIT 1");
    $stmt->execute([(int)$_GET['id']]);
    $row = $stmt->fetch();
} else {
    $no   = trim((string)($_GET['no'] ?? ''));
    $nisn = trim((string)($_GET['nisn'] ?? ''));
    if ($no !== '' && $nisn !== '') {
        $stmt = $pdo->prepare("SELECT * FROM `psb_pendaftar` WHERE `no_pendaftaran` = ? AND `nisn` = ? LIMIT 1");
        $stmt->execute([$no, $nisn]);
        $row = $stmt->fetch();
    }
}

if (!$row) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Kartu PSB Tidak Ditemukan</title>
      <link rel="stylesheet" href="<?= e(url('assets/css/style.css?v=8')) ?>">
    </head>
    <body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px;">
      <div class="card-panel" style="max-width:520px;text-align:center;">
        <h2 style="color:var(--emerald-900);margin-bottom:10px;">Data Kartu PSB Tidak Ditemukan</h2>
        <p>Pastikan Anda mengakses kartu melalui tautan resmi dengan Nomor Pendaftaran dan NISN yang sesuai.</p>
        <a href="<?= e(url('psb.php#cek-status')) ?>" class="btn btn-primary btn-sm">Cek Status PSB</a>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Bangun URL verifikasi untuk QR Code
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$verifyUrl = $scheme . '://' . $host . url('psb.php?cek=' . urlencode($row['no_pendaftaran'])) . '#cek-status';

$hasFoto = !empty($row['berkas_foto']) && file_exists(__DIR__ . '/' . $row['berkas_foto']);
$hasKk   = !empty($row['berkas_kk']) && file_exists(__DIR__ . '/' . $row['berkas_kk']);
$hasAkta = !empty($row['berkas_akta']) && file_exists(__DIR__ . '/' . $row['berkas_akta']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kartu Bukti Pendaftaran PSB - <?= e($row['no_pendaftaran']) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/images/logo.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <style>
    :root {
      --emerald-950: #06281d;
      --emerald-900: #083929;
      --emerald-800: #0b4f3a;
      --gold-600: #a67c24;
      --gold-500: #c89b3c;
      --border: #d7e2dc;
      --text: #16241f;
      --muted: #50635c;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 24px 16px 48px;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: #eef3f0;
      color: var(--text);
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* Toolbar Atas (sembunyi saat cetak) */
    .print-toolbar {
      max-width: 820px;
      margin: 0 auto 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 12px 18px;
      box-shadow: 0 6px 20px rgba(6, 40, 29, 0.06);
    }
    .toolbar-info { font-size: 0.88rem; color: var(--muted); }
    .toolbar-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 9px;
      font-size: 0.88rem;
      font-weight: 700;
      text-decoration: none;
      border: 1.5px solid transparent;
      cursor: pointer;
    }
    .btn-primary { background: var(--emerald-800); color: #fff; }
    .btn-primary:hover { background: var(--emerald-900); }
    .btn-outline { background: #fff; color: var(--emerald-800); border-color: var(--border); }
    .btn-outline:hover { background: #f2f8f5; }

    /* Lembar Kartu A4 */
    .sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 18px 45px rgba(6, 40, 29, 0.12);
      border: 1px solid var(--border);
      overflow: hidden;
    }

    /* Kop Surat */
    .kop {
      background: linear-gradient(125deg, var(--emerald-950) 0%, var(--emerald-800) 100%);
      color: #fff;
      padding: 22px 30px;
      display: flex;
      align-items: center;
      gap: 18px;
      border-bottom: 4px solid var(--gold-500);
    }
    .kop img { width: 68px; height: 68px; flex-shrink: 0; }
    .kop-text { flex: 1; }
    .kop-sub {
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.14em;
      color: #f4d382;
      font-weight: 700;
    }
    .kop h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.48rem;
      margin: 2px 0 4px;
      color: #fff;
      letter-spacing: 0.02em;
    }
    .kop-addr {
      font-size: 0.78rem;
      color: rgba(255, 255, 255, 0.86);
      line-height: 1.45;
    }

    /* Isi Kartu */
    .sheet-body { padding: 26px 30px 30px; }

    .card-title-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      padding-bottom: 16px;
      margin-bottom: 22px;
      border-bottom: 2px dashed var(--border);
    }
    .card-title-bar h2 {
      margin: 0 0 3px;
      font-size: 1.15rem;
      color: var(--emerald-950);
      letter-spacing: 0.02em;
    }
    .card-title-bar small { color: var(--muted); font-size: 0.84rem; }
    .reg-number-box {
      background: #f2f9f6;
      border: 1.5px solid var(--emerald-800);
      border-radius: 10px;
      padding: 9px 16px;
      text-align: right;
    }
    .reg-number-box span { display: block; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); font-weight: 700; }
    .reg-number-box strong { font-size: 1.15rem; color: var(--emerald-900); letter-spacing: 0.04em; }

    .main-grid {
      display: grid;
      grid-template-columns: 1fr 190px;
      gap: 24px;
      align-items: start;
    }

    table.bio-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.88rem;
    }
    table.bio-table td {
      padding: 7px 6px;
      border-bottom: 1px solid #edf2ef;
      vertical-align: top;
    }
    table.bio-table td.lbl {
      width: 175px;
      color: var(--muted);
      font-weight: 600;
    }
    table.bio-table td.sep { width: 12px; color: var(--muted); }
    table.bio-table td.val { color: var(--text); font-weight: 600; }

    .status-pill {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 700;
      background: #dcfce7;
      color: #166534;
    }
    .status-pill.pending { background: #fef3c7; color: #92400e; }
    .status-pill.info { background: #dbeafe; color: #1e40af; }
    .status-pill.danger { background: #fee2e2; color: #991b1b; }

    /* Kolom Foto & QR */
    .side-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
    }
    .photo-box {
      width: 144px;
      height: 186px;
      border: 2px solid var(--emerald-800);
      border-radius: 10px;
      overflow: hidden;
      background: #f5f8f6;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: var(--muted);
      font-size: 0.78rem;
      padding: 6px;
    }
    .photo-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 6px;
    }
    .qr-card {
      width: 144px;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 10px;
      text-align: center;
      background: #fafcfa;
    }
    #psbQrCode {
      display: flex;
      justify-content: center;
      margin-bottom: 6px;
    }
    #psbQrCode img, #psbQrCode canvas {
      width: 108px !important;
      height: 108px !important;
    }
    .qr-card small {
      display: block;
      font-size: 0.68rem;
      color: var(--muted);
      line-height: 1.3;
    }

    /* Checklist Berkas & Catatan */
    .checklist-grid {
      margin-top: 22px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .info-box {
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 14px 16px;
      background: #fafcfa;
      font-size: 0.82rem;
    }
    .info-box h4 {
      margin: 0 0 8px;
      font-size: 0.84rem;
      color: var(--emerald-900);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .check-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .check-list li { display: flex; align-items: center; gap: 7px; }
    .ok-ic { color: #059669; }
    .no-ic { color: #d97706; }

    /* Tanda Tangan */
    .sign-grid {
      margin-top: 28px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      text-align: center;
      font-size: 0.84rem;
    }
    .sign-space { height: 58px; }
    .sign-line {
      display: inline-block;
      min-width: 195px;
      border-top: 1px solid var(--text);
      padding-top: 5px;
      font-weight: 700;
    }

    .card-footer-note {
      margin-top: 22px;
      padding-top: 12px;
      border-top: 1px solid var(--border);
      font-size: 0.74rem;
      color: var(--muted);
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
    }

    @page {
      size: A4 portrait;
      margin: 10mm;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .print-toolbar { display: none !important; }
      .sheet { box-shadow: none; border: none; border-radius: 0; max-width: 100%; }
    }
    @media (max-width: 680px) {
      .kop { flex-direction: column; text-align: center; padding: 18px; }
      .sheet-body { padding: 18px; }
      .main-grid, .checklist-grid, .sign-grid { grid-template-columns: 1fr; }
      .side-box { flex-direction: row; justify-content: center; }
    }
  </style>
</head>
<body>
  <div class="print-toolbar">
    <div class="toolbar-info">
      <i class="fa-solid fa-circle-info" style="color:var(--emerald-800);"></i>
      Pilih <strong>Save as PDF / Simpan sebagai PDF</strong> pada dialog cetak untuk menyimpan file PDF.
    </div>
    <div class="toolbar-actions">
      <a href="<?= $isAdmin ? e(url('admin/psb.php')) : e(url('psb.php?cek=' . urlencode($row['no_pendaftaran']) . '#cek-status')) ?>" class="btn btn-outline">
        <i class="fa-solid fa-arrow-left"></i> Kembali
      </a>
      <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
      </button>
    </div>
  </div>

  <div class="sheet">
    <div class="kop">
      <img src="<?= e(url('assets/images/logo.svg')) ?>" alt="Logo Darussalam">
      <div class="kop-text">
        <div class="kop-sub">Panitia Penerimaan Santri Baru (PSB) • Tahun Ajaran <?= e($site['tahun_ajaran_psb']) ?></div>
        <h1>PONDOK PESANTREN DARUSSALAM RAJAPOLAH</h1>
        <div class="kop-addr">
          <?= e($site['alamat']) ?><br>
          WhatsApp / Telp: <?= e($site['telepon']) ?> &nbsp;|&nbsp; Email: <?= e($site['email']) ?> &nbsp;|&nbsp; www.darussalam-tasik.or.id
        </div>
      </div>
    </div>

    <div class="sheet-body">
      <div class="card-title-bar">
        <div>
          <h2>KARTU BUKTI PENDAFTARAN SANTRI BARU</h2>
          <small><?= e($row['gelombang']) ?> • Dicetak pada <?= e(formatTanggalIndo(date('Y-m-d'))) ?></small>
        </div>
        <div class="reg-number-box">
          <span>Nomor Pendaftaran</span>
          <strong><?= e($row['no_pendaftaran']) ?></strong>
        </div>
      </div>

      <div class="main-grid">
        <table class="bio-table">
          <tr>
            <td class="lbl">Nama Lengkap</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['nama_lengkap']) ?></td>
          </tr>
          <tr>
            <td class="lbl">NISN</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['nisn']) ?></td>
          </tr>
          <tr>
            <td class="lbl">Jenis Kelamin</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['jenis_kelamin']) ?></td>
          </tr>
          <tr>
            <td class="lbl">Tempat, Tanggal Lahir</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['tempat_lahir']) ?>, <?= e(formatTanggalIndo($row['tanggal_lahir'])) ?></td>
          </tr>
          <tr>
            <td class="lbl">Jenjang Tujuan</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['jenjang']) ?></td>
          </tr>
          <tr>
            <td class="lbl">Asal Sekolah</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['asal_sekolah']) ?></td>
          </tr>
          <tr>
            <td class="lbl">Nama Ayah / Ibu</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['nama_ayah']) ?> / <?= e($row['nama_ibu']) ?></td>
          </tr>
          <tr>
            <td class="lbl">No. WhatsApp Wali</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['no_whatsapp']) ?></td>
          </tr>
          <tr>
            <td class="lbl">Alamat Domisili</td>
            <td class="sep">:</td>
            <td class="val"><?= e($row['alamat_lengkap']) ?></td>
          </tr>
          <tr>
            <td class="lbl">Tanggal Mendaftar</td>
            <td class="sep">:</td>
            <td class="val"><?= e(formatTanggalIndo($row['created_at'])) ?></td>
          </tr>
          <tr>
            <td class="lbl">Status Seleksi</td>
            <td class="sep">:</td>
            <td class="val">
              <?php
                $stClass = 'pending';
                if (in_array($row['status_pendaftaran'], ['Lulus Seleksi', 'Daftar Ulang'], true)) $stClass = '';
                elseif ($row['status_pendaftaran'] === 'Terverifikasi') $stClass = 'info';
                elseif ($row['status_pendaftaran'] === 'Tidak Lulus') $stClass = 'danger';
              ?>
              <span class="status-pill <?= $stClass ?>"><?= e($row['status_pendaftaran']) ?></span>
            </td>
          </tr>
        </table>

        <div class="side-box">
          <div class="photo-box">
            <?php if ($hasFoto): ?>
              <img src="<?= e(url($row['berkas_foto'])) ?>" alt="Pas Foto <?= e($row['nama_lengkap']) ?>">
            <?php else: ?>
              <div>
                <i class="fa-regular fa-user" style="font-size:2rem;display:block;margin-bottom:6px;opacity:.5;"></i>
                Pas Foto<br>3 &times; 4 cm
              </div>
            <?php endif; ?>
          </div>

          <div class="qr-card">
            <div id="psbQrCode"></div>
            <small>Scan QR untuk cek status PSB online</small>
          </div>
        </div>
      </div>

      <div class="checklist-grid">
        <div class="info-box">
          <h4>Status Berkas Digital</h4>
          <ul class="check-list">
            <li>
              <i class="fa-solid <?= $hasFoto ? 'fa-circle-check ok-ic' : 'fa-clock no-ic' ?>"></i>
              <span>Pas Foto Calon Santri (3x4): <strong><?= $hasFoto ? 'Terunggah' : 'Belum diunggah' ?></strong></span>
            </li>
            <li>
              <i class="fa-solid <?= $hasKk ? 'fa-circle-check ok-ic' : 'fa-clock no-ic' ?>"></i>
              <span>Scan Kartu Keluarga (KK): <strong><?= $hasKk ? 'Terunggah' : 'Belum diunggah' ?></strong></span>
            </li>
            <li>
              <i class="fa-solid <?= $hasAkta ? 'fa-circle-check ok-ic' : 'fa-clock no-ic' ?>"></i>
              <span>Scan Akta Kelahiran: <strong><?= $hasAkta ? 'Terunggah' : 'Belum diunggah' ?></strong></span>
            </li>
          </ul>
        </div>

        <div class="info-box">
          <h4>Ketentuan &amp; Catatan Panitia</h4>
          <?php if (!empty($row['catatan_panitia'])): ?>
            <p style="margin:0 0 6px;color:var(--emerald-900);font-weight:600;"><?= e($row['catatan_panitia']) ?></p>
          <?php endif; ?>
          <p style="margin:0;color:var(--muted);line-height:1.5;">
            Harap membawa kartu bukti ini beserta fotokopi berkas asli (KK, Akta, NISN/Rapor) saat mengikuti tes seleksi masuk dan daftar ulang di Sekretariat Pondok Pesantren Darussalam Rajapolah.
          </p>
        </div>
      </div>

      <div class="sign-grid">
        <div>
          <div>Orang Tua / Wali Santri,</div>
          <div class="sign-space"></div>
          <div class="sign-line"><?= e($row['nama_ayah']) ?></div>
        </div>
        <div>
          <div>Tasikmalaya, <?= e(formatTanggalIndo(date('Y-m-d'))) ?><br>Panitia PSB Darussalam Rajapolah,</div>
          <div class="sign-space"></div>
          <div class="sign-line">Sekretariat PSB</div>
        </div>
      </div>

      <div class="card-footer-note">
        <span>Dokumen resmi diterbitkan otomatis oleh Sistem PSB Online Ponpes Darussalam Tasikmalaya.</span>
        <span>ID: <?= e($row['no_pendaftaran']) ?></span>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const qrEl = document.getElementById('psbQrCode');
      if (qrEl && typeof QRCode !== 'undefined') {
        new QRCode(qrEl, {
          text: <?= json_encode($verifyUrl, JSON_UNESCAPED_SLASHES) ?>,
          width: 112,
          height: 112,
          colorDark: '#06281d',
          colorLight: '#ffffff',
          correctLevel: QRCode.CorrectLevel.M
        });
      }
    });
  </script>
</body>
</html>
