<?php
/**
 * Pustaka Abdillah — Fungsi Utilitas PHP Murni
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   2.0.0
 */

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function media_url(string $relativePath): string
{
    return '/media?f=' . rawurlencode(ltrim($relativePath, '/'));
}

function cover_url(array $item): string
{
    if (($item['cover_type'] ?? 'asset') === 'media') {
        return media_url($item['cover']);
    }
    return '/' . ltrim($item['cover'], '/');
}

function resolve_safe_path(string $rootDir, string $relativePath): ?string
{
    $cleaned = str_replace(["\0", '\\'], ['', '/'], $relativePath);
    $cleaned = ltrim($cleaned, '/');

    if ($cleaned === '' || str_contains($cleaned, '..')) {
        return null;
    }

    // Pastikan gambar lama di folder Latihan 1 tidak pernah disajikan
    if (preg_match('#^Latihan 1/.*\.(png|jpe?g|gif|webp)$#i', $cleaned)) {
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
        echo 'Berkas tidak ditemukan.';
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

function read_source_file(string $rootDir, string $relativePath): ?array
{
    $allowedExt = ['php', 'html', 'htm', 'css', 'sql', 'json'];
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

function get_category_counts(array $catalog): array
{
    $counts = ['Semua' => count($catalog)];
    foreach ($catalog as $item) {
        $cat = $item['category'];
        $counts[$cat] = ($counts[$cat] ?? 0) + 1;
    }
    return $counts;
}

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
