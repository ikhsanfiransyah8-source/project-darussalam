<?php
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$site = getSiteSettings();
$pageTitle = 'Pendaftaran Santri Baru (PSB Online)';
$currentPage = 'psb';

$errors = [];
$successData = null;
$uploadMsg = '';
$uploadErr = '';
$old = [];

// 1. Proses Submit Formulir Pendaftaran PSB + Berkas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'daftar_psb') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $fields = [
            'nama_lengkap', 'nisn', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
            'jenjang', 'asal_sekolah', 'nama_ayah', 'nama_ibu', 'no_whatsapp', 'email', 'alamat_lengkap'
        ];
        foreach ($fields as $f) {
            $old[$f] = trim((string)($_POST[$f] ?? ''));
        }

        if ($old['nama_lengkap'] === '') $errors[] = 'Nama lengkap calon santri wajib diisi.';
        if (!preg_match('/^[0-9]{6,20}$/', $old['nisn'])) $errors[] = 'NISN harus berupa angka 6–20 digit.';
        if (!in_array($old['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) $errors[] = 'Pilih jenis kelamin yang valid.';
        if ($old['tempat_lahir'] === '' || $old['tanggal_lahir'] === '') $errors[] = 'Tempat dan tanggal lahir wajib diisi.';
        if (!in_array($old['jenjang'], ['SMP Terpadu', 'SMA Terpadu', 'KMI Intensif', "Ma'had Aly"], true)) $errors[] = 'Pilih jenjang pendidikan yang dituju.';
        if ($old['asal_sekolah'] === '') $errors[] = 'Asal sekolah wajib diisi.';
        if ($old['nama_ayah'] === '' || $old['nama_ibu'] === '') $errors[] = 'Nama ayah dan ibu wajib diisi.';
        if (!preg_match('/^[0-9+\-\s]{9,20}$/', $old['no_whatsapp'])) $errors[] = 'Nomor WhatsApp orang tua/wali tidak valid.';
        if ($old['alamat_lengkap'] === '') $errors[] = 'Alamat lengkap wajib diisi.';

        // Validasi & unggah berkas jika disertakan
        $upFoto = ['ok' => true, 'path' => null];
        $upKk   = ['ok' => true, 'path' => null];
        $upAkta = ['ok' => true, 'path' => null];

        if (empty($errors)) {
            $upFoto = handlePsbDocumentUpload('berkas_foto', 'foto', false, 3);
            if (!$upFoto['ok']) $errors[] = $upFoto['error'];

            $upKk = handlePsbDocumentUpload('berkas_kk', 'kk', true, 4);
            if (!$upKk['ok']) $errors[] = $upKk['error'];

            $upAkta = handlePsbDocumentUpload('berkas_akta', 'akta', true, 4);
            if (!$upAkta['ok']) $errors[] = $upAkta['error'];
        }

        if (empty($errors)) {
            $year = date('Y');
            $lastId = (int)$pdo->query("SELECT COALESCE(MAX(`id`), 0) FROM `psb_pendaftar`")->fetchColumn();
            $noPendaftaran = sprintf('PSB-%s-%04d', $year, $lastId + 1);

            $ins = $pdo->prepare(
                "INSERT INTO `psb_pendaftar`
                (`no_pendaftaran`, `nama_lengkap`, `nisn`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`,
                 `jenjang`, `asal_sekolah`, `nama_ayah`, `nama_ibu`, `no_whatsapp`, `email`, `alamat_lengkap`,
                 `gelombang`, `berkas_foto`, `berkas_kk`, `berkas_akta`)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $ins->execute([
                $noPendaftaran,
                $old['nama_lengkap'],
                $old['nisn'],
                $old['jenis_kelamin'],
                $old['tempat_lahir'],
                $old['tanggal_lahir'],
                $old['jenjang'],
                $old['asal_sekolah'],
                $old['nama_ayah'],
                $old['nama_ibu'],
                $old['no_whatsapp'],
                $old['email'] ?: null,
                $old['alamat_lengkap'],
                $site['gelombang_aktif'],
                $upFoto['path'],
                $upKk['path'],
                $upAkta['path']
            ]);

            $successData = [
                'no_pendaftaran' => $noPendaftaran,
                'nisn'           => $old['nisn'],
                'nama_lengkap'   => $old['nama_lengkap'],
                'jenjang'        => $old['jenjang'],
            ];
            $old = [];
        }
    }
}

// 2. Proses Unggah / Lengkapi Berkas Susulan dari Panel Cek Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'upload_berkas_susulan') {
    $noSusulan   = trim((string)($_POST['no_pendaftaran'] ?? ''));
    $nisnSusulan = trim((string)($_POST['nisn'] ?? ''));
    $_GET['cek'] = $noSusulan;

    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $uploadErr = 'Sesi formulir tidak valid. Silakan coba lagi.';
    } else {
        $chk = $pdo->prepare("SELECT * FROM `psb_pendaftar` WHERE `no_pendaftaran` = ? AND `nisn` = ? LIMIT 1");
        $chk->execute([$noSusulan, $nisnSusulan]);
        $target = $chk->fetch();

        if (!$target) {
            $uploadErr = 'Data pendaftaran tidak cocok.';
        } else {
            $upFoto = handlePsbDocumentUpload('berkas_foto', 'foto', false, 3);
            $upKk   = handlePsbDocumentUpload('berkas_kk', 'kk', true, 4);
            $upAkta = handlePsbDocumentUpload('berkas_akta', 'akta', true, 4);

            $uErrs = [];
            if (!$upFoto['ok']) $uErrs[] = $upFoto['error'];
            if (!$upKk['ok']) $uErrs[] = $upKk['error'];
            if (!$upAkta['ok']) $uErrs[] = $upAkta['error'];

            if (!empty($uErrs)) {
                $uploadErr = implode(' ', $uErrs);
            } elseif (!$upFoto['uploaded'] && !$upKk['uploaded'] && !$upAkta['uploaded']) {
                $uploadErr = 'Pilih minimal satu berkas untuk diunggah.';
            } else {
                $newFoto = $upFoto['uploaded'] ? $upFoto['path'] : $target['berkas_foto'];
                $newKk   = $upKk['uploaded'] ? $upKk['path'] : $target['berkas_kk'];
                $newAkta = $upAkta['uploaded'] ? $upAkta['path'] : $target['berkas_akta'];

                $pdo->prepare("UPDATE `psb_pendaftar` SET `berkas_foto` = ?, `berkas_kk` = ?, `berkas_akta` = ? WHERE `id` = ?")
                    ->execute([$newFoto, $newKk, $newAkta, $target['id']]);
                $uploadMsg = 'Berkas persyaratan berhasil diunggah dan tersimpan di kartu PSB Anda.';
            }
        }
    }
}

// 3. Proses Cek Status Pendaftaran
$cekQuery = trim($_GET['cek'] ?? '');
$cekResult = null;
$cekNotFound = false;
if ($cekQuery !== '') {
    $stmt = $pdo->prepare("SELECT * FROM `psb_pendaftar` WHERE `no_pendaftaran` = ? OR `nisn` = ? ORDER BY `id` DESC LIMIT 1");
    $stmt->execute([$cekQuery, $cekQuery]);
    $cekResult = $stmt->fetch();
    if (!$cekResult) {
        $cekNotFound = true;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span>PSB Online</span>
    </div>
    <h1>Penerimaan Santri Baru (PSB) <?= e($site['tahun_ajaran_psb']) ?></h1>
    <p>Portal resmi pendaftaran daring calon santri baru SMP Terpadu, SMA Terpadu, KMI Intensif, dan Ma'had Aly Pondok Pesantren Darussalam Rajapolah Tasikmalaya.</p>
  </div>
</section>

<!-- Quick Anchor Pills -->
<div class="bg-white" style="border-bottom:1px solid var(--border);padding:15px 0;">
  <div class="container filter-pills">
    <a href="#formulir" class="filter-pill">Formulir Pendaftaran</a>
    <a href="#cek-status" class="filter-pill">Cek Status &amp; Cetak Kartu</a>
    <a href="#biaya" class="filter-pill">Rincian Biaya Pendidikan</a>
    <a href="#beasiswa" class="filter-pill">Beasiswa &amp; Keringanan</a>
    <a href="#faq" class="filter-pill">FAQ (Tanya Jawab)</a>
    <a href="<?= e(url('brosur-psb.php')) ?>" target="_blank" class="filter-pill active"><i class="fa-solid fa-file-pdf"></i> Unduh Brosur PSB (PDF)</a>
  </div>
</div>

<!-- INFO RINGKAS & SYARAT -->
<section class="section-sm bg-white" style="border-bottom:1px solid var(--border);">
  <div class="container cards-grid-3">
    <div class="step-card">
      <div class="step-num"><i class="fa-regular fa-calendar-check"></i></div>
      <h4>Gelombang Aktif</h4>
      <p><strong><?= e($site['gelombang_aktif']) ?></strong><br>Pendaftaran dilayani setiap hari secara online 24 jam.</p>
    </div>
    <div class="step-card">
      <div class="step-num"><i class="fa-regular fa-file-lines"></i></div>
      <h4>Berkas Persyaratan</h4>
      <p>Unggah langsung <strong>Pas Foto 3x4</strong>, <strong>Kartu Keluarga (KK)</strong>, dan <strong>Akta Kelahiran</strong> (JPG/PNG/PDF), atau lengkapi susulan lewat Cek Status.</p>
    </div>
    <div class="step-card">
      <div class="step-num"><i class="fa-solid fa-id-card"></i></div>
      <h4>Kartu PSB &amp; QR Verifikasi</h4>
      <p>Setelah mendaftar, Anda dapat langsung mencetak atau menyimpan <strong>Kartu Bukti Pendaftaran PSB (PDF)</strong> resmi.</p>
    </div>
  </div>
</section>

<!-- FORMULIR PENDAFTARAN ONLINE -->
<section class="section" id="formulir">
  <div class="container psb-split-grid">
    <div class="card-panel">
      <span class="section-eyebrow"><i class="fa-solid fa-pen-to-square"></i> Formulir Pendaftaran Daring</span>
      <h2 style="font-family:var(--font-serif);font-size:1.75rem;color:var(--emerald-900);margin-bottom:8px;">
        Isi Biodata Calon Santri Baru
      </h2>
      <p style="margin-bottom:22px;">Pastikan seluruh data diisi dengan benar sesuai Akta Kelahiran dan Kartu Keluarga.</p>

      <?php if ($successData): ?>
        <div class="alert alert-success" style="flex-direction:column;gap:10px;">
          <div>
            <strong><i class="fa-solid fa-circle-check"></i> Pendaftaran Berhasil Dikirim!</strong><br>
            Terima kasih, data calon santri <strong><?= e($successData['nama_lengkap']) ?></strong> (Jenjang: <?= e($successData['jenjang']) ?>) telah tercatat di sistem kami.
          </div>
          <div style="background:#fff;border:1px dashed #059669;padding:12px 16px;border-radius:10px;width:100%;">
            Nomor Pendaftaran Anda: <strong style="font-size:1.15rem;color:#065f46;"><?= e($successData['no_pendaftaran']) ?></strong><br>
            <small>Simpan nomor ini atau langsung cetak Kartu Bukti Pendaftaran PSB di bawah ini.</small>
          </div>
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:4px;">
            <a class="btn btn-gold btn-sm" target="_blank"
               href="<?= e(url('psb-kartu.php?no=' . urlencode($successData['no_pendaftaran']) . '&nisn=' . urlencode($successData['nisn']))) ?>">
              <i class="fa-solid fa-print"></i> Cetak / Simpan PDF Kartu PSB
            </a>
            <a class="btn btn-primary btn-sm" href="psb.php?cek=<?= urlencode($successData['no_pendaftaran']) ?>#cek-status">
              Lihat Status Pendaftaran
            </a>
            <a class="btn btn-outline btn-sm" target="_blank" rel="noopener"
               href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>?text=<?= urlencode("Assalamu'alaikum Panitia PSB Darussalam, saya ingin konfirmasi pendaftaran dengan Nomor: {$successData['no_pendaftaran']} atas nama {$successData['nama_lengkap']} ({$successData['jenjang']}).") ?>">
              <i class="fa-brands fa-whatsapp"></i> Konfirmasi via WhatsApp
            </a>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <div>
            <strong>Mohon periksa kembali isian formulir:</strong>
            <ul style="margin:6px 0 0;padding-left:18px;">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <button type="button" class="alert-close">&times;</button>
        </div>
      <?php endif; ?>

      <form method="post" action="psb.php#formulir" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="action" value="daftar_psb">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="form-group full">
          <label for="nama_lengkap">Nama Lengkap Calon Santri *</label>
          <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required
                 value="<?= e($old['nama_lengkap'] ?? '') ?>" placeholder="Sesuai Akta Kelahiran">
        </div>

        <div class="form-group">
          <label for="nisn">NISN (Nomor Induk Siswa Nasional) *</label>
          <input type="text" id="nisn" name="nisn" class="form-control" required
                 value="<?= e($old['nisn'] ?? '') ?>" placeholder="Contoh: 0134567890">
        </div>

        <div class="form-group">
          <label for="jenis_kelamin">Jenis Kelamin *</label>
          <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki" <?= ($old['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki (Putra)</option>
            <option value="Perempuan" <?= ($old['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan (Putri)</option>
          </select>
        </div>

        <div class="form-group">
          <label for="tempat_lahir">Tempat Lahir *</label>
          <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control" required
                 value="<?= e($old['tempat_lahir'] ?? '') ?>" placeholder="Contoh: Tasikmalaya">
        </div>

        <div class="form-group">
          <label for="tanggal_lahir">Tanggal Lahir *</label>
          <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" required
                 value="<?= e($old['tanggal_lahir'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="jenjang">Jenjang Pendidikan yang Dituju *</label>
          <select id="jenjang" name="jenjang" class="form-control" required>
            <option value="">-- Pilih Jenjang --</option>
            <?php foreach (['SMP Terpadu', 'SMA Terpadu', 'KMI Intensif', "Ma'had Aly"] as $j): ?>
              <option value="<?= e($j) ?>" <?= ($old['jenjang'] ?? '') === $j ? 'selected' : '' ?>><?= e($j) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="asal_sekolah">Asal Sekolah (SD/MI/SMP/MTs) *</label>
          <input type="text" id="asal_sekolah" name="asal_sekolah" class="form-control" required
                 value="<?= e($old['asal_sekolah'] ?? '') ?>" placeholder="Contoh: SDN 1 Rajapolah">
        </div>

        <div class="form-group">
          <label for="nama_ayah">Nama Ayah Kandung *</label>
          <input type="text" id="nama_ayah" name="nama_ayah" class="form-control" required
                 value="<?= e($old['nama_ayah'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="nama_ibu">Nama Ibu Kandung *</label>
          <input type="text" id="nama_ibu" name="nama_ibu" class="form-control" required
                 value="<?= e($old['nama_ibu'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="no_whatsapp">Nomor WhatsApp Orang Tua / Wali *</label>
          <input type="tel" id="no_whatsapp" name="no_whatsapp" class="form-control" required
                 value="<?= e($old['no_whatsapp'] ?? '') ?>" placeholder="Contoh: 085212345678">
        </div>

        <div class="form-group">
          <label for="email">Email (Opsional)</label>
          <input type="email" id="email" name="email" class="form-control"
                 value="<?= e($old['email'] ?? '') ?>" placeholder="email@contoh.com">
        </div>

        <div class="form-group full">
          <label for="alamat_lengkap">Alamat Lengkap Domisili *</label>
          <textarea id="alamat_lengkap" name="alamat_lengkap" class="form-control" required
                    placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Provinsi"><?= e($old['alamat_lengkap'] ?? '') ?></textarea>
        </div>

        <!-- Seksi Upload Berkas -->
        <div class="form-group full">
          <div class="upload-section-box">
            <div class="upload-section-head">
              <strong><i class="fa-solid fa-cloud-arrow-up"></i> Unggah Berkas Persyaratan (Opsional / Bisa Menyusul)</strong>
              <small>Pas Foto akan tampil otomatis di Kartu Bukti Pendaftaran PSB Anda.</small>
            </div>
            <div class="upload-fields-grid">
              <div class="upload-field">
                <label for="berkas_foto"><i class="fa-regular fa-id-badge"></i> Pas Foto 3x4 (JPG/PNG, maks 3MB)</label>
                <input type="file" id="berkas_foto" name="berkas_foto" class="form-control" accept="image/jpeg,image/png,image/webp">
              </div>
              <div class="upload-field">
                <label for="berkas_kk"><i class="fa-regular fa-file-lines"></i> Kartu Keluarga / KK (JPG/PNG/PDF, maks 4MB)</label>
                <input type="file" id="berkas_kk" name="berkas_kk" class="form-control" accept="image/jpeg,image/png,image/webp,application/pdf">
              </div>
              <div class="upload-field">
                <label for="berkas_akta"><i class="fa-regular fa-file-pdf"></i> Akta Kelahiran (JPG/PNG/PDF, maks 4MB)</label>
                <input type="file" id="berkas_akta" name="berkas_akta" class="form-control" accept="image/jpeg,image/png,image/webp,application/pdf">
              </div>
            </div>
          </div>
        </div>

        <div class="form-group full" style="margin-top:6px;">
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
            <i class="fa-solid fa-paper-plane"></i> Kirim Formulir Pendaftaran PSB
          </button>
        </div>
      </form>
    </div>

    <!-- SIDEBAR CEK STATUS PENDAFTARAN -->
    <aside id="cek-status">
      <div class="card-panel" style="border-top:4px solid var(--gold-500);margin-bottom:22px;">
        <span class="section-eyebrow"><i class="fa-solid fa-magnifying-glass"></i> Cek Status &amp; Cetak Kartu</span>
        <h3 style="font-family:var(--font-serif);color:var(--emerald-900);margin-bottom:8px;">Pantau Status PSB Anda</h3>
        <p style="font-size:.9rem;">Masukkan <strong>Nomor Pendaftaran</strong> (contoh: <code>PSB-2026-0001</code>) atau <strong>NISN</strong> calon santri.</p>

        <form method="get" action="psb.php#cek-status" style="display:flex;flex-direction:column;gap:10px;">
          <input type="text" name="cek" class="form-control" required value="<?= e($cekQuery) ?>"
                 placeholder="No. Pendaftaran / NISN">
          <button type="submit" class="btn btn-gold" style="width:100%;">
            <i class="fa-solid fa-search"></i> Periksa Status Pendaftaran
          </button>
        </form>

        <?php if ($uploadMsg): ?>
          <div class="alert alert-success" style="margin-top:14px;margin-bottom:0;font-size:.86rem;">
            <span><?= e($uploadMsg) ?></span>
          </div>
        <?php endif; ?>
        <?php if ($uploadErr): ?>
          <div class="alert alert-danger" style="margin-top:14px;margin-bottom:0;font-size:.86rem;">
            <span><?= e($uploadErr) ?></span>
          </div>
        <?php endif; ?>

        <?php if ($cekResult): ?>
          <?php
            $hasFoto = !empty($cekResult['berkas_foto']);
            $hasKk   = !empty($cekResult['berkas_kk']);
            $hasAkta = !empty($cekResult['berkas_akta']);
          ?>
          <div style="margin-top:20px;padding:18px;border-radius:12px;background:var(--emerald-50);border:1px solid var(--border);">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
              <strong style="color:var(--emerald-900);"><?= e($cekResult['no_pendaftaran']) ?></strong>
              <span class="badge <?= e(getStatusBadgeClass($cekResult['status_pendaftaran'])) ?>">
                <?= e($cekResult['status_pendaftaran']) ?>
              </span>
            </div>
            <div style="font-size:.88rem;display:flex;flex-direction:column;gap:5px;">
              <div><strong>Nama:</strong> <?= e($cekResult['nama_lengkap']) ?></div>
              <div><strong>NISN:</strong> <?= e($cekResult['nisn']) ?></div>
              <div><strong>Jenjang:</strong> <?= e($cekResult['jenjang']) ?></div>
              <div><strong>Asal Sekolah:</strong> <?= e($cekResult['asal_sekolah']) ?></div>
              <div><strong>Tanggal Daftar:</strong> <?= e(formatTanggalIndo($cekResult['created_at'])) ?></div>

              <div style="margin-top:8px;padding:10px;background:#fff;border-radius:8px;border:1px solid var(--border);">
                <strong style="display:block;margin-bottom:6px;font-size:.82rem;color:var(--emerald-900);">Kelengkapan Berkas Digital:</strong>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <span class="badge <?= $hasFoto ? 'badge-success' : 'badge-warning' ?>">
                    <?= $hasFoto ? '✓' : '•' ?> Pas Foto
                  </span>
                  <span class="badge <?= $hasKk ? 'badge-success' : 'badge-warning' ?>">
                    <?= $hasKk ? '✓' : '•' ?> KK
                  </span>
                  <span class="badge <?= $hasAkta ? 'badge-success' : 'badge-warning' ?>">
                    <?= $hasAkta ? '✓' : '•' ?> Akta
                  </span>
                </div>
              </div>

              <?php if (!empty($cekResult['catatan_panitia'])): ?>
                <div style="margin-top:8px;padding:10px;background:#fff;border-radius:8px;border-left:3px solid var(--emerald-700);">
                  <strong>Catatan Panitia:</strong><br>
                  <?= e($cekResult['catatan_panitia']) ?>
                </div>
              <?php endif; ?>
            </div>

            <div style="margin-top:14px;display:flex;flex-direction:column;gap:8px;">
              <a href="<?= e(url('psb-kartu.php?no=' . urlencode($cekResult['no_pendaftaran']) . '&nisn=' . urlencode($cekResult['nisn']))) ?>"
                 target="_blank" class="btn btn-primary btn-sm" style="width:100%;">
                <i class="fa-solid fa-print"></i> Cetak / Simpan PDF Kartu PSB
              </a>
            </div>

            <?php if (!$hasFoto || !$hasKk || !$hasAkta): ?>
              <details style="margin-top:12px;background:#fff;border:1px solid var(--border);border-radius:10px;padding:10px 12px;">
                <summary style="cursor:pointer;font-weight:700;font-size:.84rem;color:var(--emerald-900);">
                  <i class="fa-solid fa-upload"></i> Lengkapi / Unggah Berkas Susulan
                </summary>
                <form method="post" action="psb.php?cek=<?= urlencode($cekResult['no_pendaftaran']) ?>#cek-status"
                      enctype="multipart/form-data" style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                  <input type="hidden" name="action" value="upload_berkas_susulan">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="no_pendaftaran" value="<?= e($cekResult['no_pendaftaran']) ?>">
                  <input type="hidden" name="nisn" value="<?= e($cekResult['nisn']) ?>">

                  <?php if (!$hasFoto): ?>
                    <div class="form-group">
                      <label style="font-size:.78rem;">Pas Foto 3x4 (JPG/PNG)</label>
                      <input type="file" name="berkas_foto" class="form-control" style="padding:7px;" accept="image/jpeg,image/png,image/webp">
                    </div>
                  <?php endif; ?>
                  <?php if (!$hasKk): ?>
                    <div class="form-group">
                      <label style="font-size:.78rem;">Kartu Keluarga (JPG/PNG/PDF)</label>
                      <input type="file" name="berkas_kk" class="form-control" style="padding:7px;" accept="image/jpeg,image/png,image/webp,application/pdf">
                    </div>
                  <?php endif; ?>
                  <?php if (!$hasAkta): ?>
                    <div class="form-group">
                      <label style="font-size:.78rem;">Akta Kelahiran (JPG/PNG/PDF)</label>
                      <input type="file" name="berkas_akta" class="form-control" style="padding:7px;" accept="image/jpeg,image/png,image/webp,application/pdf">
                    </div>
                  <?php endif; ?>
                  <button type="submit" class="btn btn-gold btn-sm" style="width:100%;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Simpan Berkas
                  </button>
                </form>
              </details>
            <?php endif; ?>
          </div>
        <?php elseif ($cekNotFound): ?>
          <div class="alert alert-danger" style="margin-top:16px;margin-bottom:0;">
            Data dengan Nomor Pendaftaran atau NISN <strong><?= e($cekQuery) ?></strong> tidak ditemukan.
          </div>
        <?php endif; ?>
      </div>

      <div class="card-panel bg-emerald geo-pattern" style="border:none;">
        <h3 style="color:#fff;font-family:var(--font-serif);">Materi Tes Seleksi</h3>
        <ul style="color:rgba(255,255,255,.88);padding-left:18px;font-size:.9rem;display:flex;flex-direction:column;gap:8px;margin-bottom:18px;">
          <li>Tes Baca Tulis Al-Qur'an (BTQ) &amp; hafalan surat pendek.</li>
          <li>Tes pengetahuan dasar agama Islam &amp; akademik umum.</li>
          <li>Wawancara motivasi belajar calon santri dan kesiapan wali santri.</li>
        </ul>
        <a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>" target="_blank" rel="noopener" class="btn btn-ghost-white btn-sm" style="width:100%;">
          <i class="fa-brands fa-whatsapp"></i> Konsultasi Panitia PSB
        </a>
      </div>
    </aside>
  </div>
</section>

<!-- RINCIAN ESTIMASI BIAYA PENDIDIKAN -->
<section class="section bg-white" id="biaya">
  <div class="container">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-solid fa-wallet"></i> Transparansi Biaya <?= e($site['tahun_ajaran_psb']) ?></span>
      <h2 class="section-title">Rincian Estimasi Biaya Pendidikan</h2>
      <p class="section-lead">
        Pilih jenjang pendidikan untuk melihat rincian komponen biaya daftar ulang (sekali masuk) dan iuran bulanan (syahriah) santri mukim di Pondok Pesantren Darussalam Rajapolah.
      </p>
    </div>

    <!-- Tab Jenjang -->
    <div class="fee-tabs" role="tablist" aria-label="Pilih Jenjang Biaya">
      <button type="button" class="fee-tab active" data-fee-tab="smpt" role="tab" aria-selected="true">
        <i class="fa-solid fa-school"></i> SMP Terpadu (SMPT)
      </button>
      <button type="button" class="fee-tab" data-fee-tab="smat" role="tab" aria-selected="false">
        <i class="fa-solid fa-user-graduate"></i> SMA Terpadu (SMAT)
      </button>
      <button type="button" class="fee-tab" data-fee-tab="kmi" role="tab" aria-selected="false">
        <i class="fa-solid fa-mosque"></i> KMI Intensif &amp; Ma'had Aly
      </button>
    </div>

    <!-- PANEL 1: SMPT -->
    <div class="fee-panel active" data-fee-panel="smpt">
      <div class="cards-grid-2">
        <div class="fee-card">
          <div class="fee-card-head">
            <span class="badge badge-warning">Sekali Saat Masuk</span>
            <h3>Biaya Awal &amp; Daftar Ulang (SMPT)</h3>
          </div>
          <table class="fee-table">
            <tbody>
              <tr><td>Formulir Pendaftaran &amp; Tes Seleksi</td><td>Rp 300.000</td></tr>
              <tr><td>Infaq Wakaf Pembangunan &amp; Fasilitas Asrama</td><td>Rp 3.500.000</td></tr>
              <tr><td>Seragam Lengkap (Sekolah, KMI, Pramuka, Olahraga, Jas)</td><td>Rp 1.650.000</td></tr>
              <tr><td>Perlengkapan Asrama (Kasur, Lemari &amp; Kitab/Buku Paket Thn. 1)</td><td>Rp 1.850.000</td></tr>
              <tr><td>Khutbatul 'Arsy, Kartu Santri &amp; Kesehatan Awal</td><td>Rp 450.000</td></tr>
            </tbody>
            <tfoot>
              <tr><th>Total Estimasi Biaya Awal</th><th>Rp 7.750.000</th></tr>
            </tfoot>
          </table>
        </div>

        <div class="fee-card fee-card-emerald">
          <div class="fee-card-head">
            <span class="badge badge-success">Iuran Bulanan (Syahriah)</span>
            <h3>Biaya Bulanan Santri Mukim (SMPT)</h3>
          </div>
          <table class="fee-table">
            <tbody>
              <tr><td>Uang Makan Bergizi 3x Sehari (Dapur Umum Pondok)</td><td>Rp 600.000</td></tr>
              <tr><td>SPP Pendidikan Formal SMP Terpadu &amp; KMI</td><td>Rp 350.000</td></tr>
              <tr><td>Pembinaan Asrama 24 Jam, Tahfidz &amp; Bahasa</td><td>Rp 150.000</td></tr>
              <tr><td>Poskestren (Kesehatan) &amp; Kegiatan Ekstrakurikuler</td><td>Rp 100.000</td></tr>
            </tbody>
            <tfoot>
              <tr><th>Total Estimasi Syahriah / Bulan</th><th>Rp 1.200.000</th></tr>
            </tfoot>
          </table>
          <div class="fee-highlight-note">
            <i class="fa-solid fa-circle-check"></i>
            <span>Sudah termasuk makan 3x sehari, asrama, bimbingan tahfidz, bahasa Arab-Inggris, dan seluruh ekstrakurikuler wajib.</span>
          </div>
        </div>
      </div>
    </div>

    <!-- PANEL 2: SMAT -->
    <div class="fee-panel" data-fee-panel="smat">
      <div class="cards-grid-2">
        <div class="fee-card">
          <div class="fee-card-head">
            <span class="badge badge-warning">Sekali Saat Masuk</span>
            <h3>Biaya Awal &amp; Daftar Ulang (SMAT)</h3>
          </div>
          <table class="fee-table">
            <tbody>
              <tr><td>Formulir Pendaftaran &amp; Tes Seleksi</td><td>Rp 300.000</td></tr>
              <tr><td>Infaq Wakaf Pembangunan &amp; Fasilitas Asrama</td><td>Rp 3.750.000</td></tr>
              <tr><td>Seragam Lengkap (SMA, KMI, Pramuka, Olahraga, Jas Almamater)</td><td>Rp 1.750.000</td></tr>
              <tr><td>Perlengkapan Asrama (Kasur, Lemari &amp; Kitab/Buku Paket Thn. 1)</td><td>Rp 1.950.000</td></tr>
              <tr><td>Khutbatul 'Arsy, Kartu Santri &amp; Kesehatan Awal</td><td>Rp 450.000</td></tr>
            </tbody>
            <tfoot>
              <tr><th>Total Estimasi Biaya Awal</th><th>Rp 8.200.000</th></tr>
            </tfoot>
          </table>
        </div>

        <div class="fee-card fee-card-emerald">
          <div class="fee-card-head">
            <span class="badge badge-success">Iuran Bulanan (Syahriah)</span>
            <h3>Biaya Bulanan Santri Mukim (SMAT)</h3>
          </div>
          <table class="fee-table">
            <tbody>
              <tr><td>Uang Makan Bergizi 3x Sehari (Dapur Umum Pondok)</td><td>Rp 600.000</td></tr>
              <tr><td>SPP Pendidikan Formal SMA Terpadu &amp; KMI</td><td>Rp 400.000</td></tr>
              <tr><td>Pembinaan Asrama 24 Jam, Tahfidz &amp; Persiapan PTN/Timur Tengah</td><td>Rp 150.000</td></tr>
              <tr><td>Poskestren (Kesehatan) &amp; Kegiatan Ekstrakurikuler</td><td>Rp 100.000</td></tr>
            </tbody>
            <tfoot>
              <tr><th>Total Estimasi Syahriah / Bulan</th><th>Rp 1.250.000</th></tr>
            </tfoot>
          </table>
          <div class="fee-highlight-note">
            <i class="fa-solid fa-circle-check"></i>
            <span>Bagi alumni SMP Terpadu Darussalam yang melanjutkan ke SMA Terpadu tersedia <strong>potongan khusus uang pangkal</strong>.</span>
          </div>
        </div>
      </div>
    </div>

    <!-- PANEL 3: KMI INTENSIF & MAHAD ALY -->
    <div class="fee-panel" data-fee-panel="kmi">
      <div class="cards-grid-2">
        <div class="fee-card">
          <div class="fee-card-head">
            <span class="badge badge-warning">Sekali Saat Masuk</span>
            <h3>Biaya Awal KMI Intensif / Ma'had Aly</h3>
          </div>
          <table class="fee-table">
            <tbody>
              <tr><td>Formulir Pendaftaran &amp; Tes Penempatan Kelas</td><td>Rp 250.000</td></tr>
              <tr><td>Infaq Wakaf Fasilitas Asrama &amp; Perpustakaan Turats</td><td>Rp 2.750.000</td></tr>
              <tr><td>Seragam KMI / Almamater &amp; Paket Kitab Kuning</td><td>Rp 1.500.000</td></tr>
              <tr><td>Perlengkapan Asrama &amp; Khutbatul 'Arsy</td><td>Rp 1.350.000</td></tr>
            </tbody>
            <tfoot>
              <tr><th>Total Estimasi Biaya Awal</th><th>Rp 5.850.000</th></tr>
            </tfoot>
          </table>
        </div>

        <div class="fee-card fee-card-emerald">
          <div class="fee-card-head">
            <span class="badge badge-success">Iuran Bulanan (Syahriah)</span>
            <h3>Biaya Bulanan KMI Intensif / Ma'had Aly</h3>
          </div>
          <table class="fee-table">
            <tbody>
              <tr><td>Uang Makan Bergizi 3x Sehari (Dapur Umum Pondok)</td><td>Rp 600.000</td></tr>
              <tr><td>Syahriah Pendidikan Kepesantrenan &amp; Kajian Turats</td><td>Rp 300.000</td></tr>
              <tr><td>Asrama, Poskestren &amp; Operasional Kegiatan</td><td>Rp 150.000</td></tr>
            </tbody>
            <tfoot>
              <tr><th>Total Estimasi Syahriah / Bulan</th><th>Rp 1.050.000</th></tr>
            </tfoot>
          </table>
          <div class="fee-highlight-note">
            <i class="fa-solid fa-circle-check"></i>
            <span>Tersedia program <strong>Beasiswa Pengabdian Kader Ulama</strong> bagi santri Ma'had Aly berprestasi yang lulus seleksi khusus.</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Disclaimer Biaya -->
    <div class="fee-disclaimer">
      <i class="fa-solid fa-circle-info"></i>
      <div>
        <strong>Catatan Penting:</strong> Nominal di atas merupakan <em>estimasi acuan</em> Tahun Ajaran <?= e($site['tahun_ajaran_psb']) ?> dan dapat mengalami penyesuaian sesuai ketetapan resmi Yayasan Pondok Pesantren Darussalam Rajapolah. Tersedia skema <strong>angsuran/cicilan daftar ulang</strong> dengan konfirmasi ke Panitia PSB (<a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>" target="_blank" rel="noopener" style="color:var(--emerald-800);font-weight:700;text-decoration:underline;"><?= e($site['telepon']) ?></a>).
      </div>
    </div>

    <!-- PROGRAM BEASISWA & KERINGANAN -->
    <div id="beasiswa" style="margin-top:44px;">
      <div style="text-align:center;margin-bottom:26px;">
        <span class="section-eyebrow"><i class="fa-solid fa-award"></i> Dukungan Pendidikan</span>
        <h3 style="font-family:var(--font-serif);font-size:1.75rem;color:var(--emerald-950);margin:0;">Program Beasiswa &amp; Keringanan Biaya</h3>
      </div>
      <div class="cards-grid-3">
        <div class="edu-card">
          <div class="edu-icon"><i class="fa-solid fa-book-quran"></i></div>
          <span class="edu-badge">Potongan hingga 100% SPP</span>
          <h3>Beasiswa Tahfidz Al-Qur'an</h3>
          <p>Diberikan kepada calon santri yang memiliki hafalan mutqin minimal 5 juz, 10 juz, 15 juz, hingga 30 juz yang dibuktikan melalui uji tasmi' saat seleksi masuk.</p>
        </div>
        <div class="edu-card">
          <div class="edu-icon"><i class="fa-solid fa-trophy"></i></div>
          <span class="edu-badge">Jalur Prestasi</span>
          <h3>Beasiswa Prestasi Akademik &amp; Non-Akademik</h3>
          <p>Apresiasi potongan biaya masuk bagi peraih juara 1–3 tingkat Kabupaten/Provinsi/Nasional pada ajang OSN, KSM, MTQ, pidato bahasa, atau olahraga resmi.</p>
        </div>
        <div class="edu-card">
          <div class="edu-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
          <span class="edu-badge">Program Wakaf Peduli</span>
          <h3>Keringanan Yatim &amp; Dhuafa Berprestasi</h3>
          <p>Bantuan subsidi pendidikan dari dana wakaf &amp; zakat umat bagi calon santri yatim/piatu atau keluarga kurang mampu yang memiliki semangat belajar tinggi.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ PSB (TANYA JAWAB) -->
<section class="section bg-subtle" id="faq">
  <div class="container">
    <div class="section-header center">
      <span class="section-eyebrow"><i class="fa-regular fa-circle-question"></i> Tanya Jawab (FAQ)</span>
      <h2 class="section-title">Pertanyaan yang Sering Diajukan Wali Santri</h2>
      <p class="section-lead">Jawaban ringkas seputar kehidupan berasrama, aturan pesantren, ijazah, dan proses Penerimaan Santri Baru di Darussalam Rajapolah.</p>
    </div>

    <div class="faq-list" id="faqAccordion">
      <div class="faq-item active">
        <button type="button" class="faq-question" aria-expanded="true">
          <span>1. Apakah santri diperbolehkan membawa HP atau laptop ke pesantren?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p>Demi menjaga fokus belajar, hafalan Al-Qur'an, dan kedisiplinan lingkungan pesantren, <strong>santri tidak diperkenankan membawa atau menyimpan HP pribadi di asrama</strong>. Untuk komunikasi dengan orang tua, pondok menyediakan layanan telepon/WhatsApp terjadwal melalui wali kamar (musyrif/musyrifah) atau wartel resmi pesantren, serta laboratorium komputer khusus untuk kebutuhan belajar IT.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>2. Bagaimana jadwal penjengukan orang tua dan perizinan pulang santri?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p>Orang tua/wali santri dapat menjenguk putra-putrinya sesuai <strong>jadwal penjengukan resmi berkala</strong> (umumnya sebulan sekali pada hari Ahad/akhir pekan yang ditetapkan Bagian Pengasuhan Santri). Adapun kepulangan santri mengikuti jadwal <strong>libur resmi akhir semester, libur Ramadhan/Idul Fitri</strong>, atau izin darurat tertentu dengan persetujuan Pengasuhan Santri.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>3. Anak saya belum lancar membaca Al-Qur'an atau Bahasa Arab, apakah tetap bisa mendaftar?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p><strong>Sangat bisa.</strong> Tidak ada syarat harus sudah mahir berbahasa Arab atau hafal banyak juz untuk mendaftar. Setelah diterima, santri baru akan mengikuti program pembinaan dasar <strong>Tahsin Al-Qur'an</strong> serta pengenalan kosakata Bahasa Arab dan Bahasa Inggris secara bertahap dan menyenangkan sejak bulan pertama.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>4. Apakah ijazah SMP Terpadu dan SMA Terpadu Darussalam diakui negara untuk kuliah?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p><strong>Ya, 100% resmi dan diakui negara.</strong> Baik SMP Terpadu maupun SMA Terpadu Darussalam telah menyandang predikat <strong>Terakreditasi A</strong>. Lulusan memperoleh <strong>ijazah formal nasional</strong> (yang dapat digunakan mendaftar ke PTN, PTS, Kedinasan, TNI/Polri, maupun UIN) sekaligus <strong>ijazah kepesantrenan KMI</strong> untuk melanjutkan studi ke Timur Tengah (seperti Al-Azhar Mesir, Lipia, Madinah, dsb.).</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>5. Bagaimana sistem makan, kesehatan, dan cuci pakaian (laundry) santri?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p>Santri mendapatkan <strong>makan bergizi 3 kali sehari</strong> yang dikelola higienis oleh Dapur Umum Pondok. Untuk kesehatan, tersedia <strong>Pos Kesehatan Pesantren (Poskestren)</strong> yang siaga menangani keluhan awal serta bekerja sama dengan klinik/RS terdekat bila memerlukan penanganan lanjutan. Untuk pakaian, santri dilatih mandiri mencuci sebagian pakaian pribadinya dan tersedia pula unit layanan laundry resmi koperasi pondok.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>6. Apakah biaya daftar ulang / uang pangkal bisa diangsur (dicicil)?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p><strong>Bisa.</strong> Pondok Pesantren Darussalam memberikan kemudahan mekanisme angsuran biaya daftar ulang sesuai kesepakatan dengan Bagian Keuangan / Panitia PSB saat proses verifikasi kelulusan, agar biaya tidak menjadi penghalang utama bagi calon santri yang bersungguh-sungguh menuntut ilmu.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>7. Bagaimana pemisahan asrama dan kelas antara santri putra dan santri putri?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p>Kawasan asrama, masjid/mushalla kegiatan, ruang makan, dan ruang belajar antara <strong>santri putra dan santri putri dipisahkan secara tertib</strong> sesuai syariat Islam, dengan pengawasan 24 jam oleh ustadz/musyrif untuk asrama putra dan ustadzah/musyrifah untuk asrama putri.</p>
        </div>
      </div>

      <div class="faq-item">
        <button type="button" class="faq-question" aria-expanded="false">
          <span>8. Bagaimana cara mendaftar jika kami berada di luar Kota Tasikmalaya / luar pulau?</span>
          <i class="fa-solid fa-chevron-down"></i>
        </button>
        <div class="faq-answer">
          <p>Anda cukup mengisi <strong>Formulir PSB Online</strong> di halaman ini, mengunggah berkas digital (Pas Foto, KK, Akta), lalu mencetak Kartu Bukti Pendaftaran PSB (PDF). Bagi pendaftar dari luar kota/luar pulau, panitia juga dapat menjadwalkan <strong>tes seleksi &amp; wawancara daring (online)</strong> setelah konfirmasi melalui WhatsApp Panitia PSB di <strong><?= e($site['telepon']) ?></strong>.</p>
        </div>
      </div>
    </div>

    <div style="text-align:center;margin-top:34px;">
      <p style="margin-bottom:14px;">Masih ada pertanyaan lain yang belum terjawab di atas?</p>
      <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
        <a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>?text=Assalamu'alaikum%20Panitia%20PSB%20Darussalam%2C%20saya%20ingin%20bertanya%20mengenai%20biaya%20dan%20pendaftaran%20santri%20baru."
           target="_blank" rel="noopener" class="btn btn-primary">
          <i class="fa-brands fa-whatsapp"></i> Tanya Langsung Panitia PSB
        </a>
        <a href="#formulir" class="btn btn-gold">
          <i class="fa-solid fa-pen-to-square"></i> Daftar Santri Baru Sekarang
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
