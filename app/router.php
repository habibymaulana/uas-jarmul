<?php
/**
 * Folio Jarmul — Front Controller & Router PHP Murni
 *
 * Mengelola seluruh rute portal portofolio tugas Jaringan Multimedia (Latihan 01–12)
 * atas nama Muhammad Abdillah:
 *   - GET  /                  : Beranda & Katalog 01–12 (filter kategori, cari, kartu/indeks)
 *   - GET  /latihan/{id}      : Halaman detail tugas (pratinjau, galeri, kode sumber)
 *   - ANY  /hasil/{id}        : Eksekusi / penampil hasil langsung tugas 01–12
 *   - GET  /tentang           : Halaman kolofon, profil penulis, & struktur kode
 *   - GET  /media?f=...       : Pengirim berkas media terproteksi dari folder Latihan 1–12
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

$config  = require __DIR__ . '/config.php';
$catalog = require __DIR__ . '/catalog.php';
require_once __DIR__ . '/helpers.php';

$rootDir     = $config['root_dir'];
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = rawurldecode($requestPath);

// Dukungan untuk PHP built-in server (php -S) saat mengakses berkas statis di /assets/
if (PHP_SAPI === 'cli-server' && str_starts_with($requestPath, '/assets/')) {
    $staticFile = resolve_safe_path($rootDir, $requestPath);
    if ($staticFile !== null) {
        return false;
    }
}

// Fallback penyajian /assets/ jika diarahkan ke PHP di lingkungan serverless
if (str_starts_with($requestPath, '/assets/')) {
    serve_media_file($rootDir, $requestPath);
}

// Normalisasi trailing slash kecuali root
if ($requestPath !== '/' && str_ends_with($requestPath, '/')) {
    $requestPath = rtrim($requestPath, '/');
}

/**
 * Helper render halaman ke dalam template layout editorial utama.
 */
$renderLayout = static function (string $viewFile, array $vars, string $pageTitle, string $activeNav) use ($config): void {
    header('Content-Type: text/html; charset=UTF-8');
    extract($vars, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/views/' . $viewFile;
    $contentHtml = (string) ob_get_clean();

    require __DIR__ . '/views/layout.php';
    exit;
};

// =========================================================================
// RUTE 1: Penyaji Media Terproteksi (/media?f=Latihan 1/BERHASIL.png)
// =========================================================================
if ($requestPath === '/media') {
    $fileParam = (string) ($_GET['f'] ?? '');
    serve_media_file($rootDir, $fileParam);
}

// =========================================================================
// RUTE 2: Eksekusi / Hasil Langsung Per Tugas (/hasil/{id})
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
    echo 'Berkas hasil tugas tidak tersedia.';
    exit;
}

// =========================================================================
// RUTE 3: Halaman Detail Per Latihan (/latihan/{id})
// =========================================================================
if (preg_match('#^/latihan/(\d+)$#', $requestPath, $m)) {
    $id = (int) $m[1];
    if (!isset($catalog[$id])) {
        http_response_code(404);
        $renderLayout('about.php', [
            'config' => $config,
            'stats'  => get_portfolio_stats($catalog),
        ], 'Halaman Tidak Ditemukan', '');
    }

    $item     = $catalog[$id];
    $prevItem = $catalog[$id - 1] ?? null;
    $nextItem = $catalog[$id + 1] ?? null;

    $allowedTabs = ['pratinjau', 'galeri', 'kode'];
    $activeTab   = (string) ($_GET['tab'] ?? 'pratinjau');
    if (!in_array($activeTab, $allowedTabs, true)) {
        $activeTab = 'pratinjau';
    }

    $selectedSourcePath = '';
    $sourceData         = null;
    if (!empty($item['source_files'])) {
        $requestedFile = (string) ($_GET['file'] ?? $item['source_files'][0]);
        if (in_array($requestedFile, $item['source_files'], true)) {
            $selectedSourcePath = $requestedFile;
        } else {
            $selectedSourcePath = $item['source_files'][0];
        }
        $sourceData = read_source_file($rootDir, $selectedSourcePath);
    }

    $renderLayout('detail.php', [
        'config'             => $config,
        'item'               => $item,
        'prevItem'           => $prevItem,
        'nextItem'           => $nextItem,
        'activeTab'          => $activeTab,
        'selectedSourcePath' => $selectedSourcePath,
        'sourceData'         => $sourceData,
    ], 'Latihan ' . $item['number'] . ': ' . $item['title'], 'home');
}

// =========================================================================
// RUTE 4: Halaman Kolofon & Profil Penulis (/tentang)
// =========================================================================
if ($requestPath === '/tentang') {
    $renderLayout('about.php', [
        'config' => $config,
        'stats'  => get_portfolio_stats($catalog),
    ], 'Kolofon & Struktur Kode', 'about');
}

// =========================================================================
// RUTE 5: Beranda & Katalog Latihan 01–12 (/)
// =========================================================================
if ($requestPath === '/' || $requestPath === '/index.php' || $requestPath === '/api/index.php') {
    $categoryCounts  = get_category_counts($catalog);
    $activeCategory  = (string) ($_GET['kategori'] ?? 'Semua');
    if (!isset($categoryCounts[$activeCategory])) {
        $activeCategory = 'Semua';
    }

    $searchQuery     = trim((string) ($_GET['q'] ?? ''));
    $viewMode        = ((string) ($_GET['view'] ?? 'kartu') === 'indeks') ? 'indeks' : 'kartu';
    $filteredCatalog = filter_catalog($catalog, $activeCategory, $searchQuery);
    $stats           = get_portfolio_stats($catalog);

    $renderLayout('home.php', [
        'config'          => $config,
        'catalog'         => $catalog,
        'filteredCatalog' => $filteredCatalog,
        'categoryCounts'  => $categoryCounts,
        'stats'           => $stats,
        'activeCategory'  => $activeCategory,
        'searchQuery'     => $searchQuery,
        'viewMode'        => $viewMode,
    ], 'Katalog Praktikum 01–12', $viewMode === 'indeks' ? 'index' : 'home');
}

// =========================================================================
// FALLBACK 404
// =========================================================================
http_response_code(404);
header('Content-Type: text/html; charset=UTF-8');
$contentHtml = '<section class="detail-wrap"><div class="container"><div class="empty-box">'
    . '<div class="kicker" style="justify-content:center;">404 · TIDAK DITEMUKAN</div>'
    . '<h1 class="detail-title" style="font-size:36px;">Halaman Tidak Tersedia</h1>'
    . '<p style="color:var(--ink-soft);margin-bottom:22px;">Alamat yang Anda tuju tidak terdapat dalam katalog Folio Jarmul.</p>'
    . '<a href="/" class="btn btn-primary">Kembali ke Katalog 01–12</a>'
    . '</div></div></section>';
$pageTitle = '404 Tidak Ditemukan';
$activeNav = '';
require __DIR__ . '/views/layout.php';
