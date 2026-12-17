<?php
require_once __DIR__ . '/auth.php';
$adminPage = 'pengaturan';
$adminTitle = 'Pengaturan Website & Akun Admin';
require_once __DIR__ . '/layout_top.php';

$siteMsg = '';
$siteErr = '';
$mediaMsg = '';
$mediaErr = '';
$passMsg = '';
$passErr = '';

$rootDir = dirname(__DIR__);
$defaultHero = file_exists($rootDir . '/assets/images/hero-darussalam.jpg')
    ? 'assets/images/hero-darussalam.jpg'
    : 'assets/images/hero-campus.jpg';
$defaultPimpinan = file_exists($rootDir . '/assets/images/pimpinan-pondok.png')
    ? 'assets/images/pimpinan-pondok.png'
    : 'assets/images/pimpinan-pondok.jpg';

// 0. Simpan / Ubah Thumbnail Hero & Foto Pimpinan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_media') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $mediaErr = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $upsertMedia = $pdo->prepare(
            "INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE `nilai` = VALUES(`nilai`)"
        );

        $resetTarget = $_POST['reset_target'] ?? '';
        if ($resetTarget === 'hero_image') {
            $upsertMedia->execute(['hero_image', $defaultHero]);
            $mediaMsg = 'Thumbnail Hero Beranda dikembalikan ke gambar bawaan.';
        } elseif ($resetTarget === 'pimpinan_image') {
            $upsertMedia->execute(['pimpinan_image', $defaultPimpinan]);
            $mediaMsg = 'Foto Pimpinan Pondok dikembalikan ke gambar bawaan.';
        } else {
            $upHero = handleImageUpload('hero_image_file', '');
            $upPimp = handleImageUpload('pimpinan_image_file', '');

            if (!$upHero['ok']) {
                $mediaErr = 'Hero: ' . $upHero['error'];
            } elseif (!$upPimp['ok']) {
                $mediaErr = 'Pimpinan: ' . $upPimp['error'];
            } elseif (!$upHero['uploaded'] && !$upPimp['uploaded']) {
                $mediaErr = 'Pilih minimal satu file gambar baru untuk diunggah.';
            } else {
                if ($upHero['uploaded']) {
                    $upsertMedia->execute(['hero_image', $upHero['path']]);
                }
                if ($upPimp['uploaded']) {
                    $upsertMedia->execute(['pimpinan_image', $upPimp['path']]);
                }
                $mediaMsg = 'Thumbnail / foto utama website berhasil diperbarui!';
            }
        }
    }
}

// 1. Simpan Pengaturan Website
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_site') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $siteErr = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $allowedKeys = [
            'nama_pesantren',
            'tagline',
            'pimpinan',
            'alamat',
            'telepon',
            'email',
            'tahun_ajaran_psb',
            'gelombang_aktif',
        ];

        $upsert = $pdo->prepare(
            "INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE `nilai` = VALUES(`nilai`)"
        );

        foreach ($allowedKeys as $k) {
            $val = trim((string)($_POST[$k] ?? ''));
            if ($val !== '') {
                $upsert->execute([$k, $val]);
            }
        }
        $siteMsg = 'Pengaturan website berhasil disimpan dan langsung aktif di seluruh halaman.';
    }
}

// 2. Simpan Profil & Ganti Password Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_account') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $passErr = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $namaAdmin   = trim((string)($_POST['nama_lengkap'] ?? ''));
        $emailAdmin  = trim((string)($_POST['email_admin'] ?? ''));
        $oldPass     = (string)($_POST['password_lama'] ?? '');
        $newPass     = (string)($_POST['password_baru'] ?? '');
        $confirmPass = (string)($_POST['password_konfirmasi'] ?? '');

        $stmt = $pdo->prepare("SELECT * FROM `admin_users` WHERE `id` = ? LIMIT 1");
        $stmt->execute([(int)$admin['id']]);
        $currentUser = $stmt->fetch();

        if (!$currentUser) {
            $passErr = 'Akun admin tidak ditemukan.';
        } elseif ($namaAdmin === '' || !filter_var($emailAdmin, FILTER_VALIDATE_EMAIL)) {
            $passErr = 'Nama lengkap dan alamat email admin harus valid.';
        } else {
            $wantChangePass = ($oldPass !== '' || $newPass !== '' || $confirmPass !== '');
            if ($wantChangePass) {
                if (!password_verify($oldPass, $currentUser['password_hash'])) {
                    $passErr = 'Password lama tidak sesuai.';
                } elseif (strlen($newPass) < 6) {
                    $passErr = 'Password baru minimal 6 karakter.';
                } elseif ($newPass !== $confirmPass) {
                    $passErr = 'Konfirmasi password baru tidak cocok.';
                } else {
                    $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                    $pdo->prepare("UPDATE `admin_users` SET `nama_lengkap` = ?, `email` = ?, `password_hash` = ? WHERE `id` = ?")
                        ->execute([$namaAdmin, $emailAdmin, $newHash, $currentUser['id']]);
                    $_SESSION['admin_user']['nama_lengkap'] = $namaAdmin;
                    $admin['nama_lengkap'] = $namaAdmin;
                    $passMsg = 'Profil dan password admin berhasil diperbarui.';
                }
            } else {
                $pdo->prepare("UPDATE `admin_users` SET `nama_lengkap` = ?, `email` = ? WHERE `id` = ?")
                    ->execute([$namaAdmin, $emailAdmin, $currentUser['id']]);
                $_SESSION['admin_user']['nama_lengkap'] = $namaAdmin;
                $admin['nama_lengkap'] = $namaAdmin;
                $passMsg = 'Profil akun admin berhasil diperbarui.';
            }
        }
    }
}

// Ambil nilai pengaturan terbaru langsung dari DB (tanpa cache)
$settings = [];
foreach ($pdo->query("SELECT `kunci`, `nilai` FROM `pengaturan`")->fetchAll() as $r) {
    $settings[$r['kunci']] = $r['nilai'];
}
$stmtMe = $pdo->prepare("SELECT `username`, `nama_lengkap`, `email`, `role` FROM `admin_users` WHERE `id` = ? LIMIT 1");
$stmtMe->execute([(int)$admin['id']]);
$me = $stmtMe->fetch() ?: $admin;
$currentHero = !empty($settings['hero_image']) ? $settings['hero_image'] : $defaultHero;
$currentPimpinan = !empty($settings['pimpinan_image']) ? $settings['pimpinan_image'] : $defaultPimpinan;
?>

<!-- PANEL 0: THUMBNAIL HERO & FOTO UTAMA WEBSITE -->
<div class="panel">
  <div class="panel-head">
    <h3><i class="fa-regular fa-image" style="color:var(--emerald-800);margin-right:6px;"></i> Ubah Thumbnail Hero &amp; Foto Pimpinan</h3>
  </div>

  <?php if ($mediaMsg): ?><div class="alert alert-success"><?= e($mediaMsg) ?></div><?php endif; ?>
  <?php if ($mediaErr): ?><div class="alert alert-danger"><?= e($mediaErr) ?></div><?php endif; ?>

  <form method="post" action="pengaturan.php" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="action" value="save_media">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="form-group">
      <label for="hero_image_file">Thumbnail / Banner Hero Beranda (16:9, JPG/PNG/WEBP, maks 4MB)</label>
      <div style="margin:4px 0 10px;border:1px solid var(--border);border-radius:10px;overflow:hidden;background:#06281d;height:150px;">
        <img src="../<?= e($currentHero) ?>" alt="Hero Saat Ini" style="width:100%;height:100%;object-fit:cover;">
      </div>
      <input type="file" id="hero_image_file" name="hero_image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px;gap:8px;flex-wrap:wrap;">
        <small style="color:var(--muted);">Aktif: <code><?= e($currentHero) ?></code></small>
        <button type="submit" name="reset_target" value="hero_image" class="btn btn-outline btn-sm" formnovalidate>Reset Default</button>
      </div>
    </div>

    <div class="form-group">
      <label for="pimpinan_image_file">Foto Pimpinan Pondok (PNG transparan / JPG, maks 4MB)</label>
      <div style="margin:4px 0 10px;border:1px solid var(--border);border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#0b4f3a,#06281d);height:150px;display:flex;align-items:center;justify-content:center;">
        <img src="../<?= e($currentPimpinan) ?>" alt="Pimpinan Saat Ini" style="max-width:100%;max-height:100%;object-fit:contain;">
      </div>
      <input type="file" id="pimpinan_image_file" name="pimpinan_image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px;gap:8px;flex-wrap:wrap;">
        <small style="color:var(--muted);">Aktif: <code><?= e($currentPimpinan) ?></code></small>
        <button type="submit" name="reset_target" value="pimpinan_image" class="btn btn-outline btn-sm" formnovalidate>Reset Default</button>
      </div>
    </div>

    <div class="form-group full">
      <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-upload"></i> Simpan Perubahan Thumbnail Utama
      </button>
    </div>
  </form>
</div>

<!-- PANEL 1: PENGATURAN WEBSITE -->
<div class="panel">
  <div class="panel-head">
    <h3><i class="fa-solid fa-sliders" style="color:var(--emerald-800);margin-right:6px;"></i> Pengaturan Identitas, Kontak &amp; PSB Website</h3>
  </div>

  <?php if ($siteMsg): ?><div class="alert alert-success"><?= e($siteMsg) ?></div><?php endif; ?>
  <?php if ($siteErr): ?><div class="alert alert-danger"><?= e($siteErr) ?></div><?php endif; ?>

  <form method="post" action="pengaturan.php" class="form-grid">
    <input type="hidden" name="action" value="save_site">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="form-group">
      <label for="nama_pesantren">Nama Pondok Pesantren</label>
      <input type="text" id="nama_pesantren" name="nama_pesantren" class="form-control" required
             value="<?= e($settings['nama_pesantren'] ?? 'Pondok Pesantren Darussalam Rajapolah') ?>">
    </div>

    <div class="form-group">
      <label for="pimpinan">Nama Pimpinan Pondok</label>
      <input type="text" id="pimpinan" name="pimpinan" class="form-control" required
             value="<?= e($settings['pimpinan'] ?? 'Dr. KH. Ahmad Deni Rustandi, M.Ag.') ?>">
    </div>

    <div class="form-group full">
      <label for="tagline">Tagline / Deskripsi Singkat Website</label>
      <input type="text" id="tagline" name="tagline" class="form-control" required
             value="<?= e($settings['tagline'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label for="telepon">Nomor Telepon / WhatsApp Resmi (otomatis terhubung ke tombol WA)</label>
      <input type="text" id="telepon" name="telepon" class="form-control" required
             value="<?= e($settings['telepon'] ?? '0852-1522-0033') ?>" placeholder="Contoh: 0852-1522-0033">
    </div>

    <div class="form-group">
      <label for="email">Email Resmi Pesantren</label>
      <input type="email" id="email" name="email" class="form-control" required
             value="<?= e($settings['email'] ?? 'darussalamrajapolahtasikmalaya@gmail.com') ?>">
    </div>

    <div class="form-group">
      <label for="tahun_ajaran_psb">Tahun Ajaran PSB Aktif</label>
      <input type="text" id="tahun_ajaran_psb" name="tahun_ajaran_psb" class="form-control" required
             value="<?= e($settings['tahun_ajaran_psb'] ?? '2026/2027') ?>" placeholder="Contoh: 2026/2027">
    </div>

    <div class="form-group">
      <label for="gelombang_aktif">Label Gelombang PSB Aktif</label>
      <input type="text" id="gelombang_aktif" name="gelombang_aktif" class="form-control" required
             value="<?= e($settings['gelombang_aktif'] ?? 'Gelombang 1 (Oktober 2026 – Februari 2027)') ?>">
    </div>

    <div class="form-group full">
      <label for="alamat">Alamat Lengkap Kampus</label>
      <textarea id="alamat" name="alamat" class="form-control" style="min-height:76px;" required><?= e($settings['alamat'] ?? '') ?></textarea>
    </div>

    <div class="form-group full">
      <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan Website
      </button>
    </div>
  </form>
</div>

<!-- PANEL 2: AKUN ADMIN & GANTI PASSWORD -->
<div class="panel">
  <div class="panel-head">
    <h3><i class="fa-solid fa-shield-halved" style="color:var(--emerald-800);margin-right:6px;"></i> Profil Akun &amp; Ganti Password Admin</h3>
  </div>

  <?php if ($passMsg): ?><div class="alert alert-success"><?= e($passMsg) ?></div><?php endif; ?>
  <?php if ($passErr): ?><div class="alert alert-danger"><?= e($passErr) ?></div><?php endif; ?>

  <form method="post" action="pengaturan.php" class="form-grid">
    <input type="hidden" name="action" value="save_account">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="form-group">
      <label>Username Login</label>
      <input type="text" class="form-control" value="<?= e($me['username'] ?? '') ?>" disabled style="background:#f3f6f4;">
    </div>

    <div class="form-group">
      <label for="nama_lengkap">Nama Lengkap Administrator</label>
      <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required
             value="<?= e($me['nama_lengkap'] ?? '') ?>">
    </div>

    <div class="form-group full">
      <label for="email_admin">Email Administrator</label>
      <input type="email" id="email_admin" name="email_admin" class="form-control" required
             value="<?= e($me['email'] ?? '') ?>">
    </div>

    <div class="form-group full" style="margin:6px 0 0;padding-top:14px;border-top:1px dashed var(--border);">
      <strong style="font-size:.9rem;color:var(--emerald-900);">Ganti Password (kosongkan jika tidak ingin mengubah password)</strong>
    </div>

    <div class="form-group full">
      <label for="password_lama">Password Saat Ini</label>
      <input type="password" id="password_lama" name="password_lama" class="form-control" placeholder="Masukkan password lama Anda">
    </div>

    <div class="form-group">
      <label for="password_baru">Password Baru (min. 6 karakter)</label>
      <input type="password" id="password_baru" name="password_baru" class="form-control" placeholder="Password baru">
    </div>

    <div class="form-group">
      <label for="password_konfirmasi">Konfirmasi Password Baru</label>
      <input type="password" id="password_konfirmasi" name="password_konfirmasi" class="form-control" placeholder="Ulangi password baru">
    </div>

    <div class="form-group full">
      <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-key"></i> Simpan Perubahan Akun
      </button>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/layout_bottom.php'; ?>
