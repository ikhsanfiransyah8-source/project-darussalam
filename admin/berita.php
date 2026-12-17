<?php
require_once __DIR__ . '/auth.php';
$adminPage = 'berita';
$adminTitle = 'Kelola Berita & Artikel';
require_once __DIR__ . '/layout_top.php';

$msg = '';
$err = '';
$editRow = null;

// Hapus berita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM `berita` WHERE `id` = ?")->execute([$id]);
        $msg = 'Berita berhasil dihapus.';
    }
}

// Simpan (Tambah / Edit) berita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Token keamanan tidak valid.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $judul = trim((string)($_POST['judul'] ?? ''));
        $kategori = trim((string)($_POST['kategori'] ?? 'Berita Pondok'));
        $ringkasan = trim((string)($_POST['ringkasan'] ?? ''));
        $kontenRaw = trim((string)($_POST['konten'] ?? ''));
        $penulis = trim((string)($_POST['penulis'] ?? 'Tim Media Darussalam'));
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $tanggal = trim((string)($_POST['tanggal_terbit'] ?? date('Y-m-d')));
        $existingGambar = trim((string)($_POST['existing_gambar'] ?? 'assets/images/hero-campus.jpg'));

        if ($judul === '' || $ringkasan === '' || $kontenRaw === '') {
            $err = 'Judul, ringkasan, dan konten wajib diisi.';
        } else {
            $upload = handleImageUpload('gambar', $existingGambar ?: 'assets/images/hero-campus.jpg');
            if (!$upload['ok']) {
                $err = $upload['error'];
            } else {
                // Bungkus paragraf otomatis jika admin mengetik teks biasa tanpa tag HTML <p>
                $kontenHtml = strpos($kontenRaw, '<p>') !== false
                    ? $kontenRaw
                    : '<p>' . nl2br(e($kontenRaw)) . '</p>';

                if ($id > 0) {
                    $stmt = $pdo->prepare(
                        "UPDATE `berita`
                         SET `judul` = ?, `kategori` = ?, `ringkasan` = ?, `konten` = ?, `gambar` = ?, `penulis` = ?, `status` = ?, `tanggal_terbit` = ?
                         WHERE `id` = ?"
                    );
                    $stmt->execute([$judul, $kategori, $ringkasan, $kontenHtml, $upload['path'], $penulis, $status, $tanggal, $id]);
                    $msg = 'Berita berhasil diperbarui.';
                } else {
                    $baseSlug = createSlug($judul);
                    $slug = $baseSlug;
                    $check = $pdo->prepare("SELECT COUNT(*) FROM `berita` WHERE `slug` = ?");
                    $check->execute([$slug]);
                    if ((int)$check->fetchColumn() > 0) {
                        $slug = $baseSlug . '-' . time();
                    }

                    $stmt = $pdo->prepare(
                        "INSERT INTO `berita` (`judul`, `slug`, `kategori`, `ringkasan`, `konten`, `gambar`, `penulis`, `status`, `tanggal_terbit`)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    $stmt->execute([$judul, $slug, $kategori, $ringkasan, $kontenHtml, $upload['path'], $penulis, $status, $tanggal]);
                    $msg = 'Berita baru berhasil diterbitkan.';
                }
            }
        }
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM `berita` WHERE `id` = ? LIMIT 1");
    $stmt->execute([(int)$_GET['edit']]);
    $editRow = $stmt->fetch() ?: null;
}

$rows = $pdo->query("SELECT * FROM `berita` ORDER BY `tanggal_terbit` DESC, `id` DESC")->fetchAll();
?>

<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3><?= $editRow ? 'Edit Berita / Artikel' : 'Tulis Berita / Artikel Baru' ?></h3>
    <?php if ($editRow): ?>
      <a href="berita.php" class="btn btn-outline btn-sm">Batal Edit</a>
    <?php endif; ?>
  </div>

  <form method="post" action="berita.php" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">
    <input type="hidden" name="existing_gambar" value="<?= e($editRow['gambar'] ?? 'assets/images/hero-campus.jpg') ?>">

    <div class="form-group full">
      <label>Judul Berita / Artikel *</label>
      <input type="text" name="judul" class="form-control" required value="<?= e($editRow['judul'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label>Kategori</label>
      <select name="kategori" class="form-control">
        <?php foreach (['Berita Pondok', 'Artikel Islami', 'Prestasi Santri', 'Pengumuman'] as $k): ?>
          <option value="<?= e($k) ?>" <?= ($editRow['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label>Tanggal Terbit</label>
      <input type="date" name="tanggal_terbit" class="form-control" value="<?= e($editRow['tanggal_terbit'] ?? date('Y-m-d')) ?>">
    </div>

    <div class="form-group">
      <label>Penulis</label>
      <input type="text" name="penulis" class="form-control" value="<?= e($editRow['penulis'] ?? 'Tim Media Darussalam') ?>">
    </div>

    <div class="form-group">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="published" <?= ($editRow['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published (Tampil)</option>
        <option value="draft" <?= ($editRow['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Sembunyikan)</option>
      </select>
    </div>

    <div class="form-group full">
      <label>Thumbnail / Gambar Sampul Berita (JPG/PNG/WEBP, maks 4MB)</label>
      <?php if (!empty($editRow['gambar'])): ?>
        <div style="display:flex;align-items:center;gap:14px;margin:4px 0 8px;padding:10px;border:1px solid var(--border);border-radius:10px;background:#f8faf8;flex-wrap:wrap;">
          <img src="../<?= e($editRow['gambar']) ?>" alt="Thumbnail saat ini" style="width:128px;height:80px;object-fit:cover;border-radius:8px;">
          <div style="font-size:.82rem;color:var(--muted);">
            <strong style="display:block;color:var(--emerald-900);">Thumbnail Saat Ini</strong>
            <code><?= e($editRow['gambar']) ?></code><br>
            Pilih file gambar baru di bawah jika ingin mengganti thumbnail berita ini.
          </div>
        </div>
      <?php endif; ?>
      <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div>

    <div class="form-group full">
      <label>Ringkasan Singkat *</label>
      <textarea name="ringkasan" class="form-control" style="min-height:76px;" required><?= e($editRow['ringkasan'] ?? '') ?></textarea>
    </div>

    <div class="form-group full">
      <label>Isi Artikel Lengkap * (mendukung teks biasa atau HTML sederhana)</label>
      <textarea name="konten" class="form-control" style="min-height:170px;" required><?= e($editRow['konten'] ?? '') ?></textarea>
    </div>

    <div class="form-group full">
      <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> <?= $editRow ? 'Simpan Perubahan' : 'Terbitkan Berita' ?>
      </button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head">
    <h3>Daftar Berita &amp; Artikel (<?= count($rows) ?>)</h3>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Thumbnail</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Views</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td>
              <img src="../<?= e($r['gambar']) ?>" alt="<?= e($r['judul']) ?>"
                   style="width:86px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--border);display:block;">
            </td>
            <td>
              <strong><?= e($r['judul']) ?></strong><br>
              <small style="color:var(--muted);">Oleh <?= e($r['penulis']) ?></small>
            </td>
            <td><?= e($r['kategori']) ?></td>
            <td><?= e(formatTanggalIndo($r['tanggal_terbit'])) ?></td>
            <td><?= (int)$r['views'] ?></td>
            <td>
              <span class="badge <?= $r['status'] === 'published' ? 'badge-success' : 'badge-warning' ?>">
                <?= e($r['status']) ?>
              </span>
            </td>
            <td style="white-space:nowrap;">
              <a href="../berita-detail.php?slug=<?= urlencode($r['slug']) ?>" target="_blank" class="btn btn-outline btn-sm" title="Lihat"><i class="fa-regular fa-eye"></i></a>
              <a href="berita.php?edit=<?= (int)$r['id'] ?>" class="btn btn-outline btn-sm" title="Edit & Ganti Thumbnail"><i class="fa-solid fa-pen"></i></a>
              <form method="post" action="berita.php" style="display:inline;" onsubmit="return confirm('Hapus berita ini?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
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
