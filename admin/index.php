<?php
require_once __DIR__ . '/auth.php';
$adminPage = 'index';
$adminTitle = 'Dashboard Overview';
require_once __DIR__ . '/layout_top.php';

$totalPsb    = (int)$pdo->query("SELECT COUNT(*) FROM `psb_pendaftar`")->fetchColumn();
$totalBerita = (int)$pdo->query("SELECT COUNT(*) FROM `berita`")->fetchColumn();
$totalGaleri = (int)$pdo->query("SELECT COUNT(*) FROM `galeri`")->fetchColumn();
$totalPesan  = (int)$pdo->query("SELECT COUNT(*) FROM `pesan_kontak`")->fetchColumn();

$recentPsb = $pdo->query("SELECT * FROM `psb_pendaftar` ORDER BY `id` DESC LIMIT 6")->fetchAll();
$recentPesan = $pdo->query("SELECT * FROM `pesan_kontak` ORDER BY `id` DESC LIMIT 4")->fetchAll();
?>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-icon"><i class="fa-solid fa-user-graduate"></i></div>
    <div><div class="kpi-val"><?= $totalPsb ?></div><div class="kpi-lbl">Total Pendaftar PSB</div></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon"><i class="fa-regular fa-newspaper"></i></div>
    <div><div class="kpi-val"><?= $totalBerita ?></div><div class="kpi-lbl">Berita &amp; Artikel</div></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon"><i class="fa-regular fa-images"></i></div>
    <div><div class="kpi-val"><?= $totalGaleri ?></div><div class="kpi-lbl">Foto Galeri</div></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon"><i class="fa-regular fa-envelope"></i></div>
    <div><div class="kpi-val"><?= $totalPesan ?></div><div class="kpi-lbl">Pesan Masuk</div></div>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h3>Pendaftar Santri Baru Terbaru</h3>
    <a href="psb.php" class="btn btn-primary btn-sm">Kelola Semua PSB</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>No. Pendaftaran</th>
          <th>Nama Calon Santri</th>
          <th>Jenjang</th>
          <th>Asal Sekolah</th>
          <th>WhatsApp</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentPsb)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--muted);">Belum ada data pendaftar.</td></tr>
        <?php else: ?>
          <?php foreach ($recentPsb as $row): ?>
            <tr>
              <td><strong><?= e($row['no_pendaftaran']) ?></strong></td>
              <td><?= e($row['nama_lengkap']) ?></td>
              <td><?= e($row['jenjang']) ?></td>
              <td><?= e($row['asal_sekolah']) ?></td>
              <td><?= e($row['no_whatsapp']) ?></td>
              <td><span class="badge <?= e(getStatusBadgeClass($row['status_pendaftaran'])) ?>"><?= e($row['status_pendaftaran']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h3>Pesan Kontak Terbaru</h3>
    <a href="pesan.php" class="btn btn-outline btn-sm">Buka Kotak Masuk</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>Pengirim</th><th>Subjek</th><th>Tanggal</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (empty($recentPesan)): ?>
          <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada pesan masuk.</td></tr>
        <?php else: ?>
          <?php foreach ($recentPesan as $msg): ?>
            <tr>
              <td><strong><?= e($msg['nama']) ?></strong><br><small style="color:var(--muted);"><?= e($msg['email']) ?></small></td>
              <td><?= e($msg['subjek']) ?></td>
              <td><?= e(formatTanggalIndo($msg['created_at'])) ?></td>
              <td>
                <?= $msg['status_baca'] ? '<span class="badge badge-success">Dibaca</span>' : '<span class="badge badge-warning">Baru</span>' ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/layout_bottom.php'; ?>
