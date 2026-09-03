<html>
    <head>

    </head>
    <body>
        <?php 
        require_once '../database/config.php';
        $id = @$_GET['id'];
        $kode_kelas= @$_GET['kode_kelas'];
        
        
        $hapus_detail_kelas = mysqli_query($conn, "DELETE FROM detail_kelas 
        WHERE id = '$id'")or die (mysqli_error($conn));

        

        ?> 
        <script>alert("Data Pengguna '.$id.' Berhasil Dihapus");
        window.location.href="../admin_detail_kelas_matkul/?kode_kelas=<?= $kode_kelas ?>"
        </script> <?php ;
        ?>
    </body>
</html>