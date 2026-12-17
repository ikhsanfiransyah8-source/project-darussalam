<?php
require_once __DIR__ . '/auth.php';
$adminPage = 'galeri';
$adminTitle = 'Kelola Galeri Foto & Video YouTube';
require_once __DIR__ . '/layout_top.php';

$msg = '';
$err = '';
$editVideo = null;
$editFoto  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && empty($_FILES)) {
        $maxPost = ini_get('post_max_size') ?: '8M';
        $err = "File yang diunggah terlalu besar melebihi batas server ({$maxPost}). Kompres gambar lalu coba lagi.";
    } elseif (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman lalu coba simpan lagi.';
    } else {
        $act = $_POST['action'] ?? '';

        // 1. Tambah / Edit Foto Galeri (bisa ganti gambar/thumbnail)
        if ($act === 'save_foto') {
            $id        = (int)($_POST['id_foto'] ?? 0);
            $judul     = trim((string)($_POST['judul'] ?? ''));
            $kategori  = trim((string)($_POST['kategori'] ?? 'Kegiatan Santri'));
            $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
            $tanggal   = trim((string)($_POST['tanggal'] ?? date('Y-m-d')));
            $existing  = trim((string)($_POST['existing_gambar'] ?? ''));

            if ($judul === '') {
                $err = 'Judul foto wajib diisi.';
            } else {
                $upload = handleImageUpload('gambar', $existing);
                if (!$upload['ok']) {
                    $err = $upload['error'];
                } elseif ($id === 0 && !$upload['uploaded']) {
                    $err = 'Silakan pilih file gambar untuk diunggah.';
                } else {
                    if ($id > 0) {
                        $pdo->prepare("UPDATE `galeri` SET `judul` = ?, `kategori` = ?, `deskripsi` = ?, `gambar` = ?, `tanggal` = ? WHERE `id` = ?")
                            ->execute([$judul, $kategori, $deskripsi, $upload['path'], $tanggal, $id]);
                        $msg = 'Data & thumbnail foto galeri berhasil diperbarui.';
                    } else {
                        $pdo->prepare("INSERT INTO `galeri` (`judul`, `kategori`, `deskripsi`, `gambar`, `tanggal`) VALUES (?, ?, ?, ?, ?)")
                            ->execute([$judul, $kategori, $deskripsi, $upload['path'], $tanggal]);
                        $msg = 'Foto baru berhasil ditambahkan ke galeri.';
                    }
                }
            }
        } elseif ($act === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare("DELETE FROM `galeri` WHERE `id` = ?")->execute([$id]);
            $msg = 'Foto berhasil dihapus dari galeri.';

        // 2. Tambah / Edit Video YouTube (bisa ubah thumbnail kustom atau otomatis YouTube)
        } elseif ($act === 'save_video') {
            $id         = (int)($_POST['id_video'] ?? 0);
            $judul      = trim((string)($_POST['judul_video'] ?? ''));
            $kategori   = trim((string)($_POST['kategori_video'] ?? 'Profil Pondok'));
            $youtubeUrl = trim((string)($_POST['youtube_url'] ?? ''));
            $durasi     = trim((string)($_POST['durasi'] ?? '05:00'));
            $deskripsi  = trim((string)($_POST['deskripsi_video'] ?? ''));
            $tanggal    = trim((string)($_POST['tanggal_video'] ?? date('Y-m-d')));
            $existingTh = trim((string)($_POST['existing_thumbnail'] ?? ''));

            if ($judul === '' || $youtubeUrl === '') {
                $err = 'Judul video dan tautan YouTube wajib diisi.';
            } else {
                $ytId = extractYoutubeId($youtubeUrl);
                // Otomatis samakan thumbnail dengan thumbnail YouTube jika link YouTube valid
                if ($ytId) {
                    $fallbackThumb = "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
                } else {
                    $fallbackThumb = $existingTh !== '' ? $existingTh : 'assets/images/hero-campus.jpg';
                }

                $uploadThumb = handleImageUpload('thumbnail_video', $fallbackThumb);
                if (!$uploadThumb['ok']) {
                    $err = $uploadThumb['error'];
                } else {
                    if ($id > 0) {
                        $pdo->prepare(
                            "UPDATE `galeri_video`
                             SET `judul` = ?, `kategori` = ?, `deskripsi` = ?, `youtube_url` = ?, `youtube_id` = ?, `thumbnail` = ?, `durasi` = ?, `tanggal` = ?
                             WHERE `id` = ?"
                        )->execute([$judul, $kategori, $deskripsi, $youtubeUrl, $ytId, $uploadThumb['path'], $durasi ?: '05:00', $tanggal, $id]);
                        $msg = 'Video & thumbnail YouTube berhasil diperbarui.';
                    } else {
                        $pdo->prepare(
                            "INSERT INTO `galeri_video` (`judul`, `kategori`, `deskripsi`, `youtube_url`, `youtube_id`, `thumbnail`, `durasi`, `tanggal`)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                        )->execute([$judul, $kategori, $deskripsi, $youtubeUrl, $ytId, $uploadThumb['path'], $durasi ?: '05:00', $tanggal]);
                        $msg = 'Video YouTube berhasil ditambahkan ke Galeri Video.';
                    }
                }
            }
        } elseif ($act === 'delete_video') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare("DELETE FROM `galeri_video` WHERE `id` = ?")->execute([$id]);
            $msg = 'Video berhasil dihapus.';
        }
    }
}

if (isset($_GET['edit_video'])) {
    $st = $pdo->prepare("SELECT * FROM `galeri_video` WHERE `id` = ? LIMIT 1");
    $st->execute([(int)$_GET['edit_video']]);
    $editVideo = $st->fetch() ?: null;
}

if (isset($_GET['edit_foto'])) {
    $st = $pdo->prepare("SELECT * FROM `galeri` WHERE `id` = ? LIMIT 1");
    $st->execute([(int)$_GET['edit_foto']]);
    $editFoto = $st->fetch() ?: null;
}

$photos = $pdo->query("SELECT * FROM `galeri` ORDER BY `tanggal` DESC, `id` DESC")->fetchAll();
$videos = $pdo->query("SELECT * FROM `galeri_video` ORDER BY `tanggal` DESC, `id` DESC")->fetchAll();
?>

<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

<!-- PANEL TAMBAH / EDIT VIDEO YOUTUBE & THUMBNAIL -->
<div class="panel" id="form-video">
  <div class="panel-head">
    <h3>
      <i class="fa-brands fa-youtube" style="color:#dc2626;margin-right:6px;"></i>
      <?= $editVideo ? 'Edit Video &amp; Ubah Thumbnail YouTube' : 'Tambah Video YouTube Pesantren' ?>
    </h3>
    <?php if ($editVideo): ?>
      <a href="galeri.php" class="btn btn-outline btn-sm">Batal Edit</a>
    <?php endif; ?>
  </div>

  <form method="post" action="galeri.php" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="action" value="save_video">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id_video" value="<?= (int)($editVideo['id'] ?? 0) ?>">
    <input type="hidden" name="existing_thumbnail" value="<?= e($editVideo['thumbnail'] ?? '') ?>">

    <div class="form-group">
      <label>Judul Video *</label>
      <input type="text" name="judul_video" class="form-control" required
             value="<?= e($editVideo['judul'] ?? '') ?>" placeholder="Contoh: Profil Pondok Pesantren Darussalam 2026">
    </div>

    <div class="form-group">
      <label>Kategori Video</label>
      <select name="kategori_video" class="form-control">
        <?php foreach (['Profil Pondok', 'Kegiatan Santri', 'Kajian & Tausiyah', 'Prestasi & Wisuda'] as $kv): ?>
          <option value="<?= e($kv) ?>" <?= ($editVideo['kategori'] ?? '') === $kv ? 'selected' : '' ?>><?= e($kv) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group full">
      <label>Link Video YouTube * (format youtube.com/watch?v=... atau youtu.be/...)</label>
      <input type="url" name="youtube_url" class="form-control" required
             value="<?= e($editVideo['youtube_url'] ?? '') ?>" placeholder="https://www.youtube.com/watch?v=...">
    </div>

    <div class="form-group">
      <label>Durasi Video</label>
      <input type="text" name="durasi" class="form-control" value="<?= e($editVideo['durasi'] ?? '05:00') ?>" placeholder="Contoh: 06:30">
    </div>

    <div class="form-group">
      <label>Tanggal</label>
      <input type="date" name="tanggal_video" class="form-control" value="<?= e($editVideo['tanggal'] ?? date('Y-m-d')) ?>">
    </div>

    <div class="form-group full">
      <label>Thumbnail Video (otomatis disamakan dengan thumbnail YouTube; unggah hanya jika ingin kustom)</label>
      <?php
        $editYtId = !empty($editVideo['youtube_id']) ? $editVideo['youtube_id'] : extractYoutubeId($editVideo['youtube_url'] ?? '');
        $vThumbPrev = '';
        if (!empty($editVideo)) {
            if ($editYtId && (empty($editVideo['thumbnail']) || strpos($editVideo['thumbnail'], 'assets/images/') === 0)) {
                $vThumbPrev = "https://img.youtube.com/vi/{$editYtId}/hqdefault.jpg";
            } elseif (!empty($editVideo['thumbnail'])) {
                $vThumbPrev = strpos($editVideo['thumbnail'], 'http') === 0 ? $editVideo['thumbnail'] : '../' . $editVideo['thumbnail'];
            }
        }
      ?>
      <?php if ($vThumbPrev !== ''): ?>
        <div style="display:flex;align-items:center;gap:14px;margin:4px 0 8px;padding:10px;border:1px solid var(--border);border-radius:10px;background:#f8faf8;flex-wrap:wrap;">
          <img src="<?= e($vThumbPrev) ?>" alt="Thumbnail video saat ini" style="width:136px;height:78px;object-fit:cover;border-radius:8px;">
          <div style="font-size:.82rem;color:var(--muted);">
            <strong style="display:block;color:var(--emerald-900);">Thumbnail Video Aktif</strong>
            Begitu Anda memasukkan link YouTube dan menyimpan, thumbnail otomatis mengikuti thumbnail asli YouTube.
          </div>
        </div>
      <?php endif; ?>
      <input type="file" name="thumbnail_video" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div>

    <div class="form-group full">
      <label>Deskripsi Singkat Video</label>
      <textarea name="deskripsi_video" class="form-control" style="min-height:66px;"><?= e($editVideo['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="form-group full">
      <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> <?= $editVideo ? 'Simpan Perubahan Video & Thumbnail' : 'Tambah Video YouTube' ?>
      </button>
    </div>
  </form>
</div>

<!-- DAFTAR VIDEO YOUTUBE -->
<div class="panel">
  <div class="panel-head"><h3>Daftar Video YouTube (<?= count($videos) ?>)</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>Thumbnail</th><th>Judul &amp; Tautan</th><th>Kategori</th><th>Durasi</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($videos as $v): ?>
          <?php
            $ytIdRow = !empty($v['youtube_id']) ? $v['youtube_id'] : extractYoutubeId($v['youtube_url'] ?? '');
            if ($ytIdRow && (empty($v['thumbnail']) || strpos((string)$v['thumbnail'], 'uploads/') !== 0)) {
                $thumb = "https://img.youtube.com/vi/{$ytIdRow}/hqdefault.jpg";
            } else {
                $thumb = strpos((string)$v['thumbnail'], 'http') === 0 ? $v['thumbnail'] : '../' . $v['thumbnail'];
            }
          ?>
          <tr>
            <td><img src="<?= e($thumb) ?>" alt="<?= e($v['judul']) ?>" style="width:96px;height:60px;object-fit:cover;border-radius:8px;border:1px solid var(--border);"></td>
            <td>
              <strong><?= e($v['judul']) ?></strong><br>
              <small style="color:var(--muted);">
                <?= !empty($v['youtube_id']) ? 'Embed ID: <code>' . e($v['youtube_id']) . '</code>' : 'Link eksternal YouTube' ?>
              </small>
            </td>
            <td><span class="badge badge-info"><?= e($v['kategori']) ?></span></td>
            <td><?= e($v['durasi']) ?></td>
            <td style="white-space:nowrap;">
              <a href="galeri.php?edit_video=<?= (int)$v['id'] ?>#form-video" class="btn btn-outline btn-sm" title="Edit & Ubah Thumbnail"><i class="fa-solid fa-pen"></i> Edit</a>
              <a href="<?= e($v['youtube_url']) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm" title="Buka YouTube"><i class="fa-brands fa-youtube"></i></a>
              <form method="post" action="galeri.php" style="display:inline;" onsubmit="return confirm('Hapus video ini?');">
                <input type="hidden" name="action" value="delete_video">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- PANEL TAMBAH / EDIT FOTO GALERI -->
<div class="panel" id="form-foto">
  <div class="panel-head">
    <h3><?= $editFoto ? 'Edit Dokumentasi &amp; Ubah Foto Galeri' : 'Unggah Dokumentasi Foto Baru' ?></h3>
    <?php if ($editFoto): ?>
      <a href="galeri.php" class="btn btn-outline btn-sm">Batal Edit</a>
    <?php endif; ?>
  </div>

  <form method="post" action="galeri.php" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="action" value="save_foto">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id_foto" value="<?= (int)($editFoto['id'] ?? 0) ?>">
    <input type="hidden" name="existing_gambar" value="<?= e($editFoto['gambar'] ?? '') ?>">

    <div class="form-group">
      <label>Judul Dokumentasi *</label>
      <input type="text" name="judul" class="form-control" required value="<?= e($editFoto['judul'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label>Kategori</label>
      <select name="kategori" class="form-control">
        <?php foreach (['Kegiatan Santri', 'Fasilitas', 'Pembelajaran', 'Prestasi & Acara'] as $kf): ?>
          <option value="<?= e($kf) ?>" <?= ($editFoto['kategori'] ?? '') === $kf ? 'selected' : '' ?>><?= e($kf) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label>Tanggal Kegiatan</label>
      <input type="date" name="tanggal" class="form-control" value="<?= e($editFoto['tanggal'] ?? date('Y-m-d')) ?>">
    </div>

    <div class="form-group">
      <label><?= $editFoto ? 'Ganti File Foto (Opsional, maks 4MB)' : 'Pilih File Foto * (JPG/PNG/WEBP, maks 4MB)' ?></label>
      <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp" <?= $editFoto ? '' : 'required' ?>>
    </div>

    <?php if (!empty($editFoto['gambar'])): ?>
      <div class="form-group full">
        <div style="display:flex;align-items:center;gap:14px;padding:10px;border:1px solid var(--border);border-radius:10px;background:#f8faf8;">
          <img src="../<?= e($editFoto['gambar']) ?>" alt="Foto saat ini" style="width:128px;height:80px;object-fit:cover;border-radius:8px;">
          <small style="color:var(--muted);">Foto saat ini: <code><?= e($editFoto['gambar']) ?></code><br>Unggah file baru di atas jika ingin mengganti gambarnya.</small>
        </div>
      </div>
    <?php endif; ?>

    <div class="form-group full">
      <label>Deskripsi Singkat</label>
      <textarea name="deskripsi" class="form-control" style="min-height:70px;"><?= e($editFoto['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="form-group full">
      <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> <?= $editFoto ? 'Simpan Perubahan Foto' : 'Simpan Foto ke Galeri' ?>
      </button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h3>Daftar Foto Galeri (<?= count($photos) ?>)</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>Pratinjau</th><th>Judul &amp; Deskripsi</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($photos as $p): ?>
          <tr>
            <td><img src="../<?= e($p['gambar']) ?>" alt="<?= e($p['judul']) ?>" style="width:92px;height:62px;object-fit:cover;border-radius:8px;border:1px solid var(--border);"></td>
            <td><strong><?= e($p['judul']) ?></strong><br><small style="color:var(--muted);"><?= e($p['deskripsi']) ?></small></td>
            <td><span class="badge badge-info"><?= e($p['kategori']) ?></span></td>
            <td><?= e(formatTanggalIndo($p['tanggal'])) ?></td>
            <td style="white-space:nowrap;">
              <a href="galeri.php?edit_foto=<?= (int)$p['id'] ?>#form-foto" class="btn btn-outline btn-sm" title="Edit & Ganti Foto"><i class="fa-solid fa-pen"></i> Edit</a>
              <form method="post" action="galeri.php" style="display:inline;" onsubmit="return confirm('Hapus foto ini?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/layout_bottom.php'; ?>
