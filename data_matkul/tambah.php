<?php 
require_once('../database/config.php');
?>
<html>
<head>
</head>
<body>
<?php
if (isset($_POST['btn_tambah_matkul'])) {
    $kode_matkul = trim(mysqli_real_escape_string($conn, $_POST['kode_matkul']));
    $nama_matkul = trim(mysqli_real_escape_string($conn, $_POST['nama_matkul']));
    $jml_sks = trim(mysqli_real_escape_string($conn, $_POST['jml_sks']));
    $jml_cpmk = trim(mysqli_real_escape_string($conn, $_POST['jml_cpmk']));

        $cek_kode_matkul = mysqli_query($conn, "SELECT kode_matkul FROM matkul WHERE kode_matkul = '$kode_matkul' ") 
        or die (mysqli_error($conn));
        $rv = mysqli_num_rows($cek_kode_matkul);

        if ($rv > 0) {
            echo '<script> alert("Kode Matkul Sudah Ada! Input yang lain");
            window.location.href="../data_matkul" </script>';

        } else {
            $query_simpan = mysqli_query($conn, "INSERT INTO matkul 
            (kode_matkul,
            nama_matkul,
            jml_sks,
            jml_cpmk) 
            VALUES 
            ('$kode_matkul', 
            '$nama_matkul',
            '$jml_sks',
            '$jml_cpmk')
            ") or die (mysqli_error($conn)) ;

            echo '<script> alert("Data Berhasil Disimpan"); 
            window.location.href="../data_matkul" </script>';
        }
    }



?>
</body>
</html>