<?php
include 'db.php';
$id = (int) $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"] { width: 300px; padding: 8px; }
        button { padding: 8px 16px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Edit Data Produk</h2>
    <form action="edit_process.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">

        <div class="form-group">
            <label>Nama Produk:</label>
            <input type="text" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']); ?>" required>
        </div>
        <div class="form-group">
            <label>Harga (Rp):</label>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
        </div>
        <div class="form-group">
            <label>Gambar Saat Ini:</label>
            <img src="uploads/<?= $data['gambar']; ?>" width="100"><br><br>
            <label>Ganti Gambar (Kosongkan jika tidak ingin mengubah):</label>
            <input type="file" name="gambar" accept="image/*">
        </div>
        <button type="submit" name="update">Update Data</button>
        <a href="list.php">Batal</a>
    </form>

</body>
</html>