<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $nim = @$_GET['nim'];
        
        
        $hapus_mahasiswa = mysqli_query($conn, "DELETE FROM mahasiswa 
        WHERE nim = '$nim'")or die (mysqli_error($conn));

        $hapus_data_pengguna = mysqli_query($conn, "DELETE FROM users WHERE username = '$nim'") or die(mysqli_error($conn));

        echo '<script>alert("Data Pengguna '.$nim.' Berhasil Dihapus");
        window.location.href="../data_mahasiswa"
        </script>';
        ?>
    </body>
</html>