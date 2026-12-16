<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"] { width: 300px; padding: 8px; }
        button { padding: 8px 16px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Tambah Data Baru</h2>
    <form action="upload_process.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Produk:</label>
            <input type="text" name="nama_produk" required>
        </div>
        <div class="form-group">
            <label>Harga (Rp):</label>
            <input type="number" name="harga" required>
        </div>
        <div class="form-group">
            <label>Pilih Gambar:</label>
            <input type="file" name="gambar" accept="image/*" required>
        </div>
        <button type="submit" name="submit">Simpan Data</button>
        <a href="list.php">Batal</a>
    </form>

</body>
</html>