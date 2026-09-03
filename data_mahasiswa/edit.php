<?php 

require_once '../database/config.php';

if (isset($_POST['btn_edit_mahasiswa'])) {

  $nim = trim(mysqli_real_escape_string($conn, $_POST['nim']));
  $nama = trim(mysqli_real_escape_string($conn, $_POST['nama']));
  $kontak = trim(mysqli_real_escape_string($conn, $_POST['kontak']));
  $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
  $kelamin = trim(mysqli_real_escape_string($conn, $_POST['kelamin']));

  $ambil_data_mahasiswa_lama = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
  $data_admin_lama =mysqli_fetch_array($ambil_data_mahasiswa_lama);

  $query = "UPDATE mahasiswa SET nama='$nama', kontak ='$kontak', email='$email', kelamin='$kelamin' WHERE nim='$nim'";
  $result = mysqli_query($conn, $query);

  $query_user = mysqli_query($conn, "UPDATE users SET nama = '$nama' WHERE username='$nim'") or die(mysqli_error($conn));

  if ($result) {
    echo "<script>alert('Data mahasiswa berhasil diperbarui.'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat memperbarui data mahasiswa.');</script>";
  }
}

?>