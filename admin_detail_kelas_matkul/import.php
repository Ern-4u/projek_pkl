<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);

require_once '../assets/php_excel/vendor/phpoffice/phpexcel/Classes/PHPExcel.php';
require_once '../database/config.php';

if (isset($_POST['btn_import'])) {
    $kode_kelas= trim(mysqli_escape_string($conn, $_POST['kode_kelas']));
    $file = $_FILES['file_excel']['name'];
    $ekstensi = explode('.', $file);
    $nama_file = 'file'.round(microtime(true)).'.'.end($ekstensi);

    $alamat_tujuan = 'template/'.$nama_file;
    $file_alamat_sumber = $_FILES['file_excel']['tmp_name'];

    move_uploaded_file($file_alamat_sumber, $alamat_tujuan);
    $file_excel = PHPExcel_IOFactory::load($alamat_tujuan);

    $data_excel = $file_excel->getActiveSheet()->toArray(null,true,true,true);
    for ($i=2; $i<= count($data_excel); $i++) {
        $nim = $data_excel[$i]['B'];
        

        if (empty($nim)) {
            continue;
        } else {
            $query_cek_mahasiswa = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim = '$nim'")or die(mysqli_error($conn));
            if (mysqli_num_rows($query_cek_mahasiswa) == 0 ) {
                continue;
                
                } else {
                    $query_cek_detail_kelas = mysqli_query($conn, "SELECT nim FROM detail_kelas WHERE nim = '$nim' AND kode_kelas = '$kode_kelas'")or die(mysqli_error($conn));
                    if (mysqli_num_rows($query_cek_detail_kelas) == 0){
                    $query_insert = mysqli_query($conn, "INSERT INTO detail_kelas (kode_kelas,nim) VALUES ('$kode_kelas','$nim')")or die(mysqli_error($conn));
                    } else {
                    continue;
                } }  
            }


    }

         ?>
         <script> alert("Data Berhasil Di Tambah"); 
         window.location.href="../admin_detail_kelas_matkul/?kode_kelas=<?= $kode_kelas ?>" </script> <?php ;

    }

?>