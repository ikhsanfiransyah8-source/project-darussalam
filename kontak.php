<?php
require_once __DIR__ . '/config/helpers.php';
$pdo = getDB();
$site = getSiteSettings();
$pageTitle = 'Kontak & Lokasi';
$currentPage = 'kontak';

$errors = [];
$sent = false;
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        foreach (['nama', 'email', 'no_telepon', 'subjek', 'pesan'] as $f) {
            $old[$f] = trim((string)($_POST[$f] ?? ''));
        }
        if ($old['nama'] === '') $errors[] = 'Nama lengkap wajib diisi.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Alamat email tidak valid.';
        if ($old['subjek'] === '') $errors[] = 'Subjek pesan wajib diisi.';
        if (mb_strlen($old['pesan']) < 10) $errors[] = 'Isi pesan minimal 10 karakter.';

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                "INSERT INTO `pesan_kontak` (`nama`, `email`, `no_telepon`, `subjek`, `pesan`)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $old['nama'],
                $old['email'],
                $old['no_telepon'] ?: null,
                $old['subjek'],
                $old['pesan']
            ]);
            $sent = true;
            $old = [];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero geo-pattern">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i>
      <span>Kontak &amp; Lokasi</span>
    </div>
    <h1>Hubungi Pondok Pesantren Darussalam</h1>
    <p>Kami siap menyambut silaturahim, kunjungan wali santri, serta pertanyaan seputar pendidikan dan Pendaftaran Santri Baru (PSB).</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cards-grid-3" style="margin-bottom:40px;">
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-solid fa-location-dot"></i></div>
        <h3>Alamat Kampus</h3>
        <p><?= e($site['alamat']) ?></p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-brands fa-whatsapp"></i></div>
        <h3>Telepon &amp; WhatsApp</h3>
        <p>Sekretariat &amp; Panitia PSB:<br><strong><a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>" target="_blank" rel="noopener"><?= e($site['telepon']) ?></a></strong></p>
      </div>
      <div class="edu-card">
        <div class="edu-icon"><i class="fa-regular fa-envelope"></i></div>
        <h3>Email &amp; Jam Layanan</h3>
        <p><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a><br>Senin – Ahad, 08.00 – 16.00 WIB</p>
      </div>
    </div>

    <div style="margin-bottom:42px;" id="live-lokasi">
      <?php $liveMapId = 'kontakLiveMap'; require __DIR__ . '/includes/live-map.php'; ?>
    </div>

    <div class="split-grid" style="align-items:start;">
      <!-- Form Pesan -->
      <div class="card-panel">
        <span class="section-eyebrow"><i class="fa-regular fa-paper-plane"></i> Kirim Pesan</span>
        <h2 style="font-family:var(--font-serif);color:var(--emerald-900);margin-bottom:8px;">Formulir Kontak Sekretariat</h2>
        <p style="margin-bottom:20px;">Silakan tinggalkan pesan atau pertanyaan Anda, tim sekretariat kami akan segera merespons.</p>

        <?php if ($sent): ?>
          <div class="alert alert-success">
            <span><strong>Alhamdulillah, pesan terkirim!</strong> Terima kasih telah menghubungi Pondok Pesantren Darussalam Rajapolah.</span>
            <button type="button" class="alert-close">&times;</button>
          </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <div>
              <ul style="margin:0;padding-left:18px;">
                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
              </ul>
            </div>
            <button type="button" class="alert-close">&times;</button>
          </div>
        <?php endif; ?>

        <form method="post" action="kontak.php" class="form-grid">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" class="form-control" required value="<?= e($old['nama'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label for="email">Alamat Email *</label>
            <input type="email" id="email" name="email" class="form-control" required value="<?= e($old['email'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label for="no_telepon">No. WhatsApp / Telepon</label>
            <input type="tel" id="no_telepon" name="no_telepon" class="form-control" value="<?= e($old['no_telepon'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label for="subjek">Subjek Pesan *</label>
            <input type="text" id="subjek" name="subjek" class="form-control" required value="<?= e($old['subjek'] ?? '') ?>" placeholder="Contoh: Info Biaya & Kunjungan PSB">
          </div>
          <div class="form-group full">
            <label for="pesan">Isi Pesan *</label>
            <textarea id="pesan" name="pesan" class="form-control" required placeholder="Tuliskan pertanyaan atau pesan Anda secara lengkap..."><?= e($old['pesan'] ?? '') ?></textarea>
          </div>
          <div class="form-group full">
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
              <i class="fa-solid fa-paper-plane"></i> Kirim Pesan Sekarang
            </button>
          </div>
        </form>
      </div>

      <!-- Panduan Akses & Kunjungan -->
      <div class="card-panel">
        <span class="section-eyebrow"><i class="fa-solid fa-route"></i> Panduan Akses</span>
        <h3 style="font-family:var(--font-serif);color:var(--emerald-900);margin-bottom:12px;">
          Akses Menuju Kampus Darussalam Rajapolah
        </h3>
        <p>Lokasi Pondok Pesantren Darussalam sangat strategis dan mudah diakses dari jalur utama nasional Bandung – Tasikmalaya – Jawa Tengah:</p>
        <div style="display:flex;flex-direction:column;gap:14px;margin-top:16px;">
          <div style="padding:14px 16px;border-radius:12px;background:var(--emerald-50);border-left:4px solid var(--emerald-800);">
            <strong>Dari Arah Bandung / Garut / Limbangan</strong>
            <p style="margin:4px 0 0;font-size:.88rem;">Melalui Jalur Nasional Gentong – Ciawi – Flyover Rajapolah, lanjut ke arah Desa Tanjungpura (Kp. Narunggul), sekitar 5–10 menit dari pusat Kecamatan Rajapolah.</p>
          </div>
          <div style="padding:14px 16px;border-radius:12px;background:var(--gold-100);border-left:4px solid var(--gold-600);">
            <strong>Dari Arah Kota Tasikmalaya / Ciamis</strong>
            <p style="margin:4px 0 0;font-size:.88rem;">Menuju arah utara lewat Jalan Raya Indihiang – Rajapolah (sekitar 20–25 menit dari pusat Kota Tasikmalaya / Stasiun Tasikmalaya).</p>
          </div>
          <div style="padding:14px 16px;border-radius:12px;background:var(--bg-subtle);border-left:4px solid var(--emerald-700);">
            <strong>Jadwal Kunjungan &amp; Survey Pondok</strong>
            <p style="margin:4px 0 0;font-size:.88rem;">Kunjungan wali santri &amp; calon pendaftar PSB dilayani setiap hari pukul <strong>08.00 – 16.00 WIB</strong>. Disarankan konfirmasi terlebih dahulu melalui WhatsApp Sekretariat.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
