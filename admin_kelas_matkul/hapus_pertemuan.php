<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $id = @$_GET['id'];
        $kode_kelas =@$_GET['kode_kelas'];
        
        
        $hapus_mahasiswa = mysqli_query($conn, "DELETE FROM pertemuan 
        WHERE id_pertemuan = '$id'")or die (mysqli_error($conn));

        

        echo '<script>alert("Data Pertemuan Berhasil Dihapus");
        window.location.href="pertemuan.php?kode_kelas='.$kode_kelas.'"
        </script>';
        ?>
    </body>
</html>