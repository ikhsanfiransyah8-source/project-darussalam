<?php
/**
 * Seksi Testimoni Wali Santri & Alumni + Sebaran Kampus Lulusan
 * Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 */
$testimoniList = [
    [
        'nama'   => 'H. Dedi Kurniawan, S.E.',
        'peran'  => 'Wali Santri SMA Terpadu • Kota Bandung',
        'inisial'=> 'DK',
        'kutipan'=> 'Alhamdulillah, baru satu tahun di Darussalam Rajapolah, perubahan adab dan kemandirian putri kami sangat terasa. Shalat tepat waktu, hafalan Al-Qur\'annya bertambah, dan sekarang percaya diri berpidato dalam bahasa Inggris dan Arab.',
        'rating' => 5,
    ],
    [
        'nama'   => 'Ustadz M. Iqbal Maulana, Lc.',
        'peran'  => 'Alumni Darussalam • Mahasiswa Univ. Al-Azhar Kairo, Mesir',
        'inisial'=> 'IM',
        'kutipan'=> 'Kurikulum KMI dan kajian kitab kuning di Pondok Pesantren Darussalam benar-benar menjadi fondasi kuat saat saya mengikuti seleksi dan perkuliahan di Al-Azhar Mesir. Panca Jiwa Pondok selalu melekat ke mana pun kami melangkah.',
        'rating' => 5,
    ],
    [
        'nama'   => 'Ibu Hj. Rina Marlina',
        'peran'  => 'Wali Santri SMP Terpadu • Jakarta Timur',
        'inisial'=> 'RM',
        'kutipan'=> 'Awalnya khawatir melepas anak ke pesantren jauh dari rumah, namun lingkungan Rajapolah yang asri, asrama yang bersih, dan perhatian para musyrifah membuat kami tenang. Setiap kali pulang libur, sikapnya jauh lebih santun kepada orang tua.',
        'rating' => 5,
    ],
    [
        'nama'   => 'Nadia Salsabila Azzahra',
        'peran'  => 'Alumni SMA Terpadu • Mahasiswi UIN Sunan Gunung Djati Bandung',
        'inisial'=> 'NS',
        'kutipan'=> 'Pengalaman berorganisasi di OPPD dan latihan Muhadhoroh 3 bahasa setiap pekan melatih mental kepemimpinan saya. Masuk kuliah tidak kaget lagi saat presentasi, berdiskusi, maupun aktif di organisasi kampus.',
        'rating' => 5,
    ],
    [
        'nama'   => 'Rifqi Ramadhan Putra',
        'peran'  => 'Alumni SMA Terpadu • Mahasiswa Universitas Padjadjaran (UNPAD)',
        'inisial'=> 'RR',
        'kutipan'=> 'Banyak yang mengira anak pesantren hanya kuat di agama. Di Darussalam, pelajaran umum SMA Terpadu juga sangat diperhatikan dan terakreditasi A, sehingga saya bisa lolos masuk PTN favorit sambil tetap menjaga hafalan Qur\'an.',
        'rating' => 5,
    ],
];

$alumniCampuses = [
    ['singkat' => 'AL-AZHAR', 'nama' => 'Universitas Al-Azhar', 'lokasi' => 'Kairo, Mesir', 'tag' => 'Timur Tengah'],
    ['singkat' => 'UIM', 'nama' => 'Universitas Islam Madinah', 'lokasi' => 'Arab Saudi', 'tag' => 'Timur Tengah'],
    ['singkat' => 'UNIDA', 'nama' => 'UNIDA Gontor', 'lokasi' => 'Ponorogo, Jatim', 'tag' => 'Pesantren'],
    ['singkat' => 'LIPIA', 'nama' => 'LIPIA Jakarta', 'lokasi' => 'DKI Jakarta', 'tag' => 'Internasional'],
    ['singkat' => 'UIN SGD', 'nama' => 'UIN Sunan Gunung Djati', 'lokasi' => 'Bandung, Jabar', 'tag' => 'PTKIN'],
    ['singkat' => 'UIN JKT', 'nama' => 'UIN Syarif Hidayatullah', 'lokasi' => 'Jakarta', 'tag' => 'PTKIN'],
    ['singkat' => 'UI', 'nama' => 'Universitas Indonesia', 'lokasi' => 'Depok, Jabar', 'tag' => 'PTN'],
    ['singkat' => 'ITB', 'nama' => 'Institut Teknologi Bandung', 'lokasi' => 'Bandung, Jabar', 'tag' => 'PTN'],
    ['singkat' => 'UNPAD', 'nama' => 'Universitas Padjadjaran', 'lokasi' => 'Sumedang, Jabar', 'tag' => 'PTN'],
    ['singkat' => 'UPI', 'nama' => 'Univ. Pendidikan Indonesia', 'lokasi' => 'Bandung, Jabar', 'tag' => 'PTN'],
    ['singkat' => 'UNSIL', 'nama' => 'Universitas Siliwangi', 'lokasi' => 'Tasikmalaya', 'tag' => 'PTN'],
    ['singkat' => 'UIN SUKA', 'nama' => 'UIN Sunan Kalijaga', 'lokasi' => 'Yogyakarta', 'tag' => 'PTKIN'],
];
?>
<section class="section bg-white" id="testimoni-alumni">
  <div class="container reveal">
    <!-- Header Testimoni + Kontrol Slider -->
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:30px;">
      <div>
        <span class="section-eyebrow">Suara Wali Santri &amp; Alumni</span>
        <h2 class="section-title" style="margin-bottom:0;">Testimoni &amp; Kepercayaan Keluarga Besar</h2>
      </div>
      <div class="news-slider-controls" aria-label="Navigasi Slider Testimoni">
        <button type="button" class="slider-btn" id="testiPrev" aria-label="Testimoni Sebelumnya">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button type="button" class="slider-btn" id="testiNext" aria-label="Testimoni Berikutnya">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>
    </div>

    <!-- Slider Testimoni -->
    <div class="testi-slider" id="testiSlider" tabindex="0" aria-label="Daftar Testimoni">
      <?php foreach ($testimoniList as $t): ?>
        <article class="testi-card">
          <div class="testi-stars" aria-label="Rating <?= (int)$t['rating'] ?> dari 5">
            <?php for ($s = 0; $s < $t['rating']; $s++): ?>
              <i class="fa-solid fa-star"></i>
            <?php endfor; ?>
          </div>
          <p class="testi-quote">“<?= e($t['kutipan']) ?>”</p>
          <div class="testi-author">
            <div class="testi-avatar"><?= e($t['inisial']) ?></div>
            <div>
              <strong><?= e($t['nama']) ?></strong>
              <span><?= e($t['peran']) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="slider-dots" id="testiDots" aria-label="Indikator Testimoni"></div>

    <!-- Sebaran Kampus Alumni -->
    <div class="alumni-showcase" id="sebaran-alumni">
      <div class="alumni-head">
        <div>
          <span class="section-eyebrow">Jejak Langkah Lulusan</span>
          <h3>Sebaran Alumni di Perguruan Tinggi Dalam &amp; Luar Negeri</h3>
          <p>Lulusan Pondok Pesantren Darussalam Rajapolah melanjutkan studi di berbagai perguruan tinggi ternama tingkat nasional maupun Timur Tengah.</p>
        </div>
        <a href="<?= e(url('pendidikan.php#smat')) ?>" class="btn btn-outline btn-sm">
          Lihat Program SMA Terpadu <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="campus-grid">
        <?php foreach ($alumniCampuses as $c): ?>
          <div class="campus-card">
            <div class="campus-emblem"><?= e($c['singkat']) ?></div>
            <div class="campus-info">
              <strong><?= e($c['nama']) ?></strong>
              <span><?= e($c['lokasi']) ?></span>
            </div>
            <span class="campus-tag"><?= e($c['tag']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="alumni-roles-bar">
        <span>Kiprah Alumni di Masyarakat:</span>
        <div class="alumni-role-pills">
          <span>Da'i &amp; Pengasuh Pesantren</span>
          <span>Akademisi &amp; Pendidik</span>
          <span>Profesional &amp; Tenaga Medis</span>
          <span>Pengusaha Mandiri</span>
          <span>ASN &amp; Pemimpin Masyarakat</span>
        </div>
      </div>
    </div>
  </div>
</section>
