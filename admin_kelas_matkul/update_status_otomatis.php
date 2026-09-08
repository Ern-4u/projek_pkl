<?php
// update_status_otomatis.php
require_once '../database/config.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Update status jadi Non-Aktif
    mysqli_query($conn, "UPDATE pertemuan SET status='0' WHERE id_pertemuan='$id'");
}
?>