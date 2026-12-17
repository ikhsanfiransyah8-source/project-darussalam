-- ============================================================
-- Schema & Seed Data Pondok Pesantren Darussalam Rajapolah Tasikmalaya
-- Kompatibel untuk phpMyAdmin cPanel (shared hosting) & XAMPP localhost.
-- Pilih database tujuan terlebih dahulu sebelum Import di phpMyAdmin.
-- ============================================================

-- 1. Tabel Admin Users
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('superadmin', 'editor') DEFAULT 'superadmin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Berita & Artikel
CREATE TABLE IF NOT EXISTS `berita` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL UNIQUE,
  `kategori` ENUM('Berita Pondok', 'Artikel Islami', 'Prestasi Santri', 'Pengumuman') NOT NULL DEFAULT 'Berita Pondok',
  `ringkasan` TEXT NOT NULL,
  `konten` LONGTEXT NOT NULL,
  `gambar` VARCHAR(255) DEFAULT 'assets/images/hero-campus.jpg',
  `penulis` VARCHAR(100) NOT NULL DEFAULT 'Tim Media Darussalam',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `tanggal_terbit` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Galeri Foto
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(180) NOT NULL,
  `kategori` ENUM('Kegiatan Santri', 'Fasilitas', 'Pembelajaran', 'Prestasi & Acara') NOT NULL DEFAULT 'Kegiatan Santri',
  `deskripsi` TEXT,
  `gambar` VARCHAR(255) NOT NULL,
  `tanggal` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Pendaftaran Santri Baru (PSB)
CREATE TABLE IF NOT EXISTS `psb_pendaftar` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `no_pendaftaran` VARCHAR(30) NOT NULL UNIQUE,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `nisn` VARCHAR(20) NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
  `tempat_lahir` VARCHAR(80) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenjang` ENUM('SMP Terpadu', 'SMA Terpadu', 'KMI Intensif', 'Ma''had Aly') NOT NULL,
  `asal_sekolah` VARCHAR(150) NOT NULL,
  `nama_ayah` VARCHAR(120) NOT NULL,
  `nama_ibu` VARCHAR(120) NOT NULL,
  `no_whatsapp` VARCHAR(25) NOT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `alamat_lengkap` TEXT NOT NULL,
  `gelombang` VARCHAR(40) NOT NULL DEFAULT 'Gelombang 1 (2026/2027)',
  `berkas_foto` VARCHAR(255) DEFAULT NULL,
  `berkas_kk` VARCHAR(255) DEFAULT NULL,
  `berkas_akta` VARCHAR(255) DEFAULT NULL,
  `status_pendaftaran` ENUM('Menunggu Verifikasi', 'Terverifikasi', 'Lulus Seleksi', 'Daftar Ulang', 'Tidak Lulus') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `catatan_panitia` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Pesan Kontak
CREATE TABLE IF NOT EXISTS `pesan_kontak` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `no_telepon` VARCHAR(30) DEFAULT NULL,
  `subjek` VARCHAR(180) NOT NULL,
  `pesan` TEXT NOT NULL,
  `status_baca` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Pengaturan Situs
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `kunci` VARCHAR(60) PRIMARY KEY,
  `nilai` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Galeri Video YouTube
CREATE TABLE IF NOT EXISTS `galeri_video` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA AWAL
-- ============================================================

INSERT IGNORE INTO `pengaturan` (`kunci`, `nilai`) VALUES
('nama_pesantren', 'Pondok Pesantren Darussalam Rajapolah'),
('tagline', 'Mencetak Generasi Unggul Berprestasi Berlandaskan Panca Jiwa Pondok'),
('pimpinan', 'Dr. KH. Ahmad Deni Rustandi, M.Ag.'),
('alamat', 'Kp. Narunggul, Desa Tanjungpura, Kec. Rajapolah, Kab. Tasikmalaya, Jawa Barat 46155'),
('telepon', '0852-1522-0033'),
('email', 'darussalamrajapolahtasikmalaya@gmail.com'),
('tahun_ajaran_psb', '2026/2027'),
('gelombang_aktif', 'Gelombang 1 (Oktober 2026 – Februari 2027)');

INSERT IGNORE INTO `berita` (`judul`, `slug`, `kategori`, `ringkasan`, `konten`, `gambar`, `penulis`, `views`, `status`, `tanggal_terbit`) VALUES
(
  'Guru Ponpes Darussalam Rajapolah Ikuti Diklat PPIH Arab Saudi 1447 H/2026 M',
  'guru-ponpes-darussalam-rajapolah-ikuti-diklat-ppih-arab-saudi-2026',
  'Berita Pondok',
  'Tenaga pendidik Pondok Pesantren Darussalam Rajapolah Tasikmalaya turut ambil bagian dalam Pendidikan dan Pelatihan Petugas Penyelenggara Ibadah Haji (PPIH) Arab Saudi tahun 1447 H/2026 M.',
  '<p>Pondok Pesantren Darussalam Rajapolah Tasikmalaya terus mendorong peran aktif para guru dan tenaga pendidik dalam pengabdian keumatan di tingkat nasional hingga internasional. Salah satunya ditunjukkan melalui keikutsertaan guru Ponpes Darussalam dalam <strong>Pendidikan dan Pelatihan Petugas Penyelenggara Ibadah Haji (PPIH) Arab Saudi Tahun 1447 H / 2026 M</strong>.</p><p>Keikutsertaan ini merupakan bagian dari komitmen pesantren untuk melahirkan kader pendidik yang tidak hanya cakap di dalam kelas, melainkan juga siap terjun langsung melayani tamu-tamu Allah di Tanah Suci dengan bekal keilmuan manasik, penguasaan Bahasa Arab, serta jiwa keikhlasan dan pelayanan.</p><p>Pimpinan Pondok Dr. KH. Ahmad Deni Rustandi, M.Ag. menyampaikan rasa syukur dan doa semoga amanah sebagai pelayan jamaah haji membawa keberkahan bagi pribadi, lembaga pesantren, dan umat Islam Indonesia.</p>',
  'assets/images/berita/berita-ibadah-masjid.jpg',
  'Tim Media Darussalam',
  342,
  'published',
  '2026-01-20'
),
(
  'Perluas Jaringan Internasional, Guru Darussalam Ikuti Global Teaching Program di Thailand',
  'guru-darussalam-ikuti-global-teaching-program-songserm-thailand',
  'Prestasi Santri',
  'Memperkuat wawasan global pesantren, delegasi guru Ponpes Darussalam Rajapolah mengikuti Global Teaching Program di Songserm Sasana Vitaya School, Thailand.',
  '<p>Dalam rangka memperluas jejaring pendidikan Islam internasional dan meningkatkan mutu pembelajaran bilingual, Pondok Pesantren Darussalam Rajapolah Tasikmalaya mengirimkan guru dalam program <strong>Global Teaching Program di Songserm Sasana Vitaya School, Thailand</strong>.</p><p>Selama program berlangsung, delegasi pendidik Darussalam berbagi praktik pembelajaran bahasa Arab, bahasa Inggris, serta metode pembinaan karakter pesantren modern berbasis <em>Panca Jiwa Pondok</em> kepada para pelajar di Thailand.</p><p>Kerja sama lintas negara ini diharapkan membuka cakrawala global bagi santri dan dewan asatidz Darussalam Rajapolah agar terus berkontribusi dalam peradaban Islam di kawasan Asia Tenggara dan dunia.</p>',
  'assets/images/berita/berita-global-teaching.jpg',
  'Bagian Pengajaran KMI',
  298,
  'published',
  '2026-01-12'
),
(
  'Penerimaan Santri Baru (PSB) Tahun Ajaran 2026/2027 Resmi Dibuka',
  'penerimaan-santri-baru-psb-2026-2027-resmi-dibuka',
  'Pengumuman',
  'Pondok Pesantren Darussalam Rajapolah Tasikmalaya membuka Penerimaan Santri Baru (PSB) jenjang SMP Terpadu, SMA Terpadu, dan KMI untuk Tahun Ajaran 2026/2027.',
  '<p>Assalamu''alaikum Warahmatullahi Wabarakatuh. Pondok Pesantren Darussalam Rajapolah Tasikmalaya kembali membuka <strong>Penerimaan Santri Baru (PSB) Tahun Ajaran 2026/2027</strong> bagi putra-putri lulusan SD/MI maupun SMP/MTs dari seluruh Indonesia.</p><p>Pendidikan di Darussalam memadukan secara utuh sistem <strong>Kulliyatul Mu''allimin/Mu''allimat Al-Islamiyah (KMI) ala Gontor</strong>, kajian <strong>Kitab Kuning (Salafiyah)</strong>, program <strong>Tahsin &amp; Tahfidz Al-Qur''an</strong>, serta pendidikan formal <strong>SMP Terpadu</strong> dan <strong>SMA Terpadu</strong> yang keduanya telah meraih predikat <strong>Terakreditasi A</strong>.</p><h3>Pendaftaran Praktis Secara Online</h3><p>Calon wali santri dapat langsung mengisi formulir pendaftaran daring di halaman PSB Online website ini, mengunggah berkas digital (Pas Foto, KK, Akta), mencetak Kartu Bukti Pendaftaran PSB (PDF), serta memantau status seleksi secara transparan.</p>',
  'assets/images/berita/berita-psb.jpg',
  'Panitia PSB Darussalam',
  518,
  'published',
  '2025-11-15'
),
(
  'Pagelaran Seni Darussalam (PSD) & Panggung Gembira: Media Pendidikan Kreativitas Santri Akhir KMI',
  'pagelaran-seni-darussalam-panggung-gembira-santri-akhir-kmi',
  'Berita Pondok',
  'Puncak Pekan Perkenalan Khutbatul ''Arsy dimeriahkan dengan Pagelaran Seni Darussalam (PSD) yang seluruh konsep panggung, seni, dan acaranya dikelola langsung oleh santri akhir KMI.',
  '<p>Suasana megah dan penuh kekaguman menyelimuti halaman utama kampus dalam perhelatan akbar <strong>Pagelaran Seni Darussalam (PSD) / Panggung Gembira</strong> yang menjadi puncak penutup rangkaian Pekan Perkenalan Khutbatul ''Arsy (PPKA).</p><p>Seluruh rangkaian acara—mulai dari rancang bangun latar panggung kolosal bertuliskan <em>Darussalam Rajapolah</em>, tata cahaya, tata suara, drama kolosal, paduan suara, seni bela diri, hingga penampilan budaya Nusantara—dipanitiai sepenuhnya oleh santri kelas akhir KMI di bawah bimbingan Bagian Pengasuhan Santri dan dewan guru.</p><p>Di lingkungan pesantren modern, Panggung Gembira bukanlah sekadar hiburan, melainkan <strong>media pendidikan kepemimpinan, kerja sama tim, manajemen acara, kemandirian, dan penggalian bakat seni Islami</strong> yang membentuk mental tangguh para santri sebelum terjun ke masyarakat.</p>',
  'assets/images/galeri/pagelaran-seni-darussalam.jpg',
  'Tim Media Darussalam',
  467,
  'published',
  '2025-08-30'
),
(
  'Pekan Perkenalan Khutbatul ''Arsy (PPKA) & Apel Tahunan: Wujudkan Santri Mandiri Berdaya Saing Tinggi',
  'pekan-perkenalan-khutbatul-arsy-ppka-apel-tahunan-2025',
  'Berita Pondok',
  'Apel Tahunan PPKA dan istigasah bersama digelar khidmat dengan kehadiran Pimpinan Pondok, Camat Rajapolah, anggota DPRD Kab. Tasikmalaya, serta para wali santri.',
  '<p>Mengawali tahun ajaran baru, Pondok Pesantren Darussalam Rajapolah Tasikmalaya menyelenggarakan <strong>Apel Tahunan Pekan Perkenalan Khutbatul ''Arsy (PPKA)</strong> yang dirangkaikan dengan istigasah bersama di lapangan utama pesantren.</p><p>Acara tersebut dihadiri langsung oleh Pimpinan Pondok <strong>Dr. KH. Ahmad Deni Rustandi, M.Ag.</strong>, Badan Wakaf, dewan asatidz, aparat pemerintahan Kecamatan Rajapolah, anggota DPRD Kabupaten Tasikmalaya, tokoh masyarakat, serta para wali santri.</p><p>Mengusung semangat mewujudkan <strong>santri mandiri berdaya saing tinggi untuk Indonesia maju</strong>, PPKA dimeriahkan dengan defile barisan santri, pengibaran bendera, penampilan tari massal, pramuka, serta kuliah umum falsafah kepesantrenan agar santri baru maupun lama memahami visi, misi, dan Panca Jiwa Pondok.</p>',
  'assets/images/berita/berita-ppka-apel.jpg',
  'Tim Media Darussalam',
  389,
  'published',
  '2025-08-22'
),
(
  'Sidang Badan Wakaf ke-18 Ponpes Darussalam Rajapolah Evaluasi & Rancang Strategi Pendidikan',
  'sidang-badan-wakaf-ke-18-ponpes-darussalam-rajapolah',
  'Berita Pondok',
  'Dipimpin Dr. KH. Ahmad Deni Rustandi, M.Ag., Sidang Badan Wakaf ke-18 mengevaluasi program tahun ajaran berjalan dan merumuskan langkah strategis pengembangan pesantren.',
  '<p>Pondok Pesantren Darussalam Rajapolah Tasikmalaya menyelenggarakan <strong>Sidang Badan Wakaf ke-18</strong> pada 18 Agustus 2025 bertempat di lingkungan kampus Kampung Narunggul, Desa Tanjungpura, Kecamatan Rajapolah.</p><p>Sidang yang dipimpin oleh Pimpinan Pondok <strong>Dr. KH. Ahmad Deni Rustandi, M.Ag.</strong> bersama jajaran anggota Badan Wakaf ini membahas evaluasi menyeluruh pelaksanaan program pendidikan, pengasuhan santri, dan pengelolaan aset wakaf tahun ajaran 2024/2025.</p><p>Selain evaluasi, forum tertinggi kelembagaan pesantren ini turut merumuskan program strategis untuk tahun ajaran 2025/2026–2026/2027, meliputi penguatan mutu kurikulum KMI dan sekolah formal, pengembangan sarana asrama di atas lahan wakaf, serta perluasan kaderisasi guru dan jaringan alumni.</p>',
  'assets/images/berita/berita-badan-wakaf.jpg',
  'Sekretariat Badan Wakaf',
  276,
  'published',
  '2025-08-18'
),
(
  'Kesyukuran Milad ke-17, Khataman 68 Santri Akhir KMI (Mafaza Generation) & Peresmian Masjid Al-Musanif',
  'milad-ke-17-khataman-kmi-mafaza-generation-peresmian-masjid-al-musanif',
  'Berita Pondok',
  'Milad ke-17 Darussalam Rajapolah diwarnai khataman 68 santri akhir KMI Angkatan ke-13 serta peresmian Masjid Al-Musanif kampus putra bersama Direktur KMI Gontor.',
  '<p>Rasa syukur mendalam menyelimuti keluarga besar Pondok Pesantren Darussalam Rajapolah dalam peringatan <strong>Kesyukuran Milad ke-17</strong> yang dirangkaikan dengan <strong>Khataman 68 Santri Kelas Akhir KMI Angkatan ke-13 (Mafaza Generation)</strong>.</p><p>Momentum bersejarah tersebut sekaligus menandai <strong>peresmian dan mulai digunakannya Masjid Al-Musanif</strong> di area kampus putra. Acara ini dihadiri oleh Direktur KMI Pondok Modern Darussalam Gontor <strong>KH. Masyhudi Subari, M.A.</strong>, para pejabat daerah, sesepuh ulama Jawa Barat, serta ribuan wali santri dan alumni.</p><p>Peresmian Masjid Al-Musanif diharapkan semakin memakmurkan kegiatan ibadah berjamaah, kajian kitab kuning, halaqah tahfidz Al-Qur''an, serta pembinaan ruhani seluruh santri Darussalam Rajapolah.</p>',
  'assets/images/galeri/masjid-ummahatul-muminin.jpg',
  'Tim Media Darussalam',
  445,
  'published',
  '2024-06-22'
),
(
  'Menanamkan Panca Jiwa Pondok dalam Membentuk Karakter Santri di Era Global',
  'menanamkan-panca-jiwa-pondok-di-era-global',
  'Artikel Islami',
  'Refleksi falsafah pendidikan pesantren modern: bagaimana Keikhlasan, Kesederhanaan, Kemandirian, Ukhuwah Islamiyah, dan Kebebasan menjaga akhlak generasi muda.',
  '<p>Di tengah arus globalisasi dan perkembangan teknologi yang serba cepat, dunia pendidikan membutuhkan fondasi karakter yang kokoh. Pondok Pesantren Darussalam Rajapolah memegang teguh <strong>Panca Jiwa Pondok</strong> sebagai ruh seluruh proses pendidikan 24 jam.</p><h3>1. Jiwa Keikhlasan</h3><p>Segala aktivitas di pesantren—belajar, mengajar, dan mengabdi—diniatkan tulus semata-mata mengharap ridha Allah SWT.</p><h3>2. Jiwa Kesederhanaan</h3><p>Hidup bersahaja dan wajar melatih keteguhan hati, kebesaran jiwa, serta sikap tidak bergantung pada kemewahan duniawi.</p><h3>3. Jiwa Kemandirian</h3><p>Santri dilatih mengurus keperluannya sendiri dan mengelola organisasi pelajar (OPPD) secara bertanggung jawab.</p><h3>4. Jiwa Ukhuwah Islamiyah</h3><p>Kehidupan asrama menumbuhkan persaudaraan Islam yang hangat lintas daerah tanpa memandang latar belakang.</p><h3>5. Jiwa Kebebasan (Keterbukaan)</h3><p>Bebas berpikir positif, berwawasan luas, terbuka terhadap ilmu pengetahuan global, namun tetap berpegang pada Al-Qur''an dan As-Sunnah ''ala Manhaj Ahlussunnah wal Jama''ah.</p>',
  'assets/images/berita/berita-panca-jiwa.jpg',
  'Dr. KH. Ahmad Deni Rustandi, M.Ag.',
  532,
  'published',
  '2025-07-10'
);

INSERT IGNORE INTO `galeri` (`judul`, `kategori`, `deskripsi`, `gambar`, `tanggal`) VALUES
('Pimpinan Pondok Bersama Wakil Gubernur Jawa Barat', 'Prestasi & Acara', 'Silaturahim dan kunjungan kehormatan Wakil Gubernur Jawa Barat bersama Pimpinan Pondok Pesantren Darussalam Rajapolah Dr. KH. Ahmad Deni Rustandi, M.Ag.', 'assets/images/galeri/pimpinan-bersama-wagub-jabar.jpg', '2026-11-20'),
('Public Speaking Contest & Pidato Tiga Bahasa Santri', 'Pembelajaran', 'Penampilan dan kompetisi pidato tiga bahasa (Arab, Inggris, Indonesia) santri untuk melatih kepercayaan diri dan retorika dakwah.', 'assets/images/galeri/public-speaking-contest.jpg', '2026-11-18'),
('Penyembelihan Hewan Kurban Idul Adha di Ponpes Darussalam', 'Kegiatan Santri', 'Kebersamaan santri, asatidz, dan panitia dalam pelaksanaan penyembelihan serta pendistribusian hewan kurban Idul Adha bagi masyarakat sekitar.', 'assets/images/galeri/penyembelihan-hewan-kurban.jpg', '2026-11-15'),
('Kunjungan Anggota DPR RI Hj. Nurhayati Meninjau Lokasi Rusun Santri', 'Fasilitas', 'Peninjauan langsung rencana dan lokasi pembangunan rumah susun (rusun) asrama santri di kawasan Pondok Pesantren Darussalam Rajapolah.', 'assets/images/galeri/kunjungan-dpr-ri-rusun.jpg', '2026-11-12'),
('Foto Bersama Keluarga Besar Darussalam dengan Kru RRI Bandung', 'Prestasi & Acara', 'Dokumentasi kebersamaan pimpinan, guru, dan santri Pondok Pesantren Darussalam Rajapolah bersama tim liputan RRI Bandung.', 'assets/images/galeri/foto-bersama-kru-rri-bandung.jpg', '2026-11-10'),
('Pengajian Bulanan: Tausiyah Kesehatan & Pengobatan Ala Nabi', 'Pembelajaran', 'Kajian rutin bulanan bersama para wali santri dan masyarakat umum bertema Kesehatan & Pengobatan Ala Nabi di Masjid Darussalam.', 'assets/images/galeri/pengajian-bulanan-kesehatan-ala-nabi.jpg', '2026-11-05'),
('Masjid Ummahatul Mu''minin Pondok Pesantren Darussalam Rajapolah', 'Fasilitas', 'Suasana asri Masjid Ummahatul Mu''minin dan kawasan belajar Pondok Pesantren Darussalam Rajapolah berlatar perbukitan hijau Tasikmalaya.', 'assets/images/galeri/masjid-ummahatul-muminin.jpg', '2026-10-28'),
('Pagelaran Seni Darussalam (PSD) Santri Akhir KMI', 'Prestasi & Acara', 'Pementasan kolosal Panggung Gembira / Pagelaran Seni Darussalam sebagai puncak Pekan Perkenalan Khutbatul ''Arsy yang dikelola santri akhir KMI.', 'assets/images/galeri/pagelaran-seni-darussalam.jpg', '2026-10-20');

INSERT IGNORE INTO `psb_pendaftar` (`no_pendaftaran`, `nama_lengkap`, `nisn`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `jenjang`, `asal_sekolah`, `nama_ayah`, `nama_ibu`, `no_whatsapp`, `email`, `alamat_lengkap`, `gelombang`, `status_pendaftaran`, `catatan_panitia`) VALUES
('PSB-2026-0001', 'Muhammad Faqih Al-Faruq', '0134567891', 'Laki-laki', 'Tasikmalaya', '2013-05-14', 'SMP Terpadu', 'SDN 1 Rajapolah', 'H. Ahmad Fauzi', 'Siti Aminah', '081234567890', 'fauzi.keluarga@gmail.com', 'Jl. Raya Rajapolah No. 45, Kab. Tasikmalaya, Jawa Barat', 'Gelombang 1 (2026/2027)', 'Terverifikasi', 'Berkas lengkap, jadwal tes seleksi tahap 1 telah dikirim via WhatsApp.'),
('PSB-2026-0002', 'Aisyah Zahra Ramadhani', '0109876542', 'Perempuan', 'Bandung', '2010-08-22', 'SMA Terpadu', 'MTsN 2 Bandung', 'Dedi Kurniawan', 'Neni Nurhayati', '085298765432', 'aisyah.zr@gmail.com', 'Komplek Buah Batu Regency Blok C-12, Kota Bandung, Jawa Barat', 'Gelombang 1 (2026/2027)', 'Lulus Seleksi', 'Selamat! Ananda dinyatakan lulus seleksi masuk SMA Terpadu Darussalam. Silakan melanjutkan proses daftar ulang.');

INSERT IGNORE INTO `pesan_kontak` (`nama`, `email`, `no_telepon`, `subjek`, `pesan`, `status_baca`) VALUES
('Bapak Hendra Wijaya', 'hendra.wijaya@gmail.com', '081322114455', 'Informasi Jadwal Kunjungan Survey Pondok', 'Assalamu''alaikum Admin, kami berencana berkunjung ke Ponpes Darussalam Rajapolah akhir pekan ini untuk melihat fasilitas asrama dan menanyakan rincian PSB SMP Terpadu. Mohon info jam kunjungannya. Terima kasih.', 0);
