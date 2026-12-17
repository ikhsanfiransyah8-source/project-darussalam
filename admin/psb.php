<?php
require_once __DIR__ . '/auth.php';
$adminPage = 'psb';
$adminTitle = 'Kelola Pendaftar Santri Baru (PSB)';
require_once __DIR__ . '/layout_top.php';

$msg = '';
$statuses = ['Menunggu Verifikasi', 'Terverifikasi', 'Lulus Seleksi', 'Daftar Ulang', 'Tidak Lulus'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $act = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($act === 'update_status' && $id > 0) {
        $newStatus = trim((string)($_POST['status_pendaftaran'] ?? 'Menunggu Verifikasi'));
        $catatan   = trim((string)($_POST['catatan_panitia'] ?? ''));
        if (in_array($newStatus, $statuses, true)) {
            $pdo->prepare("UPDATE `psb_pendaftar` SET `status_pendaftaran` = ?, `catatan_panitia` = ? WHERE `id` = ?")
                ->execute([$newStatus, $catatan, $id]);
            $msg = 'Status dan catatan panitia berhasil diperbarui.';
        }
    } elseif ($act === 'delete' && $id > 0) {
        $pdo->prepare("DELETE FROM `psb_pendaftar` WHERE `id` = ?")->execute([$id]);
        $msg = 'Data pendaftar berhasil dihapus.';
    }
}

$filterJenjang = trim($_GET['jenjang'] ?? '');
$filterStatus  = trim($_GET['status'] ?? '');
$where = [];
$params = [];

if ($filterJenjang !== '') {
    $where[] = "`jenjang` = ?";
    $params[] = $filterJenjang;
}
if ($filterStatus !== '') {
    $where[] = "`status_pendaftaran` = ?";
    $params[] = $filterStatus;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT * FROM `psb_pendaftar` {$whereSql} ORDER BY `id` DESC");
$stmt->execute($params);
$pendaftar = $stmt->fetchAll();
?>

<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
  <form method="get" action="psb.php" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
    <select name="jenjang" class="form-control" style="max-width:210px;">
      <option value="">Semua Jenjang</option>
      <?php foreach (['SMP Terpadu', 'SMA Terpadu', 'KMI Intensif', "Ma'had Aly"] as $j): ?>
        <option value="<?= e($j) ?>" <?= $filterJenjang === $j ? 'selected' : '' ?>><?= e($j) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="status" class="form-control" style="max-width:220px;">
      <option value="">Semua Status</option>
      <?php foreach ($statuses as $st): ?>
        <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="psb.php" class="btn btn-outline btn-sm">Reset</a>
  </form>
</div>

<div class="panel">
  <div class="panel-head">
    <h3>Data Calon Santri (<?= count($pendaftar) ?>)</h3>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>No. PSB &amp; Tgl</th>
          <th>Calon Santri</th>
          <th>Jenjang &amp; Asal</th>
          <th>Berkas Persyaratan</th>
          <th>Orang Tua &amp; WA</th>
          <th>Update Status &amp; Catatan Panitia</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pendaftar)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--muted);">Belum ada data pendaftar.</td></tr>
        <?php else: ?>
          <?php foreach ($pendaftar as $row): ?>
            <tr>
              <td>
                <strong><?= e($row['no_pendaftaran']) ?></strong><br>
                <small style="color:var(--muted);"><?= e(formatTanggalIndo($row['created_at'])) ?></small>
              </td>
              <td>
                <strong><?= e($row['nama_lengkap']) ?></strong><br>
                <small style="color:var(--muted);">NISN: <?= e($row['nisn']) ?> • <?= e($row['jenis_kelamin']) ?></small><br>
                <small style="color:var(--muted);"><?= e($row['tempat_lahir']) ?>, <?= e(formatTanggalIndo($row['tanggal_lahir'])) ?></small>
              </td>
              <td>
                <span class="badge badge-info"><?= e($row['jenjang']) ?></span><br>
                <small><?= e($row['asal_sekolah']) ?></small>
              </td>
              <td style="min-width:130px;">
                <div style="display:flex;flex-direction:column;gap:5px;">
                  <?php if (!empty($row['berkas_foto'])): ?>
                    <a href="../<?= e($row['berkas_foto']) ?>" target="_blank" class="badge badge-success"><i class="fa-regular fa-image"></i> Pas Foto</a>
                  <?php else: ?>
                    <span class="badge badge-warning">Foto: Belum</span>
                  <?php endif; ?>

                  <?php if (!empty($row['berkas_kk'])): ?>
                    <a href="../<?= e($row['berkas_kk']) ?>" target="_blank" class="badge badge-success"><i class="fa-regular fa-file-lines"></i> Lihat KK</a>
                  <?php else: ?>
                    <span class="badge badge-warning">KK: Belum</span>
                  <?php endif; ?>

                  <?php if (!empty($row['berkas_akta'])): ?>
                    <a href="../<?= e($row['berkas_akta']) ?>" target="_blank" class="badge badge-success"><i class="fa-regular fa-file-pdf"></i> Lihat Akta</a>
                  <?php else: ?>
                    <span class="badge badge-warning">Akta: Belum</span>
                  <?php endif; ?>
                </div>
              </td>
              <td>
                <small>Ayah: <?= e($row['nama_ayah']) ?><br>Ibu: <?= e($row['nama_ibu']) ?><br>WA: <strong><?= e($row['no_whatsapp']) ?></strong></small>
              </td>
              <td style="min-width:240px;">
                <form method="post" action="psb.php" style="display:flex;flex-direction:column;gap:6px;">
                  <input type="hidden" name="action" value="update_status">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <select name="status_pendaftaran" class="form-control" style="padding:6px 8px;font-size:.82rem;">
                    <?php foreach ($statuses as $st): ?>
                      <option value="<?= e($st) ?>" <?= $row['status_pendaftaran'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="text" name="catatan_panitia" class="form-control" style="padding:6px 8px;font-size:.82rem;"
                         value="<?= e($row['catatan_panitia']) ?>" placeholder="Catatan untuk wali santri...">
                  <button type="submit" class="btn btn-primary btn-sm">Simpan Status</button>
                </form>
              </td>
              <td style="white-space:nowrap;">
                <a href="../psb-kartu.php?id=<?= (int)$row['id'] ?>" target="_blank" class="btn btn-outline btn-sm" title="Cetak Kartu PSB">
                  <i class="fa-solid fa-print"></i>
                </a>
                <form method="post" action="psb.php" style="display:inline;" onsubmit="return confirm('Hapus data pendaftar ini?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/layout_bottom.php'; ?>
