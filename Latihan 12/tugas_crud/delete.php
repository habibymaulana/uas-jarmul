<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Ambil nama file gambar sebelum dihapus dari database
    $query = mysqli_query($conn, "SELECT gambar FROM products WHERE id = $id");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {
        $file_path = 'uploads/' . $data['gambar'];
        if (file_exists($file_path)) {
            unlink($file_path); // Hapus gambar dari folder
        }

        mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    }
}

header("Location: list.php");
exit;
?>