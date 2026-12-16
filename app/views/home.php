<?php
/**
 * Folio Jarmul — Halaman Beranda & Katalog Latihan 01–12
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var array $catalog */
/** @var array $filteredCatalog */
/** @var array $categoryCounts */
/** @var array $stats */
/** @var string $activeCategory */
/** @var string $searchQuery */
/** @var string $viewMode */
?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="kicker">Arsip Praktikum · Latihan 01–12</div>
            <h1 class="hero-title">
                Katalog Karya &amp; Eksperimen <em>Jaringan Multimedia</em>.
            </h1>
            <p class="hero-lead">
                Selamat datang di <strong><?= e($config['site_name']) ?></strong> — ruang kurasi editorial yang menghimpun seluruh rangkaian tugas praktikum dari Latihan 01 hingga Latihan 12 dalam satu portal berbasis PHP murni. Setiap karya dapat dikunjungi langsung, ditinjau dokumentasinya, serta diperiksa kode sumbernya.
            </p>

            <div class="hero-byline">
                <div class="byline-monogram" aria-hidden="true">MA</div>
                <div>
                    <span class="byline-name"><?= e($config['author_name']) ?></span>
                    <span class="byline-role"><?= e($config['author_role']) ?> · Proyek UAS</span>
                </div>
            </div>

            <div class="hero-actions">
                <a href="#katalog" class="btn btn-primary">Jelajahi Latihan 01–12 &darr;</a>
                <a href="/tentang" class="btn btn-outline">Kolofon &amp; Struktur Kode</a>
            </div>
        </div>

        <figure class="hero-figure">
            <img src="/assets/images/hero-editorial.jpg" alt="Ilustrasi editorial jaringan multimedia dan arsip karya Muhammad Abdillah">
            <figcaption class="hero-caption">
                <span>FIG. 01 — ARSIP JARINGAN &amp; MULTIMEDIA</span>
                <span><?= e(strtoupper($config['author_name'])) ?></span>
            </figcaption>
        </figure>
    </div>
</section>

<section class="stats-strip" aria-label="Ringkasan Arsip">
    <div class="container stats-grid">
        <div class="stat-cell">
            <div class="stat-value"><?= e(sprintf('%02d', $stats['total'])) ?></div>
            <div class="stat-label">Urutan Latihan Terdaftar</div>
        </div>
        <div class="stat-cell">
            <div class="stat-value"><?= e(sprintf('%02d', $stats['active'])) ?></div>
            <div class="stat-label">Karya Aktif &amp; Dapat Dikunjungi</div>
        </div>
        <div class="stat-cell">
            <div class="stat-value"><?= e(sprintf('%02d', $stats['screenshots'])) ?></div>
            <div class="stat-label">Dokumentasi Tangkapan Layar</div>
        </div>
        <div class="stat-cell">
            <div class="stat-value">100%</div>
            <div class="stat-label">Portal PHP Murni</div>
        </div>
    </div>
</section>

<section id="katalog" class="catalog-section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title">Indeks Latihan 01–12</h2>
                <p class="section-subtitle">
                    Pilih salah satu nomor latihan untuk melihat pratinjau langsung, galeri tangkapan layar, atau membuka hasil tugas secara penuh.
                </p>
            </div>
        </div>

        <div class="controls-bar">
            <div class="filter-pills" role="navigation" aria-label="Filter Kategori Latihan">
                <?php foreach ($categoryCounts as $catName => $catCount): ?>
                    <?php
                    $isActive = ($activeCategory === $catName);
                    $params   = [];
                    if ($catName !== 'Semua') {
                        $params['kategori'] = $catName;
                    }
                    if ($searchQuery !== '') {
                        $params['q'] = $searchQuery;
                    }
                    if ($viewMode !== 'kartu') {
                        $params['view'] = $viewMode;
                    }
                    $href = '/' . ($params ? '?' . http_build_query($params) : '') . '#katalog';
                    ?>
                    <a href="<?= e($href) ?>" class="filter-pill <?= $isActive ? 'active' : '' ?>">
                        <span><?= e($catName) ?></span>
                        <span class="filter-count"><?= e((string) $catCount) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="controls-right">
                <form action="/#katalog" method="GET" class="search-form">
                    <?php if ($activeCategory !== 'Semua'): ?>
                        <input type="hidden" name="kategori" value="<?= e($activeCategory) ?>">
                    <?php endif; ?>
                    <?php if ($viewMode !== 'kartu'): ?>
                        <input type="hidden" name="view" value="<?= e($viewMode) ?>">
                    <?php endif; ?>
                    <input
                        type="search"
                        name="q"
                        value="<?= e($searchQuery) ?>"
                        placeholder="Cari latihan, topik..."
                        class="search-input"
                        aria-label="Cari latihan"
                    >
                    <button type="submit" class="btn btn-outline btn-sm">Cari</button>
                </form>

                <?php
                $baseParams = [];
                if ($activeCategory !== 'Semua') {
                    $baseParams['kategori'] = $activeCategory;
                }
                if ($searchQuery !== '') {
                    $baseParams['q'] = $searchQuery;
                }
                $cardHref  = '/' . ($baseParams ? '?' . http_build_query($baseParams) : '') . '#katalog';
                $indexHref = '/?' . http_build_query(array_merge($baseParams, ['view' => 'indeks'])) . '#katalog';
                ?>
                <div class="view-toggle" aria-label="Mode Tampilan">
                    <a href="<?= e($cardHref) ?>" class="<?= $viewMode === 'kartu' ? 'active' : '' ?>">Kartu</a>
                    <a href="<?= e($indexHref) ?>" class="<?= $viewMode === 'indeks' ? 'active' : '' ?>">Indeks</a>
                </div>
            </div>
        </div>

        <?php if (empty($filteredCatalog)): ?>
            <div class="empty-box">
                <h3 style="font-family:var(--font-serif);font-size:24px;margin:0 0 8px;">Tidak ada latihan yang cocok</h3>
                <p style="color:var(--ink-soft);margin:0 0 18px;">
                    Pencarian untuk "<strong><?= e($searchQuery) ?></strong>" pada kategori <strong><?= e($activeCategory) ?></strong> tidak menemukan hasil.
                </p>
                <a href="/#katalog" class="btn btn-primary btn-sm">Reset Filter</a>
            </div>
        <?php elseif ($viewMode === 'indeks'): ?>
            <div class="index-table-wrap">
                <table class="index-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Latihan &amp; Deskripsi</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filteredCatalog as $item): ?>
                            <tr>
                                <td class="index-num"><?= e($item['number']) ?></td>
                                <td>
                                    <a href="/latihan/<?= e((string) $item['id']) ?>" class="index-title">
                                        <?= e($item['title']) ?>
                                    </a>
                                    <span class="index-sub"><?= e($item['subtitle']) ?></span>
                                </td>
                                <td><span class="card-category"><?= e($item['category']) ?></span></td>
                                <td>
                                    <span class="status-badge status-<?= e($item['status']) ?>">
                                        <?= e($item['status_label']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="index-actions">
                                        <a href="/latihan/<?= e((string) $item['id']) ?>" class="btn btn-outline btn-sm">Detail</a>
                                        <a href="/hasil/<?= e((string) $item['id']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm">Hasil ↗</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($filteredCatalog as $item): ?>
                    <article class="work-card">
                        <a href="/latihan/<?= e((string) $item['id']) ?>" class="card-media">
                            <img src="<?= e(cover_url($item)) ?>" alt="Pratinjau <?= e($item['folder']) ?>: <?= e($item['title']) ?>" loading="lazy">
                            <span class="card-index-badge">LATIHAN <?= e($item['number']) ?></span>
                        </a>

                        <div class="card-body">
                            <div class="card-meta-row">
                                <span class="card-category"><?= e($item['category']) ?></span>
                                <span class="status-badge status-<?= e($item['status']) ?>">
                                    <?= e($item['status_label']) ?>
                                </span>
                            </div>

                            <h3 class="card-title">
                                <a href="/latihan/<?= e((string) $item['id']) ?>"><?= e($item['title']) ?></a>
                            </h3>

                            <p class="card-desc"><?= e($item['subtitle']) ?></p>

                            <div class="tag-list">
                                <?php foreach ($item['tags'] as $tag): ?>
                                    <span class="tag"><?= e($tag) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="card-footer">
                                <a href="/latihan/<?= e((string) $item['id']) ?>" class="card-link-detail">
                                    Tinjau Karya &rarr;
                                </a>
                                <a href="/hasil/<?= e((string) $item['id']) ?>" target="_blank" rel="noopener noreferrer" class="card-link-run">
                                    Buka Hasil ↗
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
