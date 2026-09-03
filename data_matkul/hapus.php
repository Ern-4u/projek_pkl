<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $kode_matkul = @$_GET['kode_matkul'];
        
        
        $hapus_matkul = mysqli_query($conn, "DELETE FROM matkul 
        WHERE kode_matkul = '$kode_matkul'")or die (mysqli_error($conn));

        echo '<script>alert("Data Matkul '.$kode_matkul.' Berhasil Dihapus");
        window.location.href="../data_matkul"
        </script>';
        ?>
    </body>
</html>