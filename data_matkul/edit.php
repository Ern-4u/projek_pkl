<?php 

require_once '../database/config.php';

if (isset($_POST['btn_edit_matkul'])) {

  $kode_matkul = trim(mysqli_real_escape_string($conn, $_POST['kode_matkul']));
  $nama_matkul = trim(mysqli_real_escape_string($conn, $_POST['nama_matkul']));
  $jml_sks = trim(mysqli_real_escape_string($conn, $_POST['jml_sks']));
  $jml_cpmk = trim(mysqli_real_escape_string($conn, $_POST['jml_cpmk']));

  $ambil_data_matkul_lama = mysqli_query($conn, "SELECT * FROM matkul WHERE kode_matkul='$kode_matkul'");
  $data_markul_lama =mysqli_fetch_array($ambil_data_matkul_lama);

  $query = "UPDATE matkul SET nama_matkul='$nama_matkul', jml_sks ='$jml_sks', jml_cpmk='$jml_cpmk' WHERE kode_matkul='$kode_matkul'";
  $result = mysqli_query($conn, $query) or die(mysqli_error($conn));


  if ($result) {
    echo "<script>alert('Data Matkul berhasil diperbarui.'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat memperbarui data matkul.');</script>";
  }
}

?>