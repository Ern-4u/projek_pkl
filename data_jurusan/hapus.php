<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $kode_jurusan = @$_GET['kode_jurusan'];
        
        
        $hapus_jurusan = mysqli_query($conn, "DELETE FROM jurusan 
        WHERE kode_jurusan = '$kode_jurusan'")or die (mysqli_error($conn));

        echo '<script>alert("Data Akademik '.$kode_jurusan.' Berhasil Dihapus");
        window.location.href="../data_jurusan"
        </script>';
        ?>
    </body>
</html>