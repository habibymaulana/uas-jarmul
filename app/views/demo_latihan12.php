<?php
/**
 * Folio Jarmul — Demo Interaktif PHP untuk Latihan 12
 * CRUD Manajemen Produk & Upload Gambar (Create, Read, Update, Delete)
 *
 * Menyediakan pengalaman CRUD penuh di server tanpa MySQL (seperti Vercel),
 * sambil tetap menampilkan produk asli (HP IPHONE) dari Latihan 12/tugas_crud.
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

$cookieKey = 'jarmul_l12_products';
$defaultImage = media_url('Latihan 12/tugas_crud/uploads/1797431192_655.jpg');

$defaultProducts = [
    [
        'id'          => 1,
        'nama_produk' => 'HP IPHONE',
        'harga'       => 17000000,
        'gambar'      => $defaultImage,
    ],
];

$products = $defaultProducts;
if (!empty($_COOKIE[$cookieKey])) {
    $decoded = json_decode((string) $_COOKIE[$cookieKey], true);
    if (is_array($decoded)) {
        $products = $decoded;
    }
}

$persist = static function (array $items) use ($cookieKey): void {
    @setcookie($cookieKey, json_encode(array_values($items)), time() + 3600, '/');
};

$action = (string) ($_GET['aksi'] ?? 'list');
$notice = '';

// Hapus produk
if ($action === 'hapus' && isset($_GET['id'])) {
    $deleteId = (int) $_GET['id'];
    $products = array_values(array_filter($products, static fn(array $p): bool => (int) $p['id'] !== $deleteId));
    $persist($products);
    header('Location: /hasil/12');
    exit;
}

// Reset demo
if ($action === 'reset') {
    $products = $defaultProducts;
    @setcookie($cookieKey, '', time() - 3600, '/');
    header('Location: /hasil/12');
    exit;
}

// Tambah / Edit produk via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = (string) ($_POST['mode'] ?? '');
    $nama = trim((string) ($_POST['nama_produk'] ?? ''));
    $harga = max(0, (int) ($_POST['harga'] ?? 0));

    if ($mode === 'tambah' && $nama !== '') {
        $maxId = 0;
        foreach ($products as $p) {
            if ((int) $p['id'] > $maxId) {
                $maxId = (int) $p['id'];
            }
        }
        $products[] = [
            'id'          => $maxId + 1,
            'nama_produk' => $nama,
            'harga'       => $harga,
            'gambar'      => $defaultImage,
        ];
        $persist($products);
        header('Location: /hasil/12');
        exit;
    }

    if ($mode === 'edit' && isset($_POST['id']) && $nama !== '') {
        $editId = (int) $_POST['id'];
        foreach ($products as &$p) {
            if ((int) $p['id'] === $editId) {
                $p['nama_produk'] = $nama;
                $p['harga'] = $harga;
                break;
            }
        }
        unset($p);
        $persist($products);
        header('Location: /hasil/12');
        exit;
    }
}

$editProduct = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $targetId = (int) $_GET['id'];
    foreach ($products as $p) {
        if ((int) $p['id'] === $targetId) {
            $editProduct = $p;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk — CRUD Latihan 12 · Muhammad Abdillah</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 28px auto; max-width: 900px; padding: 0 18px; color: #18181B; background: #FFFFFF; }
        .demo-banner {
            background: #FAF8F4;
            border: 1px solid #E4DFD5;
            border-left: 3px solid #9B3B26;
            padding: 10px 14px;
            font-size: 13px;
            color: #4A4A50;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #DDD; padding: 11px; text-align: left; vertical-align: middle; }
        th { background-color: #F4F4F4; }
        img.thumb { max-width: 72px; height: auto; border-radius: 4px; display: block; }
        .btn { display: inline-block; padding: 7px 13px; text-decoration: none; color: #FFFFFF; border-radius: 4px; font-size: 13.5px; border: none; cursor: pointer; }
        .btn-add { background-color: #28A745; }
        .btn-edit { background-color: #FFC107; color: #111111; }
        .btn-del { background-color: #DC3545; }
        .btn-sec { background-color: #6C757D; }
        .top-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .form-card { max-width: 440px; border: 1px solid #E5E7EB; padding: 22px; border-radius: 8px; margin-top: 14px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 9px 10px; border: 1px solid #CBD5E1; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="demo-banner">
        <strong>Mode Demo Interaktif PHP — Latihan 12 (Muhammad Abdillah):</strong> Mereplikasi penuh fitur Tambah, Ubah, dan Hapus dari <code>Latihan 12/tugas_crud/</code> agar dapat dicoba langsung secara daring. Kode asli berbasis MySQLi (<code>db_tugas_crud</code>) dapat diperiksa pada tab <em>Kode Sumber</em>.
    </div>

    <?php if ($action === 'tambah'): ?>
        <h2>Tambah Data Baru</h2>
        <form method="POST" class="form-card">
            <input type="hidden" name="mode" value="tambah">
            <div class="form-group">
                <label>Nama Produk:</label>
                <input type="text" name="nama_produk" placeholder="Contoh: MacBook Air M3" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="harga" placeholder="15000000" required>
            </div>
            <button type="submit" class="btn btn-add">Simpan Data</button>
            <a href="/hasil/12" class="btn btn-sec">Batal</a>
        </form>

    <?php elseif ($action === 'edit' && $editProduct !== null): ?>
        <h2>Edit Data Produk</h2>
        <form method="POST" class="form-card">
            <input type="hidden" name="mode" value="edit">
            <input type="hidden" name="id" value="<?= e((string) $editProduct['id']) ?>">
            <div class="form-group">
                <label>Nama Produk:</label>
                <input type="text" name="nama_produk" value="<?= e($editProduct['nama_produk']) ?>" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="harga" value="<?= e((string) $editProduct['harga']) ?>" required>
            </div>
            <div class="form-group">
                <label>Gambar Saat Ini:</label>
                <img src="<?= e($editProduct['gambar']) ?>" alt="Produk" class="thumb">
            </div>
            <button type="submit" class="btn btn-add">Update Data</button>
            <a href="/hasil/12" class="btn btn-sec">Batal</a>
        </form>

    <?php else: ?>
        <h2>Daftar Data Produk</h2>
        <div class="top-actions">
            <a href="/hasil/12?aksi=tambah" class="btn btn-add">+ Tambah Data Baru</a>
            <a href="/hasil/12?aksi=reset" class="btn btn-sec">Reset Data Awal</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;color:#666;">Belum ada data produk. Klik "+ Tambah Data Baru" atau "Reset Data Awal".</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $i => $row): ?>
                        <tr>
                            <td><?= e((string) ($i + 1)) ?></td>
                            <td><img src="<?= e($row['gambar']) ?>" alt="<?= e($row['nama_produk']) ?>" class="thumb"></td>
                            <td><?= e($row['nama_produk']) ?></td>
                            <td>Rp <?= e(number_format((int) $row['harga'], 0, ',', '.')) ?></td>
                            <td>
                                <a href="/hasil/12?aksi=edit&amp;id=<?= e((string) $row['id']) ?>" class="btn btn-edit">Edit</a>
                                <a href="/hasil/12?aksi=hapus&amp;id=<?= e((string) $row['id']) ?>" class="btn btn-del" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
