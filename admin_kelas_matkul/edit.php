<?php 

require_once '../database/config.php';

if (isset($_POST['btn_edit'])) {

  $kode_kelas = trim(mysqli_real_escape_string($conn, $_POST['kode_kelas']));
  $nama_kelas = trim(mysqli_real_escape_string($conn, $_POST['nama_kelas']));
  $kode_akd = trim(mysqli_real_escape_string($conn, $_POST['kode_akd']));
  $nik = trim(mysqli_real_escape_string($conn, $_POST['nik']));
  $kode_matkul = trim(mysqli_real_escape_string($conn, $_POST['kode_matkul']));
  $kode_jurusan = trim(mysqli_real_escape_string($conn, $_POST['kode_jurusan']));
  $presentase_nilai = trim(mysqli_real_escape_string($conn, $_POST['presentase_nilai']));

           
        $cek_data_ganda = mysqli_query($conn, "SELECT kode_kelas FROM kelas WHERE  
            kode_akd = '$kode_akd' AND 
            kode_jurusan = '$kode_jurusan' AND 
            nik = '$nik' AND 
            kode_matkul = '$kode_matkul'
            AND kode_kelas != '$kode_kelas'
        ") or die (mysqli_error($conn));

        if (mysqli_num_rows($cek_data_ganda) > 0) {
            // Jika persis data tersebut sudah ada, tolak!
            echo '<script> alert("Data kelas ini sudah ada (meski kode berbeda), Input yang lain");
            window.location.href="../admin_kelas_matkul" </script>';

        } else {
            
            $query = "UPDATE kelas SET kode_matkul='$kode_matkul', nama_kelas ='$nama_kelas', kode_akd='$kode_akd', nik='$nik', kode_jurusan='$kode_jurusan', presentase_nilai='$presentase_nilai'  WHERE kode_kelas='$kode_kelas'";
            $result = mysqli_query($conn, $query);

            if ($result) {
              echo '<script> alert("Data Berhasil Di Edit"); 
            window.location.href="../admin_kelas_matkul" </script>';
          } else {
            echo '<script> alert("Data GAGAL Di Edit !!!!!"); 
            window.location.href="../admin_kelas_matkul" </script>';
          }

            
        }
    
}

?>

