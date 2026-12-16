<?php
/**
 * Folio Jarmul — Simulasi Interaktif PHP untuk Latihan 01
 * Upload Aset Game & Web Multimedia (Replikasi Interaktif Tanpa MySQL Lokal)
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

$cookieKey = 'jarmul_l1_assets';
$defaultAssets = [
    [
        'id'        => 1,
        'title'     => 'POLISI BINATANG',
        'file_type' => 'JPG',
        'file_size' => '29.62 KB',
        'preview'   => media_url('Latihan 1/BERHASIL.png'),
    ],
    [
        'id'        => 2,
        'title'     => 'Kachow',
        'file_type' => 'JPG',
        'file_size' => '39.03 KB',
        'preview'   => media_url('Latihan 1/DATABASE.png'),
    ],
];

$assets = $defaultAssets;
if (!empty($_COOKIE[$cookieKey])) {
    $decoded = json_decode((string) $_COOKIE[$cookieKey], true);
    if (is_array($decoded) && !empty($decoded)) {
        $assets = $decoded;
    }
}

$flashType = '';
$flashMsg  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_demo'])) {
        $assets = $defaultAssets;
        @setcookie($cookieKey, '', time() - 3600, '/');
        $flashType = 'success';
        $flashMsg  = 'Daftar aset demo dikembalikan ke data awal praktikum.';
    } else {
        $title = trim((string) ($_POST['title'] ?? ''));
        $file  = $_FILES['asset_file'] ?? null;

        if ($title === '' || !$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $flashType = 'error';
            $flashMsg  = 'Mohon isi judul aset dan pilih berkas terlebih dahulu.';
        } else {
            $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'mp3', 'wav', 'ogg'];

            if (!in_array($ext, $allowed, true)) {
                $flashType = 'error';
                $flashMsg  = 'Format file tidak didukung! Gunakan Gambar (JPG/PNG) atau Audio (MP3/WAV/OGG).';
            } else {
                $sizeKb = round(((int) ($file['size'] ?? 0)) / 1024, 2) . ' KB';
                $nextId = count($assets) + 1;
                $assets[] = [
                    'id'        => $nextId,
                    'title'     => $title,
                    'file_type' => strtoupper($ext),
                    'file_size' => $sizeKb,
                    'preview'   => '/assets/images/hero-editorial.jpg',
                ];
                @setcookie($cookieKey, json_encode(array_slice($assets, -8)), time() + 3600, '/');
                $flashType = 'success';
                $flashMsg  = 'Aset multimedia berhasil diunggah!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Aset Multimedia — Latihan 01 · Muhammad Abdillah</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 16px;
            background: #F4F5F7;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            color: #18181B;
        }
        .demo-banner {
            max-width: 820px;
            margin: 0 auto 16px;
            background: #FAF8F4;
            border: 1px solid #E4DFD5;
            border-left: 3px solid #9B3B26;
            padding: 10px 14px;
            font-size: 13px;
            color: #4A4A50;
            border-radius: 4px;
        }
        .card {
            max-width: 820px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            padding: 28px 30px;
        }
        h1 { margin: 0 0 12px; font-size: 24px; }
        .msg-success { color: #15803D; font-weight: 600; margin-bottom: 14px; }
        .msg-error { color: #DC2626; font-weight: 600; margin-bottom: 14px; }
        label { display: block; font-weight: 700; font-size: 14px; margin: 14px 0 6px; }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            font-size: 14px;
        }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 16px; flex-wrap: wrap; }
        button {
            background: #0D6EFD;
            color: #FFFFFF;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #0B5ED7; }
        .btn-reset { background: #E4E4E7; color: #18181B; }
        .btn-reset:hover { background: #D4D4D8; }
        hr { border: none; border-top: 1px solid #E5E7EB; margin: 26px 0; }
        h2 { font-size: 19px; margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #0D6EFD; color: #FFFFFF; text-align: left; padding: 11px 12px; }
        td { border-bottom: 1px solid #E5E7EB; padding: 12px; vertical-align: middle; }
        .thumb { width: 58px; height: 42px; object-fit: cover; border-radius: 4px; border: 1px solid #E5E7EB; }
        .sql-box {
            margin-top: 22px;
            background: #18181B;
            color: #F4F4F5;
            padding: 14px 16px;
            border-radius: 6px;
            font-family: ui-monospace, monospace;
            font-size: 12px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="demo-banner">
        <strong>Mode Simulasi PHP — Latihan 01 (Muhammad Abdillah):</strong> Replikasi antarmuka &amp; validasi <em>Upload Aset Game &amp; Web Multimedia</em> dari dokumentasi <code>Latihan 1/</code>. Coba unggah berkas JPG/PNG/MP3 (berhasil) atau format lain seperti PDF/TXT (validasi gagal).
    </div>

    <div class="card">
        <h1>Upload Aset Game &amp; Web Multimedia</h1>

        <?php if ($flashMsg !== ''): ?>
            <p class="<?= $flashType === 'success' ? 'msg-success' : 'msg-error' ?>"><?= e($flashMsg) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label for="title">Judul / Nama Aset:</label>
            <input type="text" id="title" name="title" placeholder="Contoh: Background Musik / Karakter Sprite" required>

            <label for="asset_file">Pilih File (Gambar/Audio):</label>
            <input type="file" id="asset_file" name="asset_file" required>

            <div class="actions">
                <button type="submit">Upload Aset</button>
            </div>
        </form>

        <form method="POST" style="margin-top:10px;">
            <input type="hidden" name="reset_demo" value="1">
            <button type="submit" class="btn-reset">Reset Data Demo</button>
        </form>

        <hr>

        <h2>Daftar Aset Tersimpan di Server</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Preview / Media</th>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Ukuran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assets as $idx => $row): ?>
                    <tr>
                        <td><?= e((string) ($idx + 1)) ?></td>
                        <td><img src="<?= e($row['preview']) ?>" alt="<?= e($row['title']) ?>" class="thumb"></td>
                        <td><?= e($row['title']) ?></td>
                        <td><?= e($row['file_type']) ?></td>
                        <td><?= e($row['file_size']) ?></td>
                        <td><a href="<?= e($row['preview']) ?>" target="_blank" rel="noopener noreferrer" style="color:#0D6EFD;">Buka File</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="sql-box">
-- Skema Database MySQL Asli (Latihan 1 / DATABASE.png) — Database: multimedia_2
CREATE TABLE IF NOT EXISTS assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT NOT NULL,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
        </div>
    </div>
</body>
</html>
