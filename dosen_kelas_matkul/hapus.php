<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $kode_kelas = @$_GET['kode_kelas'];
        
        
        $hapus_mahasiswa = mysqli_query($conn, "DELETE FROM kelas 
        WHERE kode_kelas = '$kode_kelas'")or die (mysqli_error($conn));

        

        echo '<script>alert("Data Pengguna '.$kode_kelas.' Berhasil Dihapus");
        window.location.href="../admin_kelas_matkul"
        </script>';
        ?>
    </body>
</html>