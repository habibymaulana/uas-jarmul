<?php
/**
 * Folio Jarmul — Template Layout Editorial Utama
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var string $pageTitle */
/** @var string $activeNav */
/** @var string $contentHtml */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e($config['site_name']) ?> · <?= e($config['author_name']) ?></title>
    <meta name="description" content="<?= e($config['site_description']) ?>">
    <meta name="author" content="<?= e($config['author_name']) ?>">
    <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/editorial.css">
</head>
<body>
    <div class="edition-strip">
        <div class="container edition-strip-inner">
            <span><?= e($config['edition_label']) ?> · <?= e($config['course_name']) ?></span>
            <span>DISUSUN OLEH <?= e(strtoupper($config['author_name'])) ?> · PHP <?= e(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?></span>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="brand" aria-label="<?= e($config['site_name']) ?>">
                <span class="brand-mark"><?= e($config['site_name']) ?><span class="dot">.</span></span>
                <span class="brand-sub"><?= e($config['author_name']) ?></span>
            </a>

            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="/" class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>">Katalog 01–12</a>
                <a href="/?view=indeks#katalog" class="nav-link <?= $activeNav === 'index' ? 'active' : '' ?>">Indeks</a>
                <a href="/tentang" class="nav-link <?= $activeNav === 'about' ? 'active' : '' ?>">Kolofon</a>
                <a href="<?= e($config['repo_url']) ?>" target="_blank" rel="noopener noreferrer" class="nav-pill">GitHub ↗</a>
            </nav>
        </div>
    </header>

    <main>
        <?= $contentHtml ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <p class="footer-brand"><?= e($config['site_name']) ?><span style="color:var(--accent);">.</span></p>
                    <p style="margin:0;color:var(--ink-soft);font-size:14px;max-width:380px;">
                        <?= e($config['site_description']) ?>
                    </p>
                </div>

                <div>
                    <h3 class="footer-heading">Navigasi Cepat</h3>
                    <ul class="footer-list">
                        <li><a href="/">Beranda &amp; Katalog Lengkap</a></li>
                        <li><a href="/?view=indeks#katalog">Daftar Indeks Latihan 01–12</a></li>
                        <li><a href="/tentang">Tentang Penulis &amp; Arsitektur PHP</a></li>
                        <li><a href="<?= e($config['repo_url']) ?>" target="_blank" rel="noopener noreferrer">Repositori GitHub ↗</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Identitas Karya</h3>
                    <ul class="footer-list">
                        <li><strong>Penulis:</strong> <?= e($config['author_name']) ?></li>
                        <li><strong>Mata Kuliah:</strong> <?= e($config['course_name']) ?></li>
                        <li><strong>Bahasa Portal:</strong> PHP Murni (Server-Side)</li>
                        <li><strong>Tema:</strong> Simple Clean Editorial</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; <?= e($config['year']) ?> <?= e($config['author_name']) ?> — <?= e($config['site_name']) ?>.</span>
                <span>DIBANGUN DENGAN PHP <?= e(PHP_VERSION) ?> · ARSIP LATIHAN 01–12</span>
            </div>
        </div>
    </footer>
</body>
</html>
