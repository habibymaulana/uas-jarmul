<?php
/**
 * Pustaka Abdillah — Ruang Buka Tugas Langsung (/buka/{id})
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   3.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var array $item */
/** @var array|null $prevItem */
/** @var array|null $nextItem */
/** @var string $mode */
/** @var array|null $sourceData */
/** @var string $selectedSourcePath */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan <?= e($item['number']) ?>: <?= e($item['title']) ?> — <?= e($config['site_name']) ?></title>
    <meta name="author" content="<?= e($config['author_name']) ?>">
    <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/editorial.css">
</head>
<body class="reader-page">
    <header class="reader-bar">
        <div class="reader-left">
            <a href="/" class="back-btn">&larr; Kembali</a>
            <span class="reader-badge">LATIHAN <?= e($item['number']) ?></span>
            <h1 class="reader-title"><?= e($item['title']) ?></h1>
        </div>

        <div class="reader-right">
            <?php if (!empty($item['source_files'])): ?>
                <div class="reader-tabs" role="navigation" aria-label="Pilih Mode">
                    <a href="/buka/<?= e((string) $item['id']) ?>" class="<?= $mode === 'hasil' ? 'active' : '' ?>">Hasil</a>
                    <a href="/buka/<?= e((string) $item['id']) ?>?mode=kode" class="<?= $mode === 'kode' ? 'active' : '' ?>">Kode</a>
                </div>
            <?php endif; ?>

            <a href="/hasil/<?= e((string) $item['id']) ?>" target="_blank" rel="noopener noreferrer" class="btn-outline-orange" style="padding:7px 13px;font-size:12.5px;">
                Tab Baru ↗
            </a>

            <?php if ($prevItem !== null): ?>
                <a href="/buka/<?= e((string) $prevItem['id']) ?>" class="nav-square nav-square-prev" title="Latihan <?= e($prevItem['number']) ?>">&lsaquo;</a>
            <?php else: ?>
                <span class="nav-square nav-square-prev disabled">&lsaquo;</span>
            <?php endif; ?>

            <?php if ($nextItem !== null): ?>
                <a href="/buka/<?= e((string) $nextItem['id']) ?>" class="nav-square nav-square-next" title="Latihan <?= e($nextItem['number']) ?>">&rsaquo;</a>
            <?php else: ?>
                <span class="nav-square nav-square-next disabled">&rsaquo;</span>
            <?php endif; ?>
        </div>
    </header>

    <main class="reader-stage">
        <?php if ($mode === 'kode' && !empty($item['source_files'])): ?>
            <div class="code-stage">
                <div class="code-tabs">
                    <?php foreach ($item['source_files'] as $srcPath): ?>
                        <a
                            href="/buka/<?= e((string) $item['id']) ?>?mode=kode&amp;file=<?= e(rawurlencode($srcPath)) ?>"
                            class="code-tab <?= $srcPath === $selectedSourcePath ? 'active' : '' ?>"
                        >
                            <?= e(basename($srcPath)) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if ($sourceData !== null): ?>
                    <div class="code-box">
                        <div class="code-box-head">
                            <span><?= e($sourceData['path']) ?></span>
                            <span><?= e($sourceData['extension']) ?> · <?= e((string) $sourceData['line_count']) ?> baris</span>
                        </div>
                        <div class="code-scroll">
                            <table class="code-table">
                                <tbody>
                                    <?php foreach ($sourceData['lines'] as $lineIdx => $lineText): ?>
                                        <tr>
                                            <td class="code-ln"><?= e((string) ($lineIdx + 1)) ?></td>
                                            <td class="code-src"><?= e($lineText) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <iframe
                src="/hasil/<?= e((string) $item['id']) ?>"
                title="Latihan <?= e($item['number']) ?> — <?= e($item['title']) ?>"
                class="reader-iframe"
            ></iframe>
        <?php endif; ?>
    </main>
</body>
</html>
