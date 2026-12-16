<?php
/**
 * Pustaka Abdillah — Ruang Baca & Rak Tugas Latihan 1–12
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   2.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var array $filteredCatalog */
/** @var array $categoryCounts */
/** @var string $activeCategory */
/** @var string $searchQuery */

$isFiltering = ($activeCategory !== 'Semua' || $searchQuery !== '');

$shelvesMeta = [
    1 => [
        'title' => 'Rak Pertama',
        'range' => 'Latihan 1 – 4',
        'note'  => 'Upload media, kuis API, pemindai jaringan, dan generator suara',
    ],
    2 => [
        'title' => 'Rak Kedua',
        'range' => 'Latihan 5 – 8',
        'note'  => 'Permainan visi AI, catur web, pemutar musik, dan arcade',
    ],
    3 => [
        'title' => 'Rak Ketiga',
        'range' => 'Latihan 9 – 12',
        'note'  => 'Catatan arsip, portal sejarah, Tetris klasik, dan CRUD produk',
    ],
];

$renderCard = static function (array $item, bool $useShelfLayout): string {
    $isWide = $useShelfLayout && (($item['layout'] ?? 'book-card') === 'wide-split');
    $classes = ['book-card', 'spine-' . ($item['spine'] ?? 'terracotta')];
    if ($isWide) {
        $classes[] = 'wide-split';
    } else {
        $classes[] = 'book-card-vertical';
    }
    if ($useShelfLayout && isset($item['span'])) {
        $classes[] = 'span-' . (int) $item['span'];
    }

    $hasCode = !empty($item['source_files']);
    ob_start();
    ?>
    <article class="<?= e(implode(' ', $classes)) ?>">
        <a href="/buka/<?= e((string) $item['id']) ?>" class="book-media">
            <img src="<?= e(cover_url($item)) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
        </a>

        <div class="book-body">
            <div class="book-top">
                <span class="book-num">Latihan <?= e($item['number']) ?></span>
                <span class="book-cat"><?= e($item['category']) ?></span>
            </div>

            <h3 class="book-title">
                <a href="/buka/<?= e((string) $item['id']) ?>"><?= e($item['title']) ?></a>
            </h3>

            <p class="book-desc"><?= e($item['subtitle']) ?></p>

            <div class="book-tags">
                <?php foreach ($item['tags'] as $tag): ?>
                    <span class="book-tag"><?= e($tag) ?></span>
                <?php endforeach; ?>
            </div>

            <div class="book-actions">
                <a href="/buka/<?= e((string) $item['id']) ?>" class="btn-open">
                    Buka Tugas &rarr;
                </a>
                <?php if ($hasCode): ?>
                    <a href="/buka/<?= e((string) $item['id']) ?>?mode=kode" class="btn-code">
                        Lihat Kode
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php
    return (string) ob_get_clean();
};
?>

<section class="library-welcome">
    <div class="wrap">
        <div class="welcome-card">
            <div>
                <span class="welcome-pill">
                    <span class="welcome-pill-dot" aria-hidden="true"></span>
                    Koleksi Tugas · <?= e($config['course_name']) ?>
                </span>

                <h1 class="welcome-title">
                    Selamat datang di ruang baca karya <em><?= e($config['author_name']) ?></em>.
                </h1>

                <p class="welcome-desc">
                    Semua tugas praktikum dari <strong>Latihan 1 sampai Latihan 12</strong> tersusun rapi di rak berikut. Klik judul mana saja untuk langsung membuka dan mencobanya.
                </p>

                <form action="/#rak" method="GET" class="search-row">
                    <?php if ($activeCategory !== 'Semua'): ?>
                        <input type="hidden" name="kategori" value="<?= e($activeCategory) ?>">
                    <?php endif; ?>
                    <input
                        type="search"
                        name="q"
                        value="<?= e($searchQuery) ?>"
                        placeholder="Cari tugas, game, atau topik..."
                        class="search-box"
                        aria-label="Cari tugas"
                    >
                    <button type="submit" class="search-btn">Cari</button>
                </form>

                <div class="filter-row" role="navigation" aria-label="Pilih Kategori">
                    <?php foreach ($categoryCounts as $catName => $catCount): ?>
                        <?php
                        $params = [];
                        if ($catName !== 'Semua') {
                            $params['kategori'] = $catName;
                        }
                        if ($searchQuery !== '') {
                            $params['q'] = $searchQuery;
                        }
                        $href = '/' . ($params ? '?' . http_build_query($params) : '') . '#rak';
                        ?>
                        <a href="<?= e($href) ?>" class="chip <?= $activeCategory === $catName ? 'active' : '' ?>">
                            <span><?= e($catName) ?></span>
                            <span class="chip-num"><?= e((string) $catCount) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="welcome-art">
                <img src="/assets/images/hero-editorial.jpg" alt="Ilustrasi ruang baca Pustaka Abdillah">
            </div>
        </div>
    </div>
</section>

<section id="rak" class="shelves-wrap">
    <div class="wrap">
        <?php if (empty($filteredCatalog)): ?>
            <div class="empty-state">
                <h2 style="font-family:var(--font-display);font-size:26px;margin:0 0 8px;">Tugas tidak ditemukan</h2>
                <p style="color:var(--ink-soft);margin:0 0 20px;">
                    Tidak ada tugas yang cocok dengan pencarian "<strong><?= e($searchQuery) ?></strong>".
                </p>
                <a href="/#rak" class="btn-open">Tampilkan Semua Tugas</a>
            </div>

        <?php elseif ($isFiltering): ?>
            <div class="shelf-header">
                <h2 class="shelf-title">
                    Hasil Pilihan
                    <span class="shelf-range"><?= e((string) count($filteredCatalog)) ?> tugas</span>
                </h2>
                <a href="/#rak" class="btn-code">Reset Pencarian &times;</a>
            </div>
            <div class="filtered-grid">
                <?php foreach ($filteredCatalog as $item): ?>
                    <?= $renderCard($item, false) ?>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <?php foreach ($shelvesMeta as $shelfNum => $meta): ?>
                <?php
                $shelfItems = array_values(array_filter(
                    $filteredCatalog,
                    static fn(array $item): bool => (int) ($item['shelf'] ?? 1) === $shelfNum
                ));
                if (empty($shelfItems)) {
                    continue;
                }
                ?>
                <div class="shelf-block">
                    <div class="shelf-header">
                        <h2 class="shelf-title">
                            <?= e($meta['title']) ?>
                            <span class="shelf-range"><?= e($meta['range']) ?></span>
                        </h2>
                        <p class="shelf-note"><?= e($meta['note']) ?></p>
                    </div>

                    <div class="shelf-grid">
                        <?php foreach ($shelfItems as $item): ?>
                            <?= $renderCard($item, true) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
