<?php
/**
 * Folio Jarmul — Halaman Detail Latihan (Pratinjau, Dokumentasi, Kode Sumber)
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var array $item */
/** @var array|null $prevItem */
/** @var array|null $nextItem */
/** @var string $activeTab */
/** @var array|null $sourceData */
/** @var string $selectedSourcePath */
?>

<section class="detail-wrap">
    <div class="container">
        <div class="breadcrumb-bar">
            <div>
                <a href="/">Katalog</a> &nbsp;/&nbsp;
                <span><?= e($item['folder']) ?></span>
            </div>
            <div>
                <?php if ($prevItem !== null): ?>
                    <a href="/latihan/<?= e((string) $prevItem['id']) ?>">&larr; Latihan <?= e($prevItem['number']) ?></a>
                <?php endif; ?>
                <?php if ($prevItem !== null && $nextItem !== null): ?>
                    &nbsp;&middot;&nbsp;
                <?php endif; ?>
                <?php if ($nextItem !== null): ?>
                    <a href="/latihan/<?= e((string) $nextItem['id']) ?>">Latihan <?= e($nextItem['number']) ?> &rarr;</a>
                <?php endif; ?>
            </div>
        </div>

        <header class="detail-header">
            <div>
                <div class="detail-number">
                    <?= e(strtoupper($item['folder'])) ?> &middot; <?= e(strtoupper($item['category'])) ?>
                </div>
                <h1 class="detail-title"><?= e($item['title']) ?></h1>
                <p class="detail-summary"><?= e($item['summary']) ?></p>

                <div class="hero-actions">
                    <a href="/hasil/<?= e((string) $item['id']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent">
                        Buka Hasil Layar Penuh ↗
                    </a>
                    <a href="/#katalog" class="btn btn-outline">
                        &larr; Semua Latihan
                    </a>
                </div>
            </div>

            <aside class="meta-panel" aria-label="Metadata Latihan">
                <div class="meta-row">
                    <span class="meta-key">Penulis</span>
                    <span class="meta-val"><?= e($config['author_name']) ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Urutan</span>
                    <span class="meta-val">Latihan <?= e($item['number']) ?> dari 12</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Direktori</span>
                    <span class="meta-val" style="font-family:var(--font-mono);font-size:12.5px;"><?= e($item['folder']) ?>/</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Status</span>
                    <span class="meta-val">
                        <span class="status-badge status-<?= e($item['status']) ?>">
                            <?= e($item['status_label']) ?>
                        </span>
                    </span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Teknologi</span>
                    <span class="meta-val"><?= e(implode(', ', $item['tags'])) ?></span>
                </div>
            </aside>
        </header>

        <?php if (!empty($item['notes'])): ?>
            <div class="editorial-note">
                <strong>Catatan Kurasi:</strong> <?= e($item['notes']) ?>
            </div>
        <?php endif; ?>

        <nav class="tabs-nav" aria-label="Mode Inspeksi Tugas">
            <a href="/latihan/<?= e((string) $item['id']) ?>?tab=pratinjau" class="tab-link <?= $activeTab === 'pratinjau' ? 'active' : '' ?>">
                Pratinjau Langsung
            </a>
            <a href="/latihan/<?= e((string) $item['id']) ?>?tab=galeri" class="tab-link <?= $activeTab === 'galeri' ? 'active' : '' ?>">
                Dokumentasi (<?= e((string) count($item['screenshots'])) ?>)
            </a>
            <a href="/latihan/<?= e((string) $item['id']) ?>?tab=kode" class="tab-link <?= $activeTab === 'kode' ? 'active' : '' ?>">
                Kode Sumber (<?= e((string) count($item['source_files'])) ?>)
            </a>
        </nav>

        <?php if ($activeTab === 'pratinjau'): ?>
            <div class="preview-frame-shell">
                <div class="preview-toolbar">
                    <div class="toolbar-dots" aria-hidden="true">
                        <span></span><span></span><span></span>
                    </div>
                    <div class="toolbar-url">folio-jarmul / hasil / <?= e($item['number']) ?> — <?= e($item['folder']) ?></div>
                    <a href="/hasil/<?= e((string) $item['id']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
                        Buka di Tab Baru ↗
                    </a>
                </div>
                <iframe
                    src="/hasil/<?= e((string) $item['id']) ?>"
                    title="Pratinjau Langsung <?= e($item['title']) ?>"
                    class="preview-iframe"
                    loading="lazy"
                ></iframe>
            </div>

        <?php elseif ($activeTab === 'galeri'): ?>
            <?php if (empty($item['screenshots'])): ?>
                <div class="empty-box">
                    <h3 style="font-family:var(--font-serif);font-size:23px;margin:0 0 8px;">Tidak ada tangkapan layar terpisah</h3>
                    <p style="color:var(--ink-soft);margin:0 0 18px;">
                        Latihan ini berupa aplikasi langsung yang dapat segera dijalankan pada tab <strong>Pratinjau Langsung</strong>.
                    </p>
                    <a href="/latihan/<?= e((string) $item['id']) ?>?tab=pratinjau" class="btn btn-primary btn-sm">Buka Pratinjau Langsung</a>
                </div>
            <?php else: ?>
                <div class="gallery-grid">
                    <?php foreach ($item['screenshots'] as $idx => $shot): ?>
                        <figure class="gallery-card">
                            <a href="<?= e(media_url($shot['file'])) ?>" target="_blank" rel="noopener noreferrer">
                                <img src="<?= e(media_url($shot['file'])) ?>" alt="<?= e($shot['caption']) ?>" loading="lazy">
                            </a>
                            <figcaption class="gallery-caption">
                                <span><strong>Gambar <?= e(sprintf('%02d', $idx + 1)) ?>.</strong> <?= e($shot['caption']) ?></span>
                                <a href="<?= e(media_url($shot['file'])) ?>" target="_blank" rel="noopener noreferrer" class="card-link-run">Penuh ↗</a>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php elseif ($activeTab === 'kode'): ?>
            <?php if (empty($item['source_files'])): ?>
                <div class="empty-box">
                    <h3 style="font-family:var(--font-serif);font-size:23px;margin:0 0 8px;">Tidak ada berkas kode pada direktori ini</h3>
                    <p style="color:var(--ink-soft);margin:0 0 18px;">
                        Direktori <code><?= e($item['folder']) ?>/</code> hanya memuat dokumentasi atau masih berstatus slot arsip kosong.
                    </p>
                    <a href="/latihan/<?= e((string) $item['id']) ?>?tab=pratinjau" class="btn btn-primary btn-sm">Kembali ke Pratinjau</a>
                </div>
            <?php else: ?>
                <div class="code-switcher">
                    <?php foreach ($item['source_files'] as $srcPath): ?>
                        <?php $isCurrent = ($srcPath === $selectedSourcePath); ?>
                        <a
                            href="/latihan/<?= e((string) $item['id']) ?>?tab=kode&amp;file=<?= e(rawurlencode($srcPath)) ?>"
                            class="code-file-btn <?= $isCurrent ? 'active' : '' ?>"
                        >
                            <?= e(basename($srcPath)) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if ($sourceData !== null): ?>
                    <div class="code-viewer">
                        <div class="code-viewer-head">
                            <span><?= e($sourceData['path']) ?></span>
                            <span><?= e($sourceData['extension']) ?> &middot; <?= e((string) $sourceData['line_count']) ?> baris &middot; <?= e((string) $sourceData['size_kb']) ?> KB</span>
                        </div>
                        <div class="code-scroll">
                            <table class="code-table">
                                <tbody>
                                    <?php foreach ($sourceData['lines'] as $lineIdx => $lineContent): ?>
                                        <tr>
                                            <td class="code-ln"><?= e((string) ($lineIdx + 1)) ?></td>
                                            <td class="code-src"><?= e($lineContent) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        <nav class="detail-pager" aria-label="Navigasi Antar Latihan">
            <?php if ($prevItem !== null): ?>
                <a href="/latihan/<?= e((string) $prevItem['id']) ?>" class="pager-link">
                    <span class="pager-dir">&larr; Sebelumnya · Latihan <?= e($prevItem['number']) ?></span>
                    <span class="pager-title"><?= e($prevItem['title']) ?></span>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>

            <a href="/#katalog" class="btn btn-outline btn-sm">Indeks 01–12</a>

            <?php if ($nextItem !== null): ?>
                <a href="/latihan/<?= e((string) $nextItem['id']) ?>" class="pager-link" style="text-align:right;">
                    <span class="pager-dir">Berikutnya · Latihan <?= e($nextItem['number']) ?> &rarr;</span>
                    <span class="pager-title"><?= e($nextItem['title']) ?></span>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>
        </nav>
    </div>
</section>
