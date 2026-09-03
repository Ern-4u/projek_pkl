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
        
        $kode_kelas   = mysqli_real_escape_string($conn, trim($data_excel[$i]['B']));
        $nama_kelas   = mysqli_real_escape_string($conn, trim($data_excel[$i]['C']));
        $kode_akd     = mysqli_real_escape_string($conn, trim($data_excel[$i]['D']));
        $kode_matkul  = mysqli_real_escape_string($conn, trim($data_excel[$i]['E']));
        $nik          = mysqli_real_escape_string($conn, trim($data_excel[$i]['F']));
        $kode_jurusan = mysqli_real_escape_string($conn, trim($data_excel[$i]['G']));
        
        
        if (empty($kode_kelas) || empty($nama_kelas) || empty($kode_akd) || empty($kode_matkul) || empty($nik) || empty($kode_jurusan)) {
            continue;
        } 
        
        
        $query_cek_kelas    = mysqli_query($conn, "SELECT kode_kelas FROM kelas WHERE kode_kelas = '$kode_kelas'");
        $query_cek_akademik = mysqli_query($conn, "SELECT kode_akd FROM akademik WHERE kode_akd = '$kode_akd'");
        $query_cek_matkul   = mysqli_query($conn, "SELECT kode_matkul FROM matkul WHERE kode_matkul = '$kode_matkul'");
        $query_cek_dosen    = mysqli_query($conn, "SELECT nik FROM dosen WHERE nik = '$nik'");
        $query_cek_jurusan  = mysqli_query($conn, "SELECT kode_jurusan FROM jurusan WHERE kode_jurusan = '$kode_jurusan'");
        
        
        if (mysqli_num_rows($query_cek_kelas) > 0 || 
            mysqli_num_rows($query_cek_akademik) == 0 || 
            mysqli_num_rows($query_cek_matkul) == 0 ||
            mysqli_num_rows($query_cek_dosen) == 0 || 
            mysqli_num_rows($query_cek_jurusan) == 0 ) {
            
            continue; 
            
        } else { 
            
            mysqli_query($conn, "INSERT INTO kelas (kode_kelas, nama_kelas, kode_akd, kode_matkul, nik, kode_jurusan ) 
            VALUES ('$kode_kelas','$nama_kelas', '$kode_akd', '$kode_matkul', '$nik', '$kode_jurusan')");
        }  
    }
    ?>
    <script> 
        alert("Proses Import Selesai"); 
        window.location.href="../admin_kelas_matkul"; 
    </script> 
    <?php 
}
?>