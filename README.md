# Folio Jarmul — Arsip Praktikum Jaringan Multimedia

Portal katalog editorial yang menghimpun seluruh urutan tugas praktikum **Latihan 01 hingga Latihan 12** mata kuliah **Jaringan Multimedia**, disusun atas nama **Muhammad Abdillah** dan dibangun sepenuhnya menggunakan **PHP murni** dengan tema *Simple Clean Editorial*.

## Identitas Proyek

- **Nama Website:** Folio Jarmul
- **Penulis / Mahasiswa:** Muhammad Abdillah
- **Mata Kuliah:** Jaringan Multimedia (Proyek UAS)
- **Bahasa Pemrograman Portal:** PHP 8.3 (Murni, Server-Side Rendering)
- **Gaya Desain:** Simple Clean Editorial (warm paper `#FAF8F4`, charcoal ink `#18181B`, terracotta accent `#9B3B26`, tipografi *Newsreader* + *Plus Jakarta Sans* + *JetBrains Mono*)

## Daftar Urutan Latihan (01–12)

| No. | Direktori | Judul Karya | Kategori |
| :-: | :--- | :--- | :--- |
| 01 | `Latihan 1/` | Manajemen Aset Game & Web Multimedia (PHP & MySQL) | Dokumentasi & CRUD |
| 02 | `Latihan 2/` | Random AI Quiz Interaktif (Open Trivia DB API) | AI & Multimedia |
| 03 | `Latihan 3/` | AI Network & Server Scanner (PHP cURL & fsockopen) | PHP & Server |
| 04 | `Latihan 4/` | Flashcard & Generator Suara AI (Text-to-Speech PHP) | AI & Multimedia |
| 05 | `Latihan 5/` | Game Vision AI Multi-Target (MobileNet + PHP State) | AI & Multimedia |
| 06 | `Latihan 6/` | Permainan Catur Web Interaktif | Web Interaktif |
| 07 | `Latihan 7/` | WEBAMP — Pemutar Musik & Equalizer 10-Band | AI & Multimedia |
| 08 | `Latihan 8/` | Snake Neon Arcade (HTML5 Canvas) | Web Interaktif |
| 09 | `Latihan 9/` | Arsip Pertemuan 09 (Slot Terjadwal) | Dokumentasi & CRUD |
| 10 | `Latihan 10/` | Sejarahku — Portal Arsip Sejarah Minimalis | Web Interaktif |
| 11 | `Latihan 11/` | Tetris Klasik — Web Game | Web Interaktif |
| 12 | `Latihan 12/` | CRUD Manajemen Produk & Upload Gambar (PHP & MySQLi) | PHP & Server |

## Struktur Kode

```text
uas-jarmul/
├── api/
│   └── index.php              # Entry point Serverless PHP untuk Vercel
├── app/
│   ├── router.php             # Front controller & router PHP utama
│   ├── config.php             # Konfigurasi identitas & atribusi Muhammad Abdillah
│   ├── catalog.php            # Registri terstruktur Latihan 01–12
│   ├── helpers.php            # Utilitas sanitasi, media server, & pembaca kode
│   └── views/
│       ├── layout.php         # Kerangka editorial (masthead & kolofon)
│       ├── home.php           # Halaman beranda, filter, pencarian, & katalog 01–12
│       ├── detail.php         # Detail tugas, pratinjau langsung, galeri, & kode sumber
│       ├── about.php          # Halaman kolofon & profil Muhammad Abdillah
│       ├── demo_latihan1.php  # Simulasi interaktif PHP untuk Latihan 01
│       ├── demo_latihan9.php  # Halaman status arsip Latihan 09
│       └── demo_latihan12.php # Simulasi interaktif CRUD PHP untuk Latihan 12
├── assets/
│   ├── css/editorial.css      # Stylesheet Simple Clean Editorial
│   └── images/                # Aset ilustrasi editorial & favicon SVG
├── Latihan 1/ ... Latihan 12/ # Direktori berkas praktikum asli
└── vercel.json                # Konfigurasi deployment Vercel PHP (vercel-php)
```

## Menjalankan Secara Lokal

Pastikan PHP 8.1+ sudah terpasang, lalu jalankan perintah berikut di direktori proyek:

```bash
php -S 127.0.0.1:8080 app/router.php
```

Buka `http://127.0.0.1:8080` di peramban.

---

Disusun oleh **Muhammad Abdillah** — *Folio Jarmul*.
