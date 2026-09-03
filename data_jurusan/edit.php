<?php 

require_once '../database/config.php';

if (isset($_POST['btn_edit'])) {

  $kode_jurusan = trim(mysqli_real_escape_string($conn, $_POST['kode_jurusan']));
  $nama_jurusan = trim(mysqli_real_escape_string($conn, $_POST['nama_jurusan']));

  $ambil_data_jurusan_lama = mysqli_query($conn, "SELECT * FROM jurusan WHERE kode_jurusan='$kode_jurusan'");
  $data_jurusan_lama =mysqli_fetch_array($ambil_data_jurusan_lama);

  $query = "UPDATE jurusan SET nama_jurusan='$nama_jurusan' WHERE kode_jurusan='$kode_jurusan'";
  $result = mysqli_query($conn, $query) or die(mysqli_error($conn));


  if ($result) {
    echo "<script>alert('Data Akademik berhasil diperbarui.'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat memperbarui data Akademik.');</script>";
  }
}

?>