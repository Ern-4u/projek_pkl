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
    $nim = trim(mysqli_real_escape_string($conn, $_POST['nim']));
    


            
        $query_simpan = mysqli_query($conn, "INSERT INTO detail_kelas 
        ( kode_kelas, nim) 
        VALUES 
        ('$kode_kelas', '$nim')
        ") or die (mysqli_error($conn)) ;

            if ($query_simpan) { ?>
                <script> alert("Data Berhasil Di Tambah"); 
                window.location.href="../admin_detail_kelas_matkul/?kode_kelas=<?= $kode_kelas ?>" </script> <?php ;
            } else {
                ?> <script> alert("Data GAGAL Di Ditambah !!!!!"); 
                window.location.href="../admin_detail_kelas_matkul/?kode_kelas=<?= $kode_kelas  ?>" </script> <?php ;
            }
}
?>
</body>
</html>