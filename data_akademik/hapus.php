<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $kode_akd = @$_GET['kode_akd'];
        
        
        $hapus_matkul = mysqli_query($conn, "DELETE FROM akademik 
        WHERE kode_akd = '$kode_akd'")or die (mysqli_error($conn));

        echo '<script>alert("Data Akademik '.$kode_akd.' Berhasil Dihapus");
        window.location.href="../data_akademik"
        </script>';
        ?>
    </body>
</html>