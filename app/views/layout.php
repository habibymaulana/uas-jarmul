<?php
/**
 * Pustaka Abdillah — Layout Utama Perpustakaan
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   2.0.0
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
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Fraunces:ital,opsz,SOFT,wght@0,9..144,100,500;0,9..144,100,600;1,9..144,100,500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/editorial.css">
</head>
<body>
    <header class="topbar">
        <div class="wrap topbar-inner">
            <a href="/" class="brand">
                <span class="brand-icon" aria-hidden="true">P</span>
                <span class="brand-name"><?= e($config['site_name']) ?></span>
            </a>

            <div class="topbar-right">
                <span class="author-chip"><?= e($config['author_name']) ?></span>
                <a href="<?= e($config['repo_url']) ?>" target="_blank" rel="noopener noreferrer" class="gh-link">GitHub ↗</a>
            </div>
        </div>
    </header>

    <main>
        <?= $contentHtml ?>
    </main>

    <footer class="site-footer">
        <div class="wrap footer-inner">
            <span class="footer-brand"><?= e($config['site_name']) ?></span>
            <span>Disusun oleh <strong><?= e($config['author_name']) ?></strong> · <?= e($config['course_name']) ?> · Latihan 1–12</span>
        </div>
    </footer>
</body>
</html>
