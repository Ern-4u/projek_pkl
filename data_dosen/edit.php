<?php 

require_once '../database/config.php';

if (isset($_POST['btn_edit_dosen'])) {

  $nik = trim(mysqli_real_escape_string($conn, $_POST['nik']));
  $nama = trim(mysqli_real_escape_string($conn, $_POST['nama']));
  $kontak = trim(mysqli_real_escape_string($conn, $_POST['kontak']));
  $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
  $kelamin = trim(mysqli_real_escape_string($conn, $_POST['kelamin']));

  $ambil_data_mahasiswa_lama = mysqli_query($conn, "SELECT * FROM dosen WHERE nik='$nik'");
  $data_admin_lama =mysqli_fetch_array($ambil_data_mahasiswa_lama);

  $query = "UPDATE dosen SET nama='$nama', kontak ='$kontak', email='$email', kelamin='$kelamin' WHERE nik='$nik'";
  $result = mysqli_query($conn, $query);
  $query_user = mysqli_query($conn, "UPDATE users SET nama = '$nama' WHERE username='$nik'") or die(mysqli_error($conn));

  if ($result) {
    echo "<script>alert('Data Dosen berhasil diperbarui.'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat memperbarui data dosen.');</script>";
  }
}

?>