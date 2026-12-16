<?php
/**
 * Pustaka Abdillah — Layout Utama
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   3.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var string $pageTitle */
/** @var string $contentHtml */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e($config['site_name']) ?></title>
    <meta name="description" content="<?= e($config['site_description']) ?>">
    <meta name="author" content="<?= e($config['author_name']) ?>">
    <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/editorial.css">
</head>
<body>
    <header class="topbar">
        <div class="wrap topbar-inner">
            <a href="/" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="4" width="7" height="16" rx="2" fill="#0E8190"/>
                        <rect x="13" y="4" width="8" height="10" rx="2" fill="#E8681B"/>
                        <circle cx="17" cy="18" r="2.5" fill="#F5EFD6"/>
                    </svg>
                </span>
                <span class="brand-name">Pustaka <span>Abdillah</span></span>
            </a>

            <div class="user-pill">
                <span class="user-avatar" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 3.6-6 8-6s8 2 8 6"/>
                    </svg>
                </span>
                <span><?= e($config['author_name']) ?></span>
            </div>
        </div>
    </header>

    <main>
        <?= $contentHtml ?>
    </main>

    <footer class="site-footer">
        <div class="wrap footer-inner">
            <span class="footer-brand">Pustaka <span>Abdillah</span></span>
            <span><?= e($config['author_name']) ?> · <?= e($config['course_name']) ?> · Latihan 1–12</span>
        </div>
    </footer>
</body>
</html>
