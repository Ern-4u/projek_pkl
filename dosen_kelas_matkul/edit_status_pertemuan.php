<?php 

require_once '../database/config.php';

$id_pertemuan = @$_GET['id'];
$kode_kelas = @$_GET['kode_kelas'];
$aksi = @$_GET['aksi'];

if ($aksi == 0) {
    // Jalankan kueri update
    $query = mysqli_query($conn, "UPDATE pertemuan SET status = '1' WHERE id_pertemuan = '$id_pertemuan'");
    
    // Cek apakah kueri berhasil
    if ($query) {
        echo '<script> alert("Status BERHASIL Diaktifkan!"); 
              window.location.href="presensi.php?id='.$id_pertemuan.'&kode_kelas='.$kode_kelas.'" </script>';
    } else {
        echo '<script> alert("Status GAGAL Di Edit !!!!!"); 
              window.location.href="presensi.php?id='.$id_pertemuan.'&kode_kelas='.$kode_kelas.'" </script>';
    }

} elseif ($aksi == 1) {
    // Jalankan kueri update
    $query = mysqli_query($conn, "UPDATE pertemuan SET status = '0' WHERE id_pertemuan = '$id_pertemuan'");
    
    // Cek apakah kueri berhasil
    if ($query) {
        echo '<script> alert("Status BERHASIL Dinonaktifkan!"); 
              window.location.href="presensi.php?id='.$id_pertemuan.'&kode_kelas='.$kode_kelas.'" </script>';
    } else {
        echo '<script> alert("Status GAGAL Di Edit !!!!!"); 
              window.location.href="presensi.php?id='.$id_pertemuan.'&kode_kelas='.$kode_kelas.'" </script>';
    }
}

?>