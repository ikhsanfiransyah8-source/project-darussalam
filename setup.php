<?php
/**
 * Script Instalasi & Verifikasi Database Otomatis
 * Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 */
require_once __DIR__ . '/config/database.php';

$status = 'info';
$messages = [];

try {
    $pdo = getDB();
    $tables = ['admin_users', 'berita', 'galeri', 'psb_pendaftar', 'pesan_kontak', 'pengaturan'];
    $counts = [];
    foreach ($tables as $t) {
        $counts[$t] = (int)$pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    }
    $status = 'success';
    $messages[] = 'Database <strong>' . DB_NAME . '</strong> berhasil terhubung dan seluruh tabel siap digunakan.';
} catch (Throwable $e) {
    $status = 'error';
    $messages[] = 'Terjadi kesalahan: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $counts = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup Database - Pondok Pesantren Darussalam Tasikmalaya</title>
  <style>
    body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #f4f7f5; color: #182420; margin: 0; padding: 32px 16px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
    .box { max-width: 640px; width: 100%; background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 20px 50px rgba(11,79,58,.08); border: 1px solid #dce6e0; }
    .head { display: flex; align-items: center; gap: 14px; border-bottom: 1px solid #e7efea; padding-bottom: 18px; margin-bottom: 20px; }
    .head img { width: 52px; height: 52px; }
    h1 { font-size: 1.35rem; margin: 0; color: #0b4f3a; }
    .sub { font-size: .9rem; color: #52635d; margin-top: 3px; }
    .alert { padding: 14px 16px; border-radius: 10px; margin-bottom: 18px; font-size: .95rem; line-height: 1.5; }
    .alert.success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
    .alert.error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
    table { width: 100%; border-collapse: collapse; margin: 16px 0 22px; font-size: .92rem; }
    th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #edf2ef; }
    th { background: #f7faf8; color: #0b4f3a; font-weight: 600; }
    .cred { background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 14px 16px; font-size: .9rem; color: #78350f; margin-bottom: 22px; }
    .actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn { display: inline-block; padding: 11px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: .93rem; }
    .btn-primary { background: #0b4f3a; color: #fff; }
    .btn-outline { background: #eef4f1; color: #0b4f3a; }
  </style>
</head>
<body>
  <div class="box">
    <div class="head">
      <img src="assets/images/logo.svg" alt="Logo Darussalam">
      <div>
        <h1>Instalasi &amp; Status Database</h1>
        <div class="sub">Pondok Pesantren Darussalam Rajapolah Tasikmalaya</div>
      </div>
    </div>

    <?php foreach ($messages as $m): ?>
      <div class="alert <?= $status ?>"><?= $m ?></div>
    <?php endforeach; ?>

    <?php if (!empty($counts)): ?>
      <table>
        <thead>
          <tr><th>Nama Tabel</th><th>Jumlah Data</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($counts as $tbl => $cnt): ?>
            <tr>
              <td><code><?= $tbl ?></code></td>
              <td><?= $cnt ?> baris</td>
              <td style="color:#059669;font-weight:600;">Siap</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="cred">
        <strong>Akses Panel Admin Default:</strong><br>
        Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>darussalam123</code><br>
        <small>Konfigurasi MySQL aktif: Host <code>localhost</code>, User <code>soute</code>, Database <code>db_darussalam_tasik</code>.</small>
      </div>
    <?php endif; ?>

    <div class="actions">
      <a class="btn btn-primary" href="index.php">Buka Website Utama</a>
      <a class="btn btn-outline" href="admin/login.php">Buka Panel Admin</a>
    </div>
  </div>
</body>
</html>
