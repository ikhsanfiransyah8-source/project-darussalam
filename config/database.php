<?php
/**
 * Konfigurasi Koneksi Database MySQL (XAMPP)
 * Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'soute');
define('DB_PASS', '0');
define('DB_NAME', 'db_darussalam_tasik');
define('DB_CHARSET', 'utf8mb4');

/**
 * Mengembalikan instance PDO tunggal (singleton).
 * Otomatis membuat database & tabel awal jika belum tersedia.
 */
function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 4,
    ];

    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        runMigrationsOnce($pdo, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Jika database belum dibuat (error code 1049), buat otomatis dari database.sql
        if ((int)$e->getCode() === 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
            try {
                $rootOptions = $options;
                $rootOptions[PDO::ATTR_EMULATE_PREPARES] = true;
                if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
                    $rootOptions[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = true;
                }
                $rootDsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
                $rootPdo = new PDO($rootDsn, DB_USER, DB_PASS, $rootOptions);
                $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $rootPdo->exec("USE `" . DB_NAME . "`");

                $sqlFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    $rootPdo->exec($sql);
                }
                $rootPdo = null;

                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                ensureDefaultAdmin($pdo);
                return $pdo;
            } catch (PDOException $initEx) {
                die(renderDbErrorPage($initEx->getMessage()));
            }
        }
        die(renderDbErrorPage($e->getMessage()));
    }
}

/**
 * Jalankan seluruh pengecekan/migrasi tabel hanya SEKALI (bukan di setiap buka halaman)
 * agar tidak terjadi metadata lock MySQL maupun loading lambat.
 */
function runMigrationsOnce(PDO $pdo, array $options): void
{
    static $ran = false;
    if ($ran) {
        return;
    }
    $ran = true;

    try {
        $chk = $pdo->query("SELECT `nilai` FROM `pengaturan` WHERE `kunci` = 'schema_ready_v4' LIMIT 1");
        if ($chk && $chk->fetchColumn() === '1') {
            return;
        }
    } catch (PDOException $e) {
        // Tabel pengaturan belum ada — lanjutkan inisialisasi
    }

    ensureSchemaInitialized($pdo, $options);
    ensurePsbDocumentColumns($pdo);
    ensureVideoGalleryTable($pdo);
    ensureDarussalamOfficialNews($pdo);
    ensureDarussalamOfficialNewsPhotos($pdo);
    ensureDarussalamOfficialGallery($pdo);
    ensureDefaultAdmin($pdo);

    try {
        $pdo->prepare(
            "INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES ('schema_ready_v4', '1')
             ON DUPLICATE KEY UPDATE `nilai` = '1'"
        )->execute();
    } catch (PDOException $e) {
        // Abaikan jika gagal
    }
}

/**
 * Jika database sudah dibuat kosong di phpMyAdmin, otomatis impor tabel & data awal dari database.sql.
 */
function ensureSchemaInitialized(PDO $pdo, array $options): void
{
    static $schemaChecked = false;
    if ($schemaChecked) {
        return;
    }
    $schemaChecked = true;

    $stmt = $pdo->query("SHOW TABLES LIKE 'berita'");
    if ($stmt->fetch() !== false) {
        return;
    }

    $sqlFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database.sql';
    if (!file_exists($sqlFile)) {
        return;
    }

    $initOptions = $options;
    $initOptions[PDO::ATTR_EMULATE_PREPARES] = true;
    if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
        $initOptions[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = true;
    }
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $initPdo = new PDO($dsn, DB_USER, DB_PASS, $initOptions);
    $initPdo->exec(file_get_contents($sqlFile));
    $initPdo = null;
}

/**
 * Migrasi otomatis kolom berkas PSB (foto, KK, akta) agar database lama tetap kompatibel.
 */
function ensurePsbDocumentColumns(PDO $pdo): void
{
    static $migrated = false;
    if ($migrated) {
        return;
    }
    $migrated = true;

    try {
        $cols = [
            'berkas_foto' => "ALTER TABLE `psb_pendaftar` ADD COLUMN `berkas_foto` VARCHAR(255) DEFAULT NULL AFTER `gelombang`",
            'berkas_kk'   => "ALTER TABLE `psb_pendaftar` ADD COLUMN `berkas_kk` VARCHAR(255) DEFAULT NULL AFTER `berkas_foto`",
            'berkas_akta' => "ALTER TABLE `psb_pendaftar` ADD COLUMN `berkas_akta` VARCHAR(255) DEFAULT NULL AFTER `berkas_kk`",
        ];
        foreach ($cols as $colName => $alterSql) {
            $check = $pdo->query("SHOW COLUMNS FROM `psb_pendaftar` LIKE '{$colName}'");
            if ($check && $check->fetch() === false) {
                $pdo->exec($alterSql);
            }
        }
    } catch (PDOException $e) {
        // Abaikan jika tabel belum tersedia
    }
}

/**
 * Migrasi otomatis tabel galeri_video beserta data contoh awal.
 */
function ensureVideoGalleryTable(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    try {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS `galeri_video` (
              `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              `judul` VARCHAR(180) NOT NULL,
              `kategori` ENUM('Profil Pondok', 'Kegiatan Santri', 'Kajian & Tausiyah', 'Prestasi & Wisuda') NOT NULL DEFAULT 'Profil Pondok',
              `deskripsi` TEXT,
              `youtube_url` VARCHAR(255) NOT NULL,
              `youtube_id` VARCHAR(32) DEFAULT NULL,
              `thumbnail` VARCHAR(255) DEFAULT 'assets/images/hero-campus.jpg',
              `durasi` VARCHAR(20) DEFAULT '05:00',
              `tanggal` DATE NOT NULL,
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $count = (int)$pdo->query("SELECT COUNT(*) FROM `galeri_video`")->fetchColumn();
        if ($count === 0) {
            $ins = $pdo->prepare(
                "INSERT INTO `galeri_video` (`judul`, `kategori`, `deskripsi`, `youtube_url`, `youtube_id`, `thumbnail`, `durasi`, `tanggal`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $seeds = [
                [
                    'Video Profil Resmi Pondok Pesantren Darussalam Rajapolah',
                    'Profil Pondok',
                    'Mengenal kawasan kampus 3,1 hektar, sistem pendidikan KMI, SMP & SMA Terpadu Terakreditasi A, serta kehidupan asrama 24 jam.',
                    'https://www.youtube.com/results?search_query=Profil+Pondok+Pesantren+Darussalam+Rajapolah+Tasikmalaya',
                    null,
                    'assets/images/hero-campus.jpg',
                    '06:45',
                    '2026-11-10',
                ],
                [
                    'Haflah Khatmil Qur\'an & Wisuda Tahfidz Santri Darussalam',
                    'Prestasi & Wisuda',
                    'Momen khidmat tasmi\' bil ghoib dan wisuda para hafidz & hafidzah Pondok Pesantren Darussalam Rajapolah Tasikmalaya.',
                    'https://www.youtube.com/results?search_query=Wisuda+Tahfidz+Pondok+Pesantren+Darussalam+Rajapolah',
                    null,
                    'assets/images/kegiatan-tahfidz.jpg',
                    '08:20',
                    '2026-11-04',
                ],
                [
                    'Pekan Perkenalan Khutbatul \'Arsy & Latihan Pidato 3 Bahasa',
                    'Kegiatan Santri',
                    'Dokumentasi apel tahunan santri, pramuka, seni bela diri, serta penampilan pidato Bahasa Arab, Inggris, dan Indonesia.',
                    'https://www.youtube.com/results?search_query=Khutbatul+Arsy+Darussalam+Rajapolah+Tasikmalaya',
                    null,
                    'assets/images/ekstrakurikuler-santri.jpg',
                    '05:35',
                    '2026-10-18',
                ],
            ];
            foreach ($seeds as $s) {
                $ins->execute($s);
            }
        }
    } catch (PDOException $e) {
        // Abaikan jika gagal inisialisasi
    }
}

/**
 * Sinkronisasi satu kali artikel berita agar sesuai dengan arsip resmi darussalam-tasik.or.id
 * tanpa menghapus berita baru yang dibuat manual oleh admin.
 */
function ensureDarussalamOfficialNews(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $chk = $pdo->prepare("SELECT `nilai` FROM `pengaturan` WHERE `kunci` = 'news_official_v2_synced' LIMIT 1");
        $chk->execute();
        if ($chk->fetchColumn() === '1') {
            return;
        }

        // Hapus hanya artikel contoh generik lama (tidak menyentuh berita buatan admin)
        $oldSlugs = [
            'haflah-khatmil-quran-dan-wisuda-tahfidz-angkatan-xvi',
            'santri-smat-darussalam-juara-umum-pidato-tiga-bahasa',
            'menanamkan-panca-jiwa-pondok-di-era-digital',
            'pekan-perkenalan-khutbatul-arsy-apel-tahunan',
            'penerimaan-santri-baru-psb-2026-2027-resmi-dibuka',
        ];
        $del = $pdo->prepare("DELETE FROM `berita` WHERE `slug` = ?");
        foreach ($oldSlugs as $s) {
            $del->execute([$s]);
        }

        $articles = [
            [
                'Guru Ponpes Darussalam Rajapolah Ikuti Diklat PPIH Arab Saudi 1447 H/2026 M',
                'guru-ponpes-darussalam-rajapolah-ikuti-diklat-ppih-arab-saudi-2026',
                'Berita Pondok',
                'Tenaga pendidik Pondok Pesantren Darussalam Rajapolah Tasikmalaya turut ambil bagian dalam Pendidikan dan Pelatihan Petugas Penyelenggara Ibadah Haji (PPIH) Arab Saudi tahun 1447 H/2026 M.',
                '<p>Pondok Pesantren Darussalam Rajapolah Tasikmalaya terus mendorong peran aktif para guru dan tenaga pendidik dalam pengabdian keumatan di tingkat nasional hingga internasional. Salah satunya ditunjukkan melalui keikutsertaan guru Ponpes Darussalam dalam <strong>Pendidikan dan Pelatihan Petugas Penyelenggara Ibadah Haji (PPIH) Arab Saudi Tahun 1447 H / 2026 M</strong>.</p><p>Keikutsertaan ini merupakan bagian dari komitmen pesantren untuk melahirkan kader pendidik yang tidak hanya cakap di dalam kelas, melainkan juga siap terjun langsung melayani tamu-tamu Allah di Tanah Suci dengan bekal keilmuan manasik, penguasaan Bahasa Arab, serta jiwa keikhlasan dan pelayanan.</p><p>Pimpinan Pondok Dr. KH. Ahmad Deni Rustandi, M.Ag. menyampaikan rasa syukur dan doa semoga amanah sebagai pelayan jamaah haji membawa keberkahan bagi pribadi, lembaga pesantren, dan umat Islam Indonesia.</p>',
                'assets/images/hero-campus.jpg',
                'Tim Media Darussalam',
                342,
                '2026-01-20',
            ],
            [
                'Perluas Jaringan Internasional, Guru Darussalam Ikuti Global Teaching Program di Thailand',
                'guru-darussalam-ikuti-global-teaching-program-songserm-thailand',
                'Prestasi Santri',
                'Memperkuat wawasan global pesantren, delegasi guru Ponpes Darussalam Rajapolah mengikuti Global Teaching Program di Songserm Sasana Vitaya School, Thailand.',
                '<p>Dalam rangka memperluas jejaring pendidikan Islam internasional dan meningkatkan mutu pembelajaran bilingual, Pondok Pesantren Darussalam Rajapolah Tasikmalaya mengirimkan guru dalam program <strong>Global Teaching Program di Songserm Sasana Vitaya School, Thailand</strong>.</p><p>Selama program berlangsung, delegasi pendidik Darussalam berbagi praktik pembelajaran bahasa Arab, bahasa Inggris, serta metode pembinaan karakter pesantren modern berbasis <em>Panca Jiwa Pondok</em> kepada para pelajar di Thailand.</p><p>Kerja sama lintas negara ini diharapkan membuka cakrawala global bagi santri dan dewan asatidz Darussalam Rajapolah agar terus berkontribusi dalam peradaban Islam di kawasan Asia Tenggara dan dunia.</p>',
                'assets/images/kelas-modern.jpg',
                'Bagian Pengajaran KMI',
                298,
                '2026-01-12',
            ],
            [
                'Penerimaan Santri Baru (PSB) Tahun Ajaran 2026/2027 Resmi Dibuka',
                'penerimaan-santri-baru-psb-2026-2027-resmi-dibuka',
                'Pengumuman',
                'Pondok Pesantren Darussalam Rajapolah Tasikmalaya membuka Penerimaan Santri Baru (PSB) jenjang SMP Terpadu, SMA Terpadu, dan KMI untuk Tahun Ajaran 2026/2027.',
                '<p>Assalamu\'alaikum Warahmatullahi Wabarakatuh. Pondok Pesantren Darussalam Rajapolah Tasikmalaya kembali membuka <strong>Penerimaan Santri Baru (PSB) Tahun Ajaran 2026/2027</strong> bagi putra-putri lulusan SD/MI maupun SMP/MTs dari seluruh Indonesia.</p><p>Pendidikan di Darussalam memadukan secara utuh sistem <strong>Kulliyatul Mu\'allimin/Mu\'allimat Al-Islamiyah (KMI) ala Gontor</strong>, kajian <strong>Kitab Kuning (Salafiyah)</strong>, program <strong>Tahsin &amp; Tahfidz Al-Qur\'an</strong>, serta pendidikan formal <strong>SMP Terpadu</strong> dan <strong>SMA Terpadu</strong> yang keduanya telah meraih predikat <strong>Terakreditasi A</strong>.</p><h3>Pendaftaran Praktis Secara Online</h3><p>Calon wali santri dapat langsung mengisi formulir pendaftaran daring di halaman PSB Online website ini, mengunggah berkas digital (Pas Foto, KK, Akta), mencetak Kartu Bukti Pendaftaran PSB (PDF), serta memantau status seleksi secara transparan.</p>',
                'assets/images/kegiatan-tahfidz.jpg',
                'Panitia PSB Darussalam',
                518,
                '2025-11-15',
            ],
            [
                'Pagelaran Seni Darussalam (PSD) & Panggung Gembira: Media Pendidikan Kreativitas Santri Akhir KMI',
                'pagelaran-seni-darussalam-panggung-gembira-santri-akhir-kmi',
                'Berita Pondok',
                'Puncak Pekan Perkenalan Khutbatul \'Arsy dimeriahkan dengan Pagelaran Seni Darussalam (PSD) yang seluruh konsep panggung, seni, dan acaranya dikelola langsung oleh santri akhir KMI.',
                '<p>Suasana megah dan penuh kekaguman menyelimuti halaman utama kampus dalam perhelatan akbar <strong>Pagelaran Seni Darussalam (PSD) / Panggung Gembira</strong> yang menjadi puncak penutup rangkaian Pekan Perkenalan Khutbatul \'Arsy (PPKA).</p><p>Seluruh rangkaian acara—mulai dari rancang bangun latar panggung kolosal bertuliskan <em>Darussalam Rajapolah</em>, tata cahaya, tata suara, drama kolosal, paduan suara, seni bela diri, hingga penampilan budaya Nusantara—dipanitiai sepenuhnya oleh santri kelas akhir KMI di bawah bimbingan Bagian Pengasuhan Santri dan dewan guru.</p><p>Di lingkungan pesantren modern, Panggung Gembira bukanlah sekadar hiburan, melainkan <strong>media pendidikan kepemimpinan, kerja sama tim, manajemen acara, kemandirian, dan penggalian bakat seni Islami</strong> yang membentuk mental tangguh para santri sebelum terjun ke masyarakat.</p>',
                'assets/images/hero-darussalam.jpg',
                'Tim Media Darussalam',
                467,
                '2025-08-30',
            ],
            [
                'Pekan Perkenalan Khutbatul \'Arsy (PPKA) & Apel Tahunan: Wujudkan Santri Mandiri Berdaya Saing Tinggi',
                'pekan-perkenalan-khutbatul-arsy-ppka-apel-tahunan-2025',
                'Berita Pondok',
                'Apel Tahunan PPKA dan istigasah bersama digelar khidmat dengan kehadiran Pimpinan Pondok, Camat Rajapolah, anggota DPRD Kab. Tasikmalaya, serta para wali santri.',
                '<p>Mengawali tahun ajaran baru, Pondok Pesantren Darussalam Rajapolah Tasikmalaya menyelenggarakan <strong>Apel Tahunan Pekan Perkenalan Khutbatul \'Arsy (PPKA)</strong> yang dirangkaikan dengan istigasah bersama di lapangan utama pesantren.</p><p>Acara tersebut dihadiri langsung oleh Pimpinan Pondok <strong>Dr. KH. Ahmad Deni Rustandi, M.Ag.</strong>, Badan Wakaf, dewan asatidz, aparat pemerintahan Kecamatan Rajapolah, anggota DPRD Kabupaten Tasikmalaya, tokoh masyarakat, serta para wali santri.</p><p>Mengusung semangat mewujudkan <strong>santri mandiri berdaya saing tinggi untuk Indonesia maju</strong>, PPKA dimeriahkan dengan defile barisan santri, pengibaran bendera, penampilan tari massal, pramuka, serta kuliah umum falsafah kepesantrenan agar santri baru maupun lama memahami visi, misi, dan Panca Jiwa Pondok.</p>',
                'assets/images/ekstrakurikuler-santri.jpg',
                'Tim Media Darussalam',
                389,
                '2025-08-22',
            ],
            [
                'Sidang Badan Wakaf ke-18 Ponpes Darussalam Rajapolah Evaluasi & Rancang Strategi Pendidikan',
                'sidang-badan-wakaf-ke-18-ponpes-darussalam-rajapolah',
                'Berita Pondok',
                'Dipimpin Dr. KH. Ahmad Deni Rustandi, M.Ag., Sidang Badan Wakaf ke-18 mengevaluasi program tahun ajaran berjalan dan merumuskan langkah strategis pengembangan pesantren.',
                '<p>Pondok Pesantren Darussalam Rajapolah Tasikmalaya menyelenggarakan <strong>Sidang Badan Wakaf ke-18</strong> pada 18 Agustus 2025 bertempat di lingkungan kampus Kampung Narunggul, Desa Tanjungpura, Kecamatan Rajapolah.</p><p>Sidang yang dipimpin oleh Pimpinan Pondok <strong>Dr. KH. Ahmad Deni Rustandi, M.Ag.</strong> bersama jajaran anggota Badan Wakaf ini membahas evaluasi menyeluruh pelaksanaan program pendidikan, pengasuhan santri, dan pengelolaan aset wakaf tahun ajaran 2024/2025.</p><p>Selain evaluasi, forum tertinggi kelembagaan pesantren ini turut merumuskan program strategis untuk tahun ajaran 2025/2026–2026/2027, meliputi penguatan mutu kurikulum KMI dan sekolah formal, pengembangan sarana asrama di atas lahan wakaf, serta perluasan kaderisasi guru dan jaringan alumni.</p>',
                'assets/images/hero-campus.jpg',
                'Sekretariat Badan Wakaf',
                276,
                '2025-08-18',
            ],
            [
                'Kesyukuran Milad ke-17, Khataman 68 Santri Akhir KMI (Mafaza Generation) & Peresmian Masjid Al-Musanif',
                'milad-ke-17-khataman-kmi-mafaza-generation-peresmian-masjid-al-musanif',
                'Berita Pondok',
                'Milad ke-17 Darussalam Rajapolah diwarnai khataman 68 santri akhir KMI Angkatan ke-13 serta peresmian Masjid Al-Musanif kampus putra bersama Direktur KMI Gontor.',
                '<p>Rasa syukur mendalam menyelimuti keluarga besar Pondok Pesantren Darussalam Rajapolah dalam peringatan <strong>Kesyukuran Milad ke-17</strong> yang dirangkaikan dengan <strong>Khataman 68 Santri Kelas Akhir KMI Angkatan ke-13 (Mafaza Generation)</strong>.</p><p>Momentum bersejarah tersebut sekaligus menandai <strong>peresmian dan mulai digunakannya Masjid Al-Musanif</strong> di area kampus putra. Acara ini dihadiri oleh Direktur KMI Pondok Modern Darussalam Gontor <strong>KH. Masyhudi Subari, M.A.</strong>, para pejabat daerah, sesepuh ulama Jawa Barat, serta ribuan wali santri dan alumni.</p><p>Peresmian Masjid Al-Musanif diharapkan semakin memakmurkan kegiatan ibadah berjamaah, kajian kitab kuning, halaqah tahfidz Al-Qur\'an, serta pembinaan ruhani seluruh santri Darussalam Rajapolah.</p>',
                'assets/images/kegiatan-tahfidz.jpg',
                'Tim Media Darussalam',
                445,
                '2024-06-22',
            ],
            [
                'Menanamkan Panca Jiwa Pondok dalam Membentuk Karakter Santri di Era Global',
                'menanamkan-panca-jiwa-pondok-di-era-global',
                'Artikel Islami',
                'Refleksi falsafah pendidikan pesantren modern: bagaimana Keikhlasan, Kesederhanaan, Kemandirian, Ukhuwah Islamiyah, dan Kebebasan menjaga akhlak generasi muda.',
                '<p>Di tengah arus globalisasi dan perkembangan teknologi yang serba cepat, dunia pendidikan membutuhkan fondasi karakter yang kokoh. Pondok Pesantren Darussalam Rajapolah memegang teguh <strong>Panca Jiwa Pondok</strong> sebagai ruh seluruh proses pendidikan 24 jam.</p><h3>1. Jiwa Keikhlasan</h3><p>Segala aktivitas di pesantren—belajar, mengajar, dan mengabdi—diniatkan tulus semata-mata mengharap ridha Allah SWT.</p><h3>2. Jiwa Kesederhanaan</h3><p>Hidup bersahaja dan wajar melatih keteguhan hati, kebesaran jiwa, serta sikap tidak bergantung pada kemewahan duniawi.</p><h3>3. Jiwa Kemandirian</h3><p>Santri dilatih mengurus keperluannya sendiri dan mengelola organisasi pelajar (OPPD) secara bertanggung jawab.</p><h3>4. Jiwa Ukhuwah Islamiyah</h3><p>Kehidupan asrama menumbuhkan persaudaraan Islam yang hangat lintas daerah tanpa memandang latar belakang.</p><h3>5. Jiwa Kebebasan (Keterbukaan)</h3><p>Bebas berpikir positif, berwawasan luas, terbuka terhadap ilmu pengetahuan global, namun tetap berpegang pada Al-Qur\'an dan As-Sunnah \'ala Manhaj Ahlussunnah wal Jama\'ah.</p>',
                'assets/images/pimpinan-pondok.png',
                'Dr. KH. Ahmad Deni Rustandi, M.Ag.',
                532,
                '2025-07-10',
            ],
        ];

        $ins = $pdo->prepare(
            "INSERT IGNORE INTO `berita` (`judul`, `slug`, `kategori`, `ringkasan`, `konten`, `gambar`, `penulis`, `views`, `status`, `tanggal_terbit`)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'published', ?)"
        );
        foreach ($articles as $a) {
            $ins->execute($a);
        }

        $pdo->prepare(
            "INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES ('news_official_v2_synced', '1')
             ON DUPLICATE KEY UPDATE `nilai` = '1'"
        )->execute();
    } catch (PDOException $e) {
        // Abaikan jika tabel belum siap
    }
}

/**
 * Sinkronisasi satu kali foto sampul 8 artikel berita resmi agar memakai foto asli Darussalam di folder.
 */
function ensureDarussalamOfficialNewsPhotos(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $chk = $pdo->prepare("SELECT `nilai` FROM `pengaturan` WHERE `kunci` = 'news_photos_v3_synced' LIMIT 1");
        $chk->execute();
        if ($chk->fetchColumn() === '1') {
            return;
        }

        $photoMap = [
            'guru-ponpes-darussalam-rajapolah-ikuti-diklat-ppih-arab-saudi-2026'      => 'assets/images/berita/berita-ibadah-masjid.jpg',
            'guru-darussalam-ikuti-global-teaching-program-songserm-thailand'        => 'assets/images/berita/berita-global-teaching.jpg',
            'penerimaan-santri-baru-psb-2026-2027-resmi-dibuka'                      => 'assets/images/berita/berita-psb.jpg',
            'pagelaran-seni-darussalam-panggung-gembira-santri-akhir-kmi'            => 'assets/images/galeri/pagelaran-seni-darussalam.jpg',
            'pekan-perkenalan-khutbatul-arsy-ppka-apel-tahunan-2025'                 => 'assets/images/berita/berita-ppka-apel.jpg',
            'sidang-badan-wakaf-ke-18-ponpes-darussalam-rajapolah'                   => 'assets/images/berita/berita-badan-wakaf.jpg',
            'milad-ke-17-khataman-kmi-mafaza-generation-peresmian-masjid-al-musanif' => 'assets/images/galeri/masjid-ummahatul-muminin.jpg',
            'menanamkan-panca-jiwa-pondok-di-era-global'                             => 'assets/images/berita/berita-panca-jiwa.jpg',
        ];

        $upd = $pdo->prepare("UPDATE `berita` SET `gambar` = ? WHERE `slug` = ?");
        foreach ($photoMap as $slug => $imgPath) {
            $upd->execute([$imgPath, $slug]);
        }

        $pdo->prepare(
            "INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES ('news_photos_v3_synced', '1')
             ON DUPLICATE KEY UPDATE `nilai` = '1'"
        )->execute();
    } catch (PDOException $e) {
        // Abaikan jika gagal
    }
}

/**
 * Sinkronisasi satu kali galeri foto agar memakai 8 foto asli terbaru Darussalam Rajapolah
 * di assets/images/galeri/ tanpa menghapus foto baru yang nanti ditambahkan admin.
 */
function ensureDarussalamOfficialGallery(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $chk = $pdo->prepare("SELECT `nilai` FROM `pengaturan` WHERE `kunci` = 'gallery_official_v2_synced' LIMIT 1");
        $chk->execute();
        if ($chk->fetchColumn() === '1') {
            return;
        }

        // Bersihkan foto contoh lama (assets/images/*.jpg atau foto seed sebelumnya)
        $pdo->exec("DELETE FROM `galeri`");

        $photos = [
            [
                'Pimpinan Pondok Bersama Wakil Gubernur Jawa Barat',
                'Prestasi & Acara',
                'Silaturahim dan kunjungan kehormatan Wakil Gubernur Jawa Barat bersama Pimpinan Pondok Pesantren Darussalam Rajapolah Dr. KH. Ahmad Deni Rustandi, M.Ag.',
                'assets/images/galeri/pimpinan-bersama-wagub-jabar.jpg',
                '2026-11-20',
            ],
            [
                'Public Speaking Contest & Pidato Tiga Bahasa Santri',
                'Pembelajaran',
                'Penampilan dan kompetisi pidato tiga bahasa (Arab, Inggris, Indonesia) santri untuk melatih kepercayaan diri dan retorika dakwah.',
                'assets/images/galeri/public-speaking-contest.jpg',
                '2026-11-18',
            ],
            [
                'Penyembelihan Hewan Kurban Idul Adha di Ponpes Darussalam',
                'Kegiatan Santri',
                'Kebersamaan santri, asatidz, dan panitia dalam pelaksanaan penyembelihan serta pendistribusian hewan kurban Idul Adha bagi masyarakat sekitar.',
                'assets/images/galeri/penyembelihan-hewan-kurban.jpg',
                '2026-11-15',
            ],
            [
                'Kunjungan Anggota DPR RI Hj. Nurhayati Meninjau Lokasi Rusun Santri',
                'Fasilitas',
                'Peninjauan langsung rencana dan lokasi pembangunan rumah susun (rusun) asrama santri di kawasan Pondok Pesantren Darussalam Rajapolah.',
                'assets/images/galeri/kunjungan-dpr-ri-rusun.jpg',
                '2026-11-12',
            ],
            [
                'Foto Bersama Keluarga Besar Darussalam dengan Kru RRI Bandung',
                'Prestasi & Acara',
                'Dokumentasi kebersamaan pimpinan, guru, dan santri Pondok Pesantren Darussalam Rajapolah bersama tim liputan RRI Bandung.',
                'assets/images/galeri/foto-bersama-kru-rri-bandung.jpg',
                '2026-11-10',
            ],
            [
                'Pengajian Bulanan: Tausiyah Kesehatan & Pengobatan Ala Nabi',
                'Pembelajaran',
                'Kajian rutin bulanan bersama para wali santri dan masyarakat umum bertema Kesehatan & Pengobatan Ala Nabi di Masjid Darussalam.',
                'assets/images/galeri/pengajian-bulanan-kesehatan-ala-nabi.jpg',
                '2026-11-05',
            ],
            [
                "Masjid Ummahatul Mu'minin Pondok Pesantren Darussalam Rajapolah",
                'Fasilitas',
                "Suasana asri Masjid Ummahatul Mu'minin dan kawasan belajar Pondok Pesantren Darussalam Rajapolah berlatar perbukitan hijau Tasikmalaya.",
                'assets/images/galeri/masjid-ummahatul-muminin.jpg',
                '2026-10-28',
            ],
            [
                'Pagelaran Seni Darussalam (PSD) Santri Akhir KMI',
                'Prestasi & Acara',
                "Pementasan kolosal Panggung Gembira / Pagelaran Seni Darussalam sebagai puncak Pekan Perkenalan Khutbatul 'Arsy yang dikelola santri akhir KMI.",
                'assets/images/galeri/pagelaran-seni-darussalam.jpg',
                '2026-10-20',
            ],
        ];

        $ins = $pdo->prepare(
            "INSERT INTO `galeri` (`judul`, `kategori`, `deskripsi`, `gambar`, `tanggal`)
             VALUES (?, ?, ?, ?, ?)"
        );
        foreach ($photos as $p) {
            $ins->execute($p);
        }

        $pdo->prepare(
            "INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES ('gallery_official_v2_synced', '1')
             ON DUPLICATE KEY UPDATE `nilai` = '1'"
        )->execute();
    } catch (PDOException $e) {
        // Abaikan jika tabel belum siap
    }
}

/**
 * Memastikan akun admin default tersedia agar login panel admin langsung siap digunakan.
 */
function ensureDefaultAdmin(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM `admin_users`");
        if ((int)$stmt->fetchColumn() === 0) {
            $hash = password_hash('darussalam123', PASSWORD_DEFAULT);
            $ins = $pdo->prepare(
                "INSERT INTO `admin_users` (`username`, `nama_lengkap`, `email`, `password_hash`, `role`)
                 VALUES ('admin', 'Administrator Darussalam', 'darussalamrajapolahtasikmalaya@gmail.com', ?, 'superadmin')"
            );
            $ins->execute([$hash]);
        }
    } catch (PDOException $e) {
        // Abaikan jika tabel belum terinisialisasi penuh
    }
}

function renderDbErrorPage(string $message): string
{
    $safe = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Koneksi Database - Ponpes Darussalam Tasikmalaya</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f8f9f6; color: #182420; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
    .card { max-width: 560px; background: #fff; border: 1px solid #d9e2dc; border-top: 4px solid #0b4f3a; border-radius: 12px; padding: 28px; box-shadow: 0 12px 30px rgba(11,79,58,.08); }
    h2 { margin-top: 0; color: #0b4f3a; }
    code { background: #eef3f0; padding: 2px 6px; border-radius: 4px; font-size: .92em; }
    .err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px; border-radius: 8px; font-size: .9rem; margin: 14px 0; word-break: break-word; }
    a.btn { display: inline-block; background: #0b4f3a; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 8px; font-weight: 600; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Koneksi Database MySQL Belum Siap</h2>
    <p>Pastikan service <strong>MySQL</strong> di XAMPP Control Panel sedang berjalan dan kredensial di <code>config/database.php</code> sesuai (user: <code>soute</code>, password: <code>0</code>).</p>
    <div class="err">{$safe}</div>
    <a class="btn" href="setup.php">Jalankan Setup Database</a>
  </div>
</body>
</html>
HTML;
}
