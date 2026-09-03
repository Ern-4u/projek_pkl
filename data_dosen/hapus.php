<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $nik = @$_GET['nik'];
        
        
        $hapus_data_dosen = mysqli_query($conn, "DELETE FROM dosen 
        WHERE nik = '$nik'")or die (mysqli_error($conn));

        $hapus_data_pengguna = mysqli_query($conn, "DELETE FROM users WHERE username = '$nik'") or die(mysqli_error($conn));

        echo '<script>alert("Data Pengguna '.$nik.' Berhasil Dihapus");
        window.location.href="../data_dosen"
        </script>';
        ?>
    </body>
</html>