<?php
require_once '../database/config.php';

if (isset($_GET['id'])) {
    $id = trim(mysqli_real_escape_string($conn, $_GET['id']));

    // Check if the admin exists
    $check_query = "SELECT * FROM users WHERE id='$id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Admin exists, proceed to delete
        $delete_query = "DELETE FROM users WHERE id='$id'";
        $delete_result = mysqli_query($conn, $delete_query);

        if ($delete_result) {
            echo "<script>alert('Data user berhasil dihapus.'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat menghapus data user.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('User tidak ditemukan.'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('ID user tidak valid.'); window.location.href='index.php';</script>";
}


?>