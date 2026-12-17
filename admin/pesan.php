<?php
require_once __DIR__ . '/auth.php';
$adminPage = 'pesan';
$adminTitle = 'Kotak Masuk Pesan Kontak';
require_once __DIR__ . '/layout_top.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    $act = $_POST['action'] ?? '';
    if ($act === 'read' && $id > 0) {
        $pdo->prepare("UPDATE `pesan_kontak` SET `status_baca` = 1 WHERE `id` = ?")->execute([$id]);
        $msg = 'Pesan ditandai sudah dibaca.';
    } elseif ($act === 'delete' && $id > 0) {
        $pdo->prepare("DELETE FROM `pesan_kontak` WHERE `id` = ?")->execute([$id]);
        $msg = 'Pesan berhasil dihapus.';
    }
}

$messages = $pdo->query("SELECT * FROM `pesan_kontak` ORDER BY `status_baca` ASC, `id` DESC")->fetchAll();
?>

<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3>Daftar Pesan Masuk (<?= count($messages) ?>)</h3>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Pengirim</th>
          <th>Subjek &amp; Isi Pesan</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($messages)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--muted);">Belum ada pesan masuk.</td></tr>
        <?php else: ?>
          <?php foreach ($messages as $m): ?>
            <tr>
              <td style="min-width:170px;">
                <strong><?= e($m['nama']) ?></strong><br>
                <small style="color:var(--muted);"><?= e($m['email']) ?></small><br>
                <?php if (!empty($m['no_telepon'])): ?>
                  <small style="color:var(--emerald-800);font-weight:600;"><?= e($m['no_telepon']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= e($m['subjek']) ?></strong>
                <p style="margin:4px 0 0;color:#33453e;font-size:.86rem;"><?= nl2br(e($m['pesan'])) ?></p>
              </td>
              <td style="white-space:nowrap;"><?= e(formatTanggalIndo($m['created_at'])) ?></td>
              <td>
                <?= $m['status_baca'] ? '<span class="badge badge-success">Dibaca</span>' : '<span class="badge badge-warning">Baru</span>' ?>
              </td>
              <td style="white-space:nowrap;">
                <?php if (!$m['status_baca']): ?>
                  <form method="post" action="pesan.php" style="display:inline;">
                    <input type="hidden" name="action" value="read">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <button type="submit" class="btn btn-primary btn-sm" title="Tandai Dibaca"><i class="fa-solid fa-check"></i></button>
                  </form>
                <?php endif; ?>
                <form method="post" action="pesan.php" style="display:inline;" onsubmit="return confirm('Hapus pesan ini?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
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
