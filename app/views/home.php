<?php
/**
 * Pustaka Abdillah — Halaman Utama Perpustakaan Tugas (Latihan 1–12)
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   3.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var array $catalog */
/** @var array $filteredCatalog */
/** @var array $categoryCounts */
/** @var string $activeCategory */
/** @var string $searchQuery */

$totalTasks  = count($catalog);
$readyTasks  = count(array_filter($catalog, static fn(array $t): bool => ($t['run_mode'] ?? '') !== 'archive_slot'));
?>

<section class="hero-section">
    <div class="wrap">
        <div class="hero-panel">
            <div class="hero-panel-bar">
                <span>PERPUSTAKAAN TUGAS · <?= e(strtoupper($config['course_name'])) ?></span>
                <span class="hero-panel-dots" aria-hidden="true">
                    <span style="background:#0E8190;"></span>
                    <span style="background:#E8681B;"></span>
                    <span style="background:#071D3B;"></span>
                </span>
            </div>

            <div class="hero-panel-body">
                <div class="hero-top">
                    <div>
                        <h1 class="hero-title">
                            Koleksi Latihan 1–12 <span><?= e($config['author_name']) ?></span>
                        </h1>
                        <p class="hero-desc">
                            Seluruh tugas praktikum tersusun rapi dalam satu tempat. Pilih nomor latihan di bawah atau gunakan pencarian untuk langsung membuka dan mencoba hasilnya.
                        </p>
                    </div>

                    <div class="stat-squares" aria-label="Ringkasan Tugas">
                        <div class="stat-square stat-square-orange">
                            <span class="stat-square-num"><?= e(sprintf('%02d', $totalTasks)) ?></span>
                            <span class="stat-square-label">Total Tugas</span>
                        </div>
                        <div class="stat-square stat-square-teal">
                            <span class="stat-square-num"><?= e(sprintf('%02d', $readyTasks)) ?></span>
                            <span class="stat-square-label">Siap Dibuka</span>
                        </div>
                    </div>
                </div>

                <div class="stepper-wrap">
                    <div class="stepper-label">
                        <span>Akses Cepat Urutan Latihan</span>
                        <span>01 &mdash; 12</span>
                    </div>
                    <nav class="stepper-track" aria-label="Navigasi Cepat Latihan 1 sampai 12">
                        <?php foreach ($catalog as $step): ?>
                            <?php $isMuted = ($step['run_mode'] ?? '') === 'archive_slot'; ?>
                            <a
                                href="/buka/<?= e((string) $step['id']) ?>"
                                class="step-node <?= $isMuted ? 'step-muted' : '' ?>"
                                title="Latihan <?= e($step['number']) ?>: <?= e($step['title']) ?>"
                            >
                                <?= e($step['number']) ?>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="daftar" class="controls-section">
    <div class="wrap">
        <div class="controls-bar">
            <nav class="tab-group" aria-label="Filter Kategori">
                <?php foreach ($categoryCounts as $catName => $catCount): ?>
                    <?php
                    $params = [];
                    if ($catName !== 'Semua') {
                        $params['kategori'] = $catName;
                    }
                    if ($searchQuery !== '') {
                        $params['q'] = $searchQuery;
                    }
                    $href = '/' . ($params ? '?' . http_build_query($params) : '') . '#daftar';
                    ?>
                    <a href="<?= e($href) ?>" class="tab-item <?= $activeCategory === $catName ? 'active' : '' ?>">
                        <span><?= e($catName) ?></span>
                        <span class="tab-count">(<?= e((string) $catCount) ?>)</span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <form action="/#daftar" method="GET" class="search-form">
                <?php if ($activeCategory !== 'Semua'): ?>
                    <input type="hidden" name="kategori" value="<?= e($activeCategory) ?>">
                <?php endif; ?>
                <div class="search-field">
                    <span class="search-icon-box" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="<?= e($searchQuery) ?>"
                        placeholder="Cari latihan..."
                        class="search-input"
                        aria-label="Cari latihan"
                    >
                </div>
                <button type="submit" class="btn-search">Cari</button>
            </form>
        </div>
    </div>
</section>

<section class="grid-section">
    <div class="wrap">
        <?php if (empty($filteredCatalog)): ?>
            <div class="empty-state">
                <h2 style="margin:0 0 8px;font-size:22px;color:var(--cream);">Tugas tidak ditemukan</h2>
                <p style="margin:0 0 20px;color:var(--text-muted);">
                    Tidak ada hasil untuk "<strong><?= e($searchQuery) ?></strong>".
                </p>
                <a href="/#daftar" class="btn-solid-orange">Tampilkan Semua Latihan</a>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($filteredCatalog as $item): ?>
                    <?php
                    $isOrangeAccent = ($item['id'] % 2 === 0);
                    $hasCode        = !empty($item['source_files']);
                    $btnClass       = $isOrangeAccent ? 'btn-solid-orange' : 'btn-solid-teal';
                    ?>
                    <article class="task-card">
                        <a href="/buka/<?= e((string) $item['id']) ?>" class="card-media">
                            <img src="<?= e(cover_url($item)) ?>" alt="Latihan <?= e($item['number']) ?>: <?= e($item['title']) ?>" loading="lazy">
                            <span class="card-num-badge">LATIHAN <?= e($item['number']) ?></span>
                        </a>

                        <div class="card-body">
                            <div class="card-meta">
                                <span class="card-cat <?= $isOrangeAccent ? 'is-orange' : '' ?>">
                                    <?= e($item['category']) ?>
                                </span>
                            </div>

                            <h2 class="card-title">
                                <a href="/buka/<?= e((string) $item['id']) ?>"><?= e($item['title']) ?></a>
                            </h2>

                            <p class="card-desc"><?= e($item['subtitle']) ?></p>

                            <div class="card-actions <?= $hasCode ? '' : 'single-action' ?>">
                                <a href="/buka/<?= e((string) $item['id']) ?>" class="<?= e($btnClass) ?>">
                                    Buka Tugas &rarr;
                                </a>
                                <?php if ($hasCode): ?>
                                    <a href="/buka/<?= e((string) $item['id']) ?>?mode=kode" class="btn-outline-orange">
                                        Kode
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
