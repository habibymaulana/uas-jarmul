<?php
/**
 * Pustaka Abdillah — Front Controller & Router PHP Murni
 *
 * Rute ringkas tanpa halaman berlebih:
 *   - GET  /             : Halaman utama perpustakaan (Rak Latihan 1–12)
 *   - GET  /buka/{id}    : Ruang buka tugas langsung + tombol lihat kode
 *   - ANY  /hasil/{id}   : Eksekusi langsung aplikasi Latihan 1–12
 *   - GET  /media?f=...  : Penyaji gambar/media yang aman
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   2.0.0
 */

declare(strict_types=1);

$config  = require __DIR__ . '/config.php';
$catalog = require __DIR__ . '/catalog.php';
require_once __DIR__ . '/helpers.php';

$rootDir     = $config['root_dir'];
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = rawurldecode($requestPath);

// Dukungan berkas statis di /assets/ untuk php -S lokal
if (PHP_SAPI === 'cli-server' && str_starts_with($requestPath, '/assets/')) {
    $staticFile = resolve_safe_path($rootDir, $requestPath);
    if ($staticFile !== null) {
        return false;
    }
}

if (str_starts_with($requestPath, '/assets/')) {
    serve_media_file($rootDir, $requestPath);
}

if ($requestPath !== '/' && str_ends_with($requestPath, '/')) {
    $requestPath = rtrim($requestPath, '/');
}

// =========================================================================
// RUTE 1: Penyaji Media Terproteksi (/media?f=...)
// =========================================================================
if ($requestPath === '/media') {
    $fileParam = (string) ($_GET['f'] ?? '');
    serve_media_file($rootDir, $fileParam);
}

// =========================================================================
// RUTE 2: Jalankan Hasil Tugas Secara Langsung (/hasil/{id})
// =========================================================================
if (preg_match('#^/hasil/(\d+)$#', $requestPath, $m)) {
    $id = (int) $m[1];
    if (!isset($catalog[$id])) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo "Latihan #{$id} tidak ditemukan.";
        exit;
    }

    $item = $catalog[$id];
    $mode = $item['run_mode'];

    if ($mode === 'php_include' && !empty($item['entry_file'])) {
        $target = resolve_safe_path($rootDir, $item['entry_file']);
        if ($target !== null) {
            header('Content-Type: text/html; charset=UTF-8');
            require $target;
            exit;
        }
    }

    if ($mode === 'html_raw' && !empty($item['entry_file'])) {
        $target = resolve_safe_path($rootDir, $item['entry_file']);
        if ($target !== null) {
            header('Content-Type: text/html; charset=UTF-8');
            readfile($target);
            exit;
        }
    }

    if (($mode === 'php_demo' || $mode === 'archive_slot') && !empty($item['demo_view'])) {
        header('Content-Type: text/html; charset=UTF-8');
        require __DIR__ . '/views/' . $item['demo_view'];
        exit;
    }

    http_response_code(404);
    echo 'Berkas tugas tidak tersedia.';
    exit;
}

// =========================================================================
// RUTE 3: Ruang Buka Tugas (/buka/{id} atau alias /latihan/{id})
// =========================================================================
if (preg_match('#^/(?:buka|latihan)/(\d+)$#', $requestPath, $m)) {
    $id = (int) $m[1];
    if (!isset($catalog[$id])) {
        header('Location: /');
        exit;
    }

    $item     = $catalog[$id];
    $prevItem = $catalog[$id - 1] ?? null;
    $nextItem = $catalog[$id + 1] ?? null;
    $mode     = ((string) ($_GET['mode'] ?? 'hasil') === 'kode') ? 'kode' : 'hasil';

    $selectedSourcePath = '';
    $sourceData         = null;
    if (!empty($item['source_files'])) {
        $requestedFile = (string) ($_GET['file'] ?? $item['source_files'][0]);
        $selectedSourcePath = in_array($requestedFile, $item['source_files'], true)
            ? $requestedFile
            : $item['source_files'][0];
        $sourceData = read_source_file($rootDir, $selectedSourcePath);
    }

    header('Content-Type: text/html; charset=UTF-8');
    require __DIR__ . '/views/buka.php';
    exit;
}

// =========================================================================
// RUTE 4: Halaman Utama Perpustakaan Tugas (/)
// =========================================================================
if ($requestPath === '/' || $requestPath === '/index.php' || $requestPath === '/api/index.php') {
    $categoryCounts  = get_category_counts($catalog);
    $activeCategory  = (string) ($_GET['kategori'] ?? 'Semua');
    if (!isset($categoryCounts[$activeCategory])) {
        $activeCategory = 'Semua';
    }

    $searchQuery     = trim((string) ($_GET['q'] ?? ''));
    $filteredCatalog = filter_catalog($catalog, $activeCategory, $searchQuery);

    header('Content-Type: text/html; charset=UTF-8');
    ob_start();
    require __DIR__ . '/views/home.php';
    $contentHtml = (string) ob_get_clean();

    $pageTitle = $config['site_tagline'];
    require __DIR__ . '/views/layout.php';
    exit;
}

// =========================================================================
// FALLBACK: Kembali ke Beranda
// =========================================================================
header('Location: /');
exit;
