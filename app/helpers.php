<?php
/**
 * Folio Jarmul — Fungsi Utilitas PHP Murni
 *
 * Menangani sanitasi output HTML, resolusi URL aset dan media secara aman,
 * pembacaan berkas kode sumber, serta statistik katalog.
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

/**
 * Escape teks agar aman ditampilkan pada HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Membentuk URL media terproteksi untuk berkas di dalam folder Latihan 1–12.
 */
function media_url(string $relativePath): string
{
    return '/media?f=' . rawurlencode(ltrim($relativePath, '/'));
}

/**
 * Membentuk URL cover sebuah item katalog (baik dari /assets maupun /media).
 */
function cover_url(array $item): string
{
    if (($item['cover_type'] ?? 'asset') === 'media') {
        return media_url($item['cover']);
    }
    return '/' . ltrim($item['cover'], '/');
}

/**
 * Validasi dan resolusi jalur berkas agar selalu berada di dalam root proyek.
 */
function resolve_safe_path(string $rootDir, string $relativePath): ?string
{
    $cleaned = str_replace(["\0", '\\'], ['', '/'], $relativePath);
    $cleaned = ltrim($cleaned, '/');

    if ($cleaned === '' || str_contains($cleaned, '..')) {
        return null;
    }

    $rootReal = realpath($rootDir);
    if ($rootReal === false) {
        return null;
    }

    $target = realpath($rootReal . DIRECTORY_SEPARATOR . $cleaned);
    if ($target === false || !is_file($target)) {
        return null;
    }

    if (!str_starts_with($target, $rootReal . DIRECTORY_SEPARATOR)) {
        return null;
    }

    return $target;
}

/**
 * Mengirim berkas gambar/media secara aman dengan header MIME dan cache.
 */
function serve_media_file(string $rootDir, string $relativePath): void
{
    $allowedMime = [
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
        'svg'  => 'image/svg+xml',
        'css'  => 'text/css; charset=UTF-8',
        'ico'  => 'image/x-icon',
    ];

    $fullPath = resolve_safe_path($rootDir, $relativePath);
    if ($fullPath === null) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Berkas media tidak ditemukan.';
        exit;
    }

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    if (!isset($allowedMime[$ext])) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Tipe berkas tidak diizinkan.';
        exit;
    }

    header('Content-Type: ' . $allowedMime[$ext]);
    header('Content-Length: ' . (string) filesize($fullPath));
    header('Cache-Control: public, max-age=86400');
    readfile($fullPath);
    exit;
}

/**
 * Membaca berkas kode sumber (.php / .html / .css) untuk ditampilkan di penampil kode.
 */
function read_source_file(string $rootDir, string $relativePath): ?array
{
    $allowedExt = ['php', 'html', 'htm', 'css', 'json', 'md'];
    $fullPath   = resolve_safe_path($rootDir, $relativePath);

    if ($fullPath === null) {
        return null;
    }

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return null;
    }

    $content = file_get_contents($fullPath);
    if ($content === false) {
        return null;
    }

    $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];

    return [
        'path'       => $relativePath,
        'basename'   => basename($relativePath),
        'extension'  => strtoupper($ext),
        'size_kb'    => round(filesize($fullPath) / 1024, 2),
        'line_count' => count($lines),
        'lines'      => $lines,
    ];
}

/**
 * Mengambil daftar kategori unik beserta jumlah latihan tiap kategori.
 */
function get_category_counts(array $catalog): array
{
    $counts = ['Semua' => count($catalog)];
    foreach ($catalog as $item) {
        $cat = $item['category'];
        $counts[$cat] = ($counts[$cat] ?? 0) + 1;
    }
    return $counts;
}

/**
 * Menyaring katalog berdasarkan kategori dan kata kunci pencarian.
 */
function filter_catalog(array $catalog, string $category, string $query): array
{
    $category = trim($category);
    $query    = mb_strtolower(trim($query), 'UTF-8');

    return array_values(array_filter($catalog, static function (array $item) use ($category, $query): bool {
        if ($category !== '' && $category !== 'Semua' && $item['category'] !== $category) {
            return false;
        }

        if ($query !== '') {
            $haystack = mb_strtolower(implode(' ', [
                $item['number'],
                $item['folder'],
                $item['title'],
                $item['subtitle'],
                $item['summary'],
                $item['category'],
                implode(' ', $item['tags']),
            ]), 'UTF-8');

            if (!str_contains($haystack, $query)) {
                return false;
            }
        }

        return true;
    }));
}

/**
 * Menghitung ringkasan statistik portofolio.
 */
function get_portfolio_stats(array $catalog): array
{
    $liveCount = 0;
    $demoCount = 0;
    $screenshotTotal = 0;

    foreach ($catalog as $item) {
        if ($item['status'] === 'live') {
            $liveCount++;
        } elseif ($item['status'] === 'demo') {
            $demoCount++;
        }
        $screenshotTotal += count($item['screenshots']);
    }

    return [
        'total'       => count($catalog),
        'active'      => $liveCount + $demoCount,
        'live'        => $liveCount,
        'demo'        => $demoCount,
        'screenshots' => $screenshotTotal,
    ];
}
