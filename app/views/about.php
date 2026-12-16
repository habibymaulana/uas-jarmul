<?php
/**
 * Folio Jarmul — Halaman Kolofon, Penulis & Arsitektur Kode
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

/** @var array $config */
/** @var array $stats */
?>

<section class="about-wrap">
    <div class="container about-grid">
        <article class="prose">
            <div class="kicker">Kolofon &amp; Identitas Proyek</div>
            <h1 class="hero-title" style="font-size:clamp(34px, 4vw, 48px);">
                Tentang <em><?= e($config['site_name']) ?></em>
            </h1>

            <p>
                <strong><?= e($config['site_name']) ?></strong> adalah portal arsip editorial yang dirancang khusus untuk mewadahi seluruh rangkaian tugas praktikum mata kuliah <strong><?= e($config['course_name']) ?></strong> mulai dari Latihan 01 hingga Latihan 12 atas nama <strong><?= e($config['author_name']) ?></strong>.
            </p>

            <p>
                Nama <em>Folio Jarmul</em> menggabungkan istilah penerbitan klasik <em>Folio</em> (lembar katalog karya terkurasi) dengan <em>Jarmul</em> (Jaringan Multimedia), mencerminkan penyajian tugas yang rapi, mudah ditelusuri secara kronologis, serta dapat langsung diuji hasilnya di peramban.
            </p>

            <h2>Prinsip Desain Simple Clean Editorial</h2>
            <p>
                Antarmuka dirancang tanpa hiruk-pikuk visual: latar kertas hangat (<code>#FAF8F4</code>), tipografi serif <em>Newsreader</em> untuk judul berwibawa, <em>Plus Jakarta Sans</em> untuk keterbacaan naskah, <em>JetBrains Mono</em> untuk indeks nomor latihan dan penampil kode sumber, serta garis pemisah tipis beraksen terakota (<code>#9B3B26</code>).
            </p>

            <h2>Struktur Kode PHP Murni</h2>
            <p>
                Seluruh arsitektur portal — mulai dari perutean URL, penyaringan kategori, pencarian, pembacaan berkas kode sumber, penyajian media terproteksi, hingga halaman pratinjau hasil per tugas — dibangun menggunakan <strong>PHP murni</strong> tanpa framework JavaScript.
            </p>

<pre class="tree-box">uas-jarmul/ (Folio Jarmul — Muhammad Abdillah)
├── index.php                  # Front controller &amp; router PHP utama
├── api/
│   └── index.php              # Entry point Serverless PHP untuk Vercel
├── app/
│   ├── config.php             # Identitas situs &amp; atribusi Muhammad Abdillah
│   ├── catalog.php            # Registri terstruktur Latihan 01–12
│   ├── helpers.php            # Sanitasi, media server, &amp; pembaca kode
│   └── views/
│       ├── layout.php         # Kerangka masthead &amp; kolofon editorial
│       ├── home.php           # Beranda, filter kategori, &amp; indeks 01–12
│       ├── detail.php         # Detail tugas, iframe pratinjau, galeri &amp; kode
│       ├── about.php          # Halaman kolofon &amp; profil penulis
│       ├── demo_latihan1.php  # Simulasi interaktif PHP Latihan 01
│       ├── demo_latihan9.php  # Halaman status arsip Latihan 09
│       └── demo_latihan12.php # Simulasi interaktif CRUD PHP Latihan 12
├── assets/
│   ├── css/editorial.css      # Desain Simple Clean Editorial (CSS murni)
│   └── images/                # Aset ilustrasi editorial &amp; ikon SVG
├── Latihan 1/ ... Latihan 12/ # Direktori berkas tugas asli praktikum
└── vercel.json                # Konfigurasi runtime vercel-php (PHP 8.3)</pre>
        </article>

        <aside style="display:flex;flex-direction:column;gap:20px;">
            <div class="meta-panel">
                <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;margin-bottom:14px;border-bottom:1px solid var(--line);">
                    <div class="byline-monogram" style="width:48px;height:48px;font-size:18px;">MA</div>
                    <div>
                        <strong style="display:block;font-size:17px;font-family:var(--font-serif);"><?= e($config['author_name']) ?></strong>
                        <span style="font-size:12.5px;color:var(--muted);"><?= e($config['author_role']) ?></span>
                    </div>
                </div>

                <div class="meta-row">
                    <span class="meta-key">Nama Web</span>
                    <span class="meta-val"><?= e($config['site_name']) ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Cakupan</span>
                    <span class="meta-val">Latihan 01 – 12 (<?= e((string) $stats['total']) ?> Entri)</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Bahasa</span>
                    <span class="meta-val">PHP <?= e(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Repositori</span>
                    <span class="meta-val">
                        <a href="<?= e($config['repo_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--accent);">habibymaulana/uas-jarmul ↗</a>
                    </span>
                </div>
            </div>

            <figure class="hero-figure">
                <img src="/assets/images/archive-slot.jpg" alt="Ilustrasi buku arsip editorial Folio Jarmul">
                <figcaption class="hero-caption">
                    <span>FIG. 02 — CATATAN ARSIP</span>
                    <span>FOLIO JARMUL</span>
                </figcaption>
            </figure>

            <a href="/" class="btn btn-primary" style="width:100%;">&larr; Kembali ke Katalog 01–12</a>
        </aside>
    </div>
</section>
