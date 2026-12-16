<?php
include 'db.php';

if (isset($_POST['update'])) {
    $id          = (int) $_POST['id'];
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga       = (int) $_POST['harga'];
    $gambar_lama = $_POST['gambar_lama'];

    // Cek apakah user mengupload gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        $nama_gambar = $gambar_lama;
    } else {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file  = $_FILES['gambar']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $valid_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ekstensi, $valid_ext)) {
            $nama_gambar = time() . '_' . rand(100, 999) . '.' . $ekstensi;
            move_uploaded_file($tmp_file, 'uploads/' . $nama_gambar);

            // Hapus file gambar lama dari folder
            if (file_exists('uploads/' . $gambar_lama)) {
                unlink('uploads/' . $gambar_lama);
            }
        } else {
            die("Format file tidak valid!");
        }
    }

    $query = "UPDATE products SET nama_produk='$nama_produk', harga='$harga', gambar='$nama_gambar' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: list.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>