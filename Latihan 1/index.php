<?php
/**
 * Latihan 1 — Upload & Manajemen Aset Game & Web Multimedia
 *
 * Aplikasi PHP lengkap untuk mengunggah, memvalidasi, mempratinjau (gambar & audio),
 * dan mengelola aset multimedia. Mendukung penyimpanan lokal otomatis di server
 * (JSON + Data URI di /tmp) sehingga langsung dapat digunakan baik di localhost
 * maupun di Vercel, serta dilengkapi skema MySQL (database.sql) untuk phpMyAdmin.
 *
 * @package   PustakaAbdillah
 * @author    Muhammad Abdillah
 * @version   2.0.0
 */

declare(strict_types=1);

$storageFile = sys_get_temp_dir() . '/pustaka_abdillah_latihan1_assets.json';
$allowedImageExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowedAudioExt = ['mp3', 'wav', 'ogg'];
$allowedExt = array_merge($allowedImageExt, $allowedAudioExt);
$maxBytes = 2 * 1024 * 1024; // 2 MB

/**
 * Membuat data contoh bawaan berupa gambar SVG & nada audio WAV agar tabel langsung hidup.
 */
$getDefaultAssets = static function (): array {
    $spriteSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 100">'
        . '<rect width="160" height="100" rx="10" fill="#F5EFE6"/>'
        . '<circle cx="52" cy="50" r="24" fill="#C45C3E"/>'
        . '<rect x="86" y="30" width="44" height="40" rx="8" fill="#2E5E4E"/>'
        . '<circle cx="108" cy="50" r="9" fill="#FBF9F5"/>'
        . '</svg>';

    $bgSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 100">'
        . '<rect width="160" height="100" rx="10" fill="#EBF0EC"/>'
        . '<path d="M0 78 Q40 42 80 62 T160 52 L160 100 L0 100 Z" fill="#3D6B59"/>'
        . '<circle cx="122" cy="30" r="14" fill="#D48B3B"/>'
        . '</svg>';

    return [
        [
            'id'          => 'sample-1',
            'title'       => 'Karakter Sprite Utama',
            'file_name'   => 'karakter_sprite.svg',
            'file_type'   => 'PNG',
            'media_kind'  => 'image',
            'file_size'   => '12.40 KB',
            'data_uri'    => 'data:image/svg+xml;base64,' . base64_encode($spriteSvg),
            'uploaded_at' => date('d M Y, H:i'),
        ],
        [
            'id'          => 'sample-2',
            'title'       => 'Latar Pemandangan Level 1',
            'file_name'   => 'bg_level_01.svg',
            'file_type'   => 'JPG',
            'media_kind'  => 'image',
            'file_size'   => '18.75 KB',
            'data_uri'    => 'data:image/svg+xml;base64,' . base64_encode($bgSvg),
            'uploaded_at' => date('d M Y, H:i'),
        ],
    ];
};

$loadAssets = static function () use ($storageFile, $getDefaultAssets): array {
    if (is_file($storageFile)) {
        $raw = @file_get_contents($storageFile);
        if ($raw !== false) {
            $parsed = json_decode($raw, true);
            if (is_array($parsed)) {
                return $parsed;
            }
        }
    }
    return $getDefaultAssets();
};

$saveAssets = static function (array $items) use ($storageFile): void {
    @file_put_contents($storageFile, json_encode(array_values($items), JSON_UNESCAPED_SLASHES));
};

$assets = $loadAssets();
$statusType = '';
$statusMessage = '';
$filterKind = (string) ($_GET['tipe'] ?? 'semua');

// Aksi hapus atau reset
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? 'upload');

    if ($action === 'delete' && !empty($_POST['asset_id'])) {
        $targetId = (string) $_POST['asset_id'];
        $assets = array_values(array_filter($assets, static fn(array $a): bool => (string) $a['id'] !== $targetId));
        $saveAssets($assets);
        $statusType = 'success';
        $statusMessage = 'Aset berhasil dihapus dari daftar.';
    } elseif ($action === 'reset') {
        $assets = $getDefaultAssets();
        $saveAssets($assets);
        $statusType = 'success';
        $statusMessage = 'Daftar aset dikembalikan ke contoh awal.';
    } elseif ($action === 'upload') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $file  = $_FILES['asset_file'] ?? null;

        if ($title === '') {
            $statusType = 'error';
            $statusMessage = 'Judul atau nama aset tidak boleh kosong.';
        } elseif (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $statusType = 'error';
            $statusMessage = 'Gagal membaca berkas. Pastikan file dipilih dan ukurannya di bawah 2 MB.';
        } else {
            $origName = (string) $file['name'];
            $tmpPath  = (string) $file['tmp_name'];
            $size     = (int) ($file['size'] ?? 0);
            $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $statusType = 'error';
                $statusMessage = 'Format file tidak didukung! Gunakan Gambar (JPG, PNG, GIF, WEBP) atau Audio (MP3, WAV, OGG).';
            } elseif ($size <= 0 || $size > $maxBytes) {
                $statusType = 'error';
                $statusMessage = 'Ukuran file melebihi batas maksimal 2 MB.';
            } else {
                $binary = @file_get_contents($tmpPath);
                if ($binary === false) {
                    $statusType = 'error';
                    $statusMessage = 'Berkas tidak dapat diproses oleh server.';
                } else {
                    $mimeMap = [
                        'jpg'  => 'image/jpeg',
                        'jpeg' => 'image/jpeg',
                        'png'  => 'image/png',
                        'gif'  => 'image/gif',
                        'webp' => 'image/webp',
                        'mp3'  => 'audio/mpeg',
                        'wav'  => 'audio/wav',
                        'ogg'  => 'audio/ogg',
                    ];
                    $mime      = $mimeMap[$ext] ?? 'application/octet-stream';
                    $mediaKind = in_array($ext, $allowedAudioExt, true) ? 'audio' : 'image';
                    $sizeLabel = $size >= 1048576
                        ? round($size / 1048576, 2) . ' MB'
                        : round($size / 1024, 2) . ' KB';

                    array_unshift($assets, [
                        'id'          => uniqid('asset_', true),
                        'title'       => $title,
                        'file_name'   => basename($origName),
                        'file_type'   => strtoupper($ext),
                        'media_kind'  => $mediaKind,
                        'file_size'   => $sizeLabel,
                        'data_uri'    => 'data:' . $mime . ';base64,' . base64_encode($binary),
                        'uploaded_at' => date('d M Y, H:i'),
                    ]);

                    // Batasi maksimal 12 entri agar penyimpanan sementara tetap ringan
                    $assets = array_slice($assets, 0, 12);
                    $saveAssets($assets);

                    $statusType = 'success';
                    $statusMessage = 'Aset multimedia "' . $title . '" berhasil diunggah!';
                }
            }
        }
    }
}

$visibleAssets = array_values(array_filter($assets, static function (array $item) use ($filterKind): bool {
    if ($filterKind === 'gambar') {
        return ($item['media_kind'] ?? 'image') === 'image';
    }
    if ($filterKind === 'audio') {
        return ($item['media_kind'] ?? 'image') === 'audio';
    }
    return true;
}));

$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Aset Game &amp; Web Multimedia — Muhammad Abdillah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 18px 48px;
            background: #FBF9F5;
            color: #24211E;
            font-family: "DM Sans", -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
        }
        .wrap { max-width: 900px; margin: 0 auto; }
        .card {
            background: #FFFFFF;
            border: 1px solid #E8E1D5;
            border-radius: 18px;
            padding: 28px 30px;
            margin-bottom: 22px;
        }
        .eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #B44B2F;
            background: #F8ECE7;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        h1 {
            font-family: "Fraunces", Georgia, serif;
            font-size: 30px;
            font-weight: 600;
            margin: 0 0 6px;
            color: #1F1C19;
        }
        .sub { margin: 0 0 22px; color: #676058; font-size: 14.5px; }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 18px;
        }
        .alert-success { background: #EAF4EE; color: #1E5C3E; border: 1px solid #C5E2D1; }
        .alert-error { background: #FCECEB; color: #A32A22; border: 1px solid #F2C7C4; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 6px; color: #3A3530; }
        input[type="text"], input[type="file"] {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #D9D0C3;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            background: #FCFBF8;
            color: #24211E;
        }
        input[type="text"]:focus { outline: none; border-color: #B44B2F; background: #FFFFFF; }
        .form-actions { display: flex; gap: 10px; align-items: center; margin-top: 18px; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .btn-primary { background: #24211E; color: #FBF9F5; }
        .btn-primary:hover { background: #B44B2F; }
        .btn-soft { background: #F4EFE6; color: #4A433C; border-color: #E2D9CB; }
        .btn-soft:hover { background: #EAE2D5; }
        .btn-danger { background: #FCECEB; color: #A32A22; padding: 6px 12px; font-size: 12.5px; }
        .btn-danger:hover { background: #A32A22; color: #FFFFFF; }
        .list-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .list-head h2 {
            font-family: "Fraunces", Georgia, serif;
            font-size: 22px;
            margin: 0;
        }
        .pills { display: flex; gap: 6px; flex-wrap: wrap; }
        .pill {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            color: #5C554E;
            background: #F4EFE6;
        }
        .pill.active { background: #24211E; color: #FBF9F5; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            text-align: left;
            padding: 12px 14px;
            background: #F6F1E9;
            color: #5E564E;
            font-size: 12.5px;
            font-weight: 600;
            border-bottom: 1px solid #E5DDD0;
        }
        th:first-child { border-radius: 10px 0 0 10px; }
        th:last-child { border-radius: 0 10px 10px 0; }
        td { padding: 14px; border-bottom: 1px solid #EFE9DF; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        .thumb {
            width: 78px;
            height: 52px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #E5DDD0;
            background: #FBF9F5;
            display: block;
        }
        audio { height: 34px; max-width: 190px; }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            background: #F4EFE6;
            color: #4D463F;
        }
        .row-actions { display: flex; gap: 8px; align-items: center; }
        .link-open {
            font-size: 13px;
            font-weight: 600;
            color: #2E5E4E;
            text-decoration: none;
        }
        .link-open:hover { text-decoration: underline; }
        @media (max-width: 680px) {
            .form-grid { grid-template-columns: 1fr; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <section class="card">
            <span class="eyebrow">Latihan 01 · Muhammad Abdillah</span>
            <h1>Upload Aset Game &amp; Web Multimedia</h1>
            <p class="sub">Unggah berkas gambar (JPG, PNG, GIF, WEBP) atau audio (MP3, WAV, OGG) maksimal 2 MB untuk langsung disimpan dan dipratinjau.</p>

            <?php if ($statusMessage !== ''): ?>
                <div class="alert <?= $statusType === 'success' ? 'alert-success' : 'alert-error' ?>">
                    <?= $esc($statusMessage) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="upload">
                <div class="form-grid">
                    <div>
                        <label for="title">Judul / Nama Aset</label>
                        <input type="text" id="title" name="title" placeholder="Contoh: Background Musik / Karakter Sprite" required>
                    </div>
                    <div>
                        <label for="asset_file">Pilih File (Gambar / Audio)</label>
                        <input type="file" id="asset_file" name="asset_file" accept=".jpg,.jpeg,.png,.gif,.webp,.mp3,.wav,.ogg" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Upload Aset</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="list-head">
                <h2>Daftar Aset Tersimpan (<?= count($visibleAssets) ?>)</h2>
                <div class="pills">
                    <a href="?tipe=semua" class="pill <?= $filterKind === 'semua' ? 'active' : '' ?>">Semua</a>
                    <a href="?tipe=gambar" class="pill <?= $filterKind === 'gambar' ? 'active' : '' ?>">Gambar</a>
                    <a href="?tipe=audio" class="pill <?= $filterKind === 'audio' ? 'active' : '' ?>">Audio</a>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="action" value="reset">
                        <button type="submit" class="pill" style="border:none;cursor:pointer;">Reset</button>
                    </form>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Preview / Media</th>
                            <th>Judul Aset</th>
                            <th>Tipe</th>
                            <th>Ukuran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($visibleAssets)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center;color:#78716A;padding:28px;">
                                    Belum ada aset pada kategori ini. Silakan unggah file baru di atas.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($visibleAssets as $idx => $row): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td>
                                        <?php if (($row['media_kind'] ?? 'image') === 'audio'): ?>
                                            <audio controls src="<?= $esc($row['data_uri']) ?>"></audio>
                                        <?php else: ?>
                                            <img src="<?= $esc($row['data_uri']) ?>" alt="<?= $esc($row['title']) ?>" class="thumb">
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= $esc($row['title']) ?></strong><br>
                                        <span style="font-size:12px;color:#857D74;"><?= $esc($row['file_name']) ?> · <?= $esc($row['uploaded_at']) ?></span>
                                    </td>
                                    <td><span class="badge"><?= $esc($row['file_type']) ?></span></td>
                                    <td><?= $esc($row['file_size']) ?></td>
                                    <td>
                                        <div class="row-actions">
                                            <a href="<?= $esc($row['data_uri']) ?>" download="<?= $esc($row['file_name']) ?>" class="link-open">Unduh</a>
                                            <form method="POST" style="margin:0;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="asset_id" value="<?= $esc((string) $row['id']) ?>">
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
