<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga       = (int) $_POST['harga'];

    // Buat folder uploads jika belum ada
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $nama_file   = $_FILES['gambar']['name'];
    $tmp_file    = $_FILES['gambar']['tmp_name'];
    $ekstensi    = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $valid_ext   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($ekstensi, $valid_ext)) {
        // Rename file agar unik
        $nama_baru = time() . '_' . rand(100, 999) . '.' . $ekstensi;
        $tujuan    = 'uploads/' . $nama_baru;

        if (move_uploaded_file($tmp_file, $tujuan)) {
            $query = "INSERT INTO products (nama_produk, harga, gambar) VALUES ('$nama_produk', '$harga', '$nama_baru')";
            if (mysqli_query($conn, $query)) {
                header("Location: list.php");
                exit;
            } else {
                echo "Gagal menyimpan ke database: " . mysqli_error($conn);
            }
        } else {
            echo "Gagal mengupload gambar.";
        }
    } else {
        echo "Format file tidak didukung! Gunakan JPG, PNG, atau WEBP.";
    }
}
?>