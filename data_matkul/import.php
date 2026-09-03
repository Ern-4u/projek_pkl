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
        $kode_matkul = $data_excel[$i]['B'];
        $nama_matkul = $data_excel[$i]['C'];
        $jumlah_sks = $data_excel[$i]['D'];
        $jumlah_cpmk = $data_excel[$i]['E'];

        if (empty($kode_matkul) || empty($nama_matkul) ||empty($jumlah_sks) ||empty($jumlah_cpmk)) {
            continue;
        } else {
            $query_cek = mysqli_query($conn, "SELECT kode_matkul FROM matkul WHERE kode_matkul = '$kode_matkul'")or die(mysqli_error($conn));
        if (mysqli_num_rows($query_cek) == 0) {
            $query_insert = mysqli_query($conn, "INSERT INTO matkul VALUES ('$kode_matkul','$nama_matkul','$jumlah_sks','$jumlah_cpmk')")or die(mysqli_error($conn));
            echo '<script>alert("Data Matkul Berhasil Diimport");
        window.location.href="../data_matkul"
        </script>';
        } else {
            echo '<script>alert("Data gagal di import!!!! Terdapat data Double");
            window.location.href="../data_matkul"
            </script>';
        }
        }  
    }


}

?>