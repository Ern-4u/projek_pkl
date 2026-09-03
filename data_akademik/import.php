<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);

require_once '../assets/php_excel/vendor/phpoffice/phpexcel/Classes/PHPExcel.php';
require_once '../database/config.php';

if (isset($_POST['btn_import'])) {
    $file = $_FILES['file_excel']['name'];
    $ekstensi = explode('.', $file);
    $nama_file = 'file'.round(microtime(true)).'.'.end($ekstensi);

    $alamat_tujuan = 'template/'.$nama_file;
    $file_alamat_sumber = $_FILES['file_excel']['tmp_name'];

    move_uploaded_file($file_alamat_sumber, $alamat_tujuan);
    $file_excel = PHPExcel_IOFactory::load($alamat_tujuan);

    $data_excel = $file_excel->getActiveSheet()->toArray(null,true,true,true);
    for ($i=2; $i<= count($data_excel); $i++) {
        $kode_akd = $data_excel[$i]['B'];
        $tahun = $data_excel[$i]['C'];
        $semester = $data_excel[$i]['D'];
        $is_active = $data_excel[$i]['E'];

        if (empty($kode_akd) || empty($tahun) || empty($semester) || empty($is_active)){
            continue;
        }

        $cek_kode_akd = mysqli_query($conn, "SELECT kode_akd FROM akademik WHERE kode_akd = '$kode_akd'") or die(mysqli_error($conn));
        if (mysqli_num_rows($cek_kode_akd) > 0 ) {
            continue;
        }

        $query_simpan = mysqli_query($conn, "INSERT INTO akademik VALUE ('$kode_akd','$semester','$tahun','$is_active')")or die(mysqli_error($conn));


    }

         ?>
         <script> alert("Data Berhasil Di Tambah"); 
         window.location.href="index.php" </script> <?php ;

    }

?>