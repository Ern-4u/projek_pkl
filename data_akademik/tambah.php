<?php 
require_once('../database/config.php');
?>
<html>
<head>
</head>
<body>
<?php
if (isset($_POST['btn_tambah'])) {
    $kode_akd = trim(mysqli_real_escape_string($conn, $_POST['kode_akd']));
    $semester = trim(mysqli_real_escape_string($conn, $_POST['semester']));
    $tahun = trim(mysqli_real_escape_string($conn, $_POST['tahun']));
    $is_active = trim(mysqli_real_escape_string($conn, $_POST['is_active']));

        $cek_kode_akd = mysqli_query($conn, "SELECT kode_akd FROM akademik WHERE kode_akd = '$kode_akd' ") 
        or die (mysqli_error($conn));
        $rv = mysqli_num_rows($cek_kode_akd);

        if ($rv > 0) {
            echo '<script> alert("Kode Akademik Sudah Ada! Input yang lain");
            window.location.href="../data_matkul" </script>';

        } else {
            $query_simpan = mysqli_query($conn, "INSERT INTO akademik 
            (kode_akd,
            semester,
            tahun,
            is_active) 
            VALUES 
            ('$kode_akd', 
            '$semester',
            '$tahun',
            '$is_active')
            ") or die (mysqli_error($conn)) ;

            echo '<script> alert("Data Berhasil Disimpan"); 
            window.location.href="../data_akademik" </script>';
        }
    }



?>
</body>
</html>