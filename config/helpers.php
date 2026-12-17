<?php
/**
 * Helper umum untuk keamanan, format tanggal Indonesia, CSRF, dan pengaturan situs.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

function e(?string $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/**
 * Mengonversi nomor telepon/WA lokal (mis. 0852-1522-0033) ke format internasional wa.me (6285215220033).
 */
function getWaNumber(?string $phone): string
{
    $digits = preg_replace('/[^0-9]/', '', (string)$phone);
    if ($digits === '') {
        return '6285215220033';
    }
    if (strpos($digits, '0') === 0) {
        return '62' . substr($digits, 1);
    }
    return $digits;
}

function getBaseUrl(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = str_replace('\\', '/', dirname($scriptName));
    // Jika dipanggil dari dalam folder /admin
    if (preg_match('#/admin$#', $dir)) {
        $dir = dirname($dir);
    }
    $dir = rtrim($dir, '/');
    $dir = str_replace(' ', '%20', $dir);
    return $dir === '' ? '' : $dir;
}

function url(string $path = ''): string
{
    $base = getBaseUrl();
    $cleanPath = ltrim($path, '/');
    return $base . '/' . $cleanPath;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function formatTanggalIndo(?string $date): string
{
    if (empty($date)) {
        return '-';
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $ts = strtotime($date);
    if (!$ts) {
        return e($date);
    }
    $d = date('d', $ts);
    $m = (int)date('n', $ts);
    $y = date('Y', $ts);
    return "{$d} {$bulan[$m]} {$y}";
}

function createSlug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-') ?: 'artikel-' . time();
}

function getSiteSettings(): array
{
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }

    $rootDir = dirname(__DIR__);
    $defaultHero = file_exists($rootDir . '/assets/images/hero-darussalam.jpg')
        ? 'assets/images/hero-darussalam.jpg'
        : 'assets/images/hero-campus.jpg';
    $defaultPimpinan = file_exists($rootDir . '/assets/images/pimpinan-pondok.png')
        ? 'assets/images/pimpinan-pondok.png'
        : 'assets/images/pimpinan-pondok.jpg';

    $defaults = [
        'nama_pesantren'   => 'Pondok Pesantren Darussalam Rajapolah',
        'tagline'          => 'Mencetak Generasi Unggul Berprestasi Berlandaskan Panca Jiwa Pondok',
        'pimpinan'         => 'Dr. KH. Ahmad Deni Rustandi, M.Ag.',
        'alamat'           => 'Kp. Narunggul, Desa Tanjungpura, Kec. Rajapolah, Kab. Tasikmalaya, Jawa Barat 46155',
        'telepon'          => '0852-1522-0033',
        'email'            => 'darussalamrajapolahtasikmalaya@gmail.com',
        'tahun_ajaran_psb' => '2026/2027',
        'gelombang_aktif'  => 'Gelombang 1 (Oktober 2026 – Februari 2027)',
        'hero_image'       => $defaultHero,
        'pimpinan_image'   => $defaultPimpinan,
    ];

    try {
        $pdo = getDB();
        $rows = $pdo->query("SELECT `kunci`, `nilai` FROM `pengaturan`")->fetchAll();
        foreach ($rows as $row) {
            $defaults[$row['kunci']] = $row['nilai'];
        }
    } catch (Throwable $e) {
        // Gunakan nilai default jika gagal
    }

    $settings = $defaults;
    return $settings;
}

function getStatusBadgeClass(string $status): string
{
    switch ($status) {
        case 'Lulus Seleksi':
        case 'Daftar Ulang':
            return 'badge-success';
        case 'Terverifikasi':
            return 'badge-info';
        case 'Tidak Lulus':
            return 'badge-danger';
        default:
            return 'badge-warning';
    }
}

/**
 * Deteksi MIME file upload yang aman untuk semua server (termasuk cPanel tanpa ekstensi fileinfo).
 */
function detectUploadMime(string $tmpFile, string $originalName = ''): string
{
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = @$finfo->file($tmpFile);
        if (is_string($mime) && $mime !== '') {
            return $mime;
        }
    }
    if (function_exists('mime_content_type')) {
        $mime = @mime_content_type($tmpFile);
        if (is_string($mime) && $mime !== '') {
            return $mime;
        }
    }
    $imgInfo = @getimagesize($tmpFile);
    if (is_array($imgInfo) && !empty($imgInfo['mime'])) {
        return (string)$imgInfo['mime'];
    }
    $ext = strtolower((string)pathinfo($originalName, PATHINFO_EXTENSION));
    $extMap = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
    ];
    return $extMap[$ext] ?? '';
}

function getUploadErrorMessage(int $errorCode): string
{
    $maxServer = ini_get('upload_max_filesize') ?: '2M';
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return "Ukuran file terlalu besar untuk batas server ({$maxServer}). Perkecil ukuran gambar atau naikkan upload_max_filesize di cPanel.";
        case UPLOAD_ERR_PARTIAL:
            return 'File hanya terunggah sebagian. Silakan coba unggah ulang.';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'Folder temporary server tidak tersedia (hubungi admin hosting cPanel).';
        case UPLOAD_ERR_CANT_WRITE:
            return 'Server gagal menulis file sementara ke disk.';
        default:
            return 'Gagal mengunggah file (kode error: ' . $errorCode . '). Silakan coba lagi.';
    }
}

function handleImageUpload(string $fieldName, string $fallback = 'assets/images/hero-campus.jpg'): array
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => $fallback, 'uploaded' => false];
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => getUploadErrorMessage((int)$_FILES[$fieldName]['error'])];
    }

    $file = $_FILES[$fieldName];
    if ($file['size'] > 4 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Ukuran gambar maksimal 4 MB.'];
    }

    $mime = detectUploadMime($file['tmp_name'], (string)($file['name'] ?? ''));
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Format gambar harus JPG, PNG, atau WEBP.'];
    }

    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($uploadDir)) {
        if (!@mkdir($uploadDir, 0755, true)) {
            return ['ok' => false, 'error' => 'Gagal membuat folder uploads/. Buat folder "uploads" secara manual di File Manager cPanel dengan permission 0755.'];
        }
    }
    if (!is_writable($uploadDir)) {
        @chmod($uploadDir, 0755);
        if (!is_writable($uploadDir)) {
            return ['ok' => false, 'error' => 'Folder uploads/ tidak memiliki izin tulis. Ubah permission folder uploads di cPanel menjadi 0755 atau 0775.'];
        }
    }

    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest     = $uploadDir . DIRECTORY_SEPARATOR . $filename;

    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Tidak dapat menyimpan file gambar ke folder uploads/. Cek permission folder uploads (0755) di cPanel.'];
    }

    return ['ok' => true, 'path' => 'uploads/' . $filename, 'uploaded' => true];
}

/**
 * Upload berkas persyaratan PSB (Foto / KK / Akta) ke folder uploads/psb/
 */
function handlePsbDocumentUpload(string $fieldName, string $prefix, bool $allowPdf = true, int $maxMb = 4): array
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null, 'uploaded' => false];
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => getUploadErrorMessage((int)$_FILES[$fieldName]['error'])];
    }

    $file = $_FILES[$fieldName];
    if ($file['size'] > $maxMb * 1024 * 1024) {
        return ['ok' => false, 'error' => "Ukuran file {$prefix} maksimal {$maxMb} MB."];
    }

    $mime = detectUploadMime($file['tmp_name'], (string)($file['name'] ?? ''));
    $allowed = [
        'image/jpeg'  => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png'   => 'png',
        'image/webp'  => 'webp',
    ];
    if ($allowPdf) {
        $allowed['application/pdf'] = 'pdf';
    }

    if (!isset($allowed[$mime])) {
        $fmt = $allowPdf ? 'JPG, PNG, WEBP, atau PDF' : 'JPG, PNG, atau WEBP';
        return ['ok' => false, 'error' => "Format {$prefix} harus {$fmt}."];
    }

    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'psb';
    if (!is_dir($uploadDir)) {
        if (!@mkdir($uploadDir, 0755, true)) {
            return ['ok' => false, 'error' => 'Gagal membuat folder uploads/psb/. Cek permission folder uploads di cPanel (0755).'];
        }
    }

    $safePrefix = preg_replace('/[^a-z0-9_-]/i', '', $prefix);
    $filename   = strtolower($safePrefix) . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest       = $uploadDir . DIRECTORY_SEPARATOR . $filename;

    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => "Tidak dapat menyimpan file {$prefix}. Cek permission folder uploads/psb di cPanel."];
    }

    return ['ok' => true, 'path' => 'uploads/psb/' . $filename, 'uploaded' => true];
}

/**
 * Mengekstrak ID video YouTube (11 karakter) dari berbagai format tautan YouTube.
 */
function extractYoutubeId(?string $url): ?string
{
    $url = trim((string)$url);
    if ($url === '') {
        return null;
    }
    if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
        return $url;
    }
    $patterns = [
        '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/',
        '/[?&]v=([a-zA-Z0-9_-]{11})/',
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $m)) {
            return $m[1];
        }
    }
    return null;
}
