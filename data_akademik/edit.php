<?php 

require_once '../database/config.php';

if (isset($_POST['btn_edit'])) {

  $kode_akd = trim(mysqli_real_escape_string($conn, $_POST['kode_akd']));
  $semester = trim(mysqli_real_escape_string($conn, $_POST['semester']));
  $tahun = trim(mysqli_real_escape_string($conn, $_POST['tahun']));
  $is_active = trim(mysqli_real_escape_string($conn, $_POST['is_active']));

  $ambil_data_akd_lama = mysqli_query($conn, "SELECT * FROM akademik WHERE kode_akd='$kode_akd'");
  $data_markul_lama =mysqli_fetch_array($ambil_data_akd_lama);

  $query = "UPDATE akademik SET semester='$semester', tahun ='$tahun', is_active='$is_active' WHERE kode_akd='$kode_akd'";
  $result = mysqli_query($conn, $query) or die(mysqli_error($conn));


  if ($result) {
    echo "<script>alert('Data Akademik berhasil diperbarui.'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat memperbarui data Akademik.');</script>";
  }
}

?>