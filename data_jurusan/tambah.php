<?php 
require_once('../database/config.php');
?>
<html>
<head>
</head>
<body>
<?php
if (isset($_POST['btn_tambah'])) {
    $kode_jurusan = trim(mysqli_real_escape_string($conn, $_POST['kode_jurusan']));
    $nama_jurusan = trim(mysqli_real_escape_string($conn, $_POST['nama_jurusan']));

        $cek_kode_jurusan = mysqli_query($conn, "SELECT * FROM jurusan WHERE kode_jurusan = '$kode_jurusan' ") 
        or die (mysqli_error($conn));
        $rv = mysqli_num_rows($cek_kode_jurusan);

        if ($rv > 0) {
            echo '<script> alert("Kode Akademik Sudah Ada! Input yang lain");
            window.location.href="../data_jurusan" </script>';

        } else {
            $query_simpan = mysqli_query($conn, "INSERT INTO jurusan 
            (kode_jurusan,
            nama_jurusan) 
            VALUES 
            ('$kode_jurusan', 
            '$nama_jurusan')
            ") or die (mysqli_error($conn)) ;

            echo '<script> alert("Data Berhasil Disimpan"); 
            window.location.href="../data_jurusan" </script>';
        }
    }



?>
</body>
</html>