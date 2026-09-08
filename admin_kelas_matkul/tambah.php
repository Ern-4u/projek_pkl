<?php 
require_once('../database/config.php');
?>
<html>
<head>
</head>
<body>
<?php
if (isset($_POST['btn_tambah'])) {
    $kode_kelas = trim(mysqli_real_escape_string($conn, $_POST['kode_kelas']));
    $nama_kelas = trim(mysqli_real_escape_string($conn, $_POST['nama_kelas']));
    $kode_akd = trim(mysqli_real_escape_string($conn, $_POST['kode_akd']));
    $kode_jurusan = trim(mysqli_real_escape_string($conn, $_POST['kode_jurusan']));
    $nik = trim(mysqli_real_escape_string($conn, $_POST['nik']));
    $kode_matkul = trim(mysqli_real_escape_string($conn, $_POST['kode_matkul']));
    $presentase_nilai = trim(mysqli_real_escape_string($conn, $_POST['presentase_nilai']));


    $cek_kode_kelas = mysqli_query($conn, "SELECT kode_kelas FROM kelas WHERE kode_kelas = '$kode_kelas'") or die (mysqli_error($conn));
    
    if (mysqli_num_rows($cek_kode_kelas) > 0) {
        // Jika kode_kelas sudah ada, tolak!
        echo '<script> alert("Kode Kelas Sudah Ada! Input yang lain");
        window.location.href="../admin_kelas_matkul" </script>';

    } else {
        
        
        $cek_data_ganda = mysqli_query($conn, "SELECT * FROM kelas WHERE 
            kode_akd = '$kode_akd' AND 
            kode_jurusan = '$kode_jurusan' AND 
            nik = '$nik' AND 
            kode_matkul = '$kode_matkul'
        ") or die (mysqli_error($conn));

        if (mysqli_num_rows($cek_data_ganda) > 0) {
            // Jika persis data tersebut sudah ada, tolak!
            echo '<script> alert("Data kelas ini sudah ada (meski kode berbeda), Input yang lain");
            window.location.href="../admin_kelas_matkul" </script>';

        } else {
            
            $query_simpan = mysqli_query($conn, "INSERT INTO kelas 
            (kode_kelas, nama_kelas, kode_akd, kode_jurusan, nik, kode_matkul, presentase_nilai) 
            VALUES 
            ('$kode_kelas', '$nama_kelas', '$kode_akd', '$kode_jurusan', '$nik', '$kode_matkul', '$presentase_nilai')
            ") or die (mysqli_error($conn)) ;

             if ($query_simpan) {
                    echo '<script> alert("Data Berhasil Di Edit"); 
                    window.location.href="../admin_kelas_matkul" </script>';
                } else {
                    echo '<script> alert("Data GAGAL Di Edit !!!!!"); 
                    window.location.href="../admin_kelas_matkul" </script>';
                }
        }
    }
}
?>
</body>
</html>