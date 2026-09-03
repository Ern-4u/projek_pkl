<?php 
require_once('../database/config.php');
?>
<html>
<head>
</head>
<body>
<?php
if (isset($_POST['btn_tambah_mahasiswa'])) {
    $nim = trim(mysqli_real_escape_string($conn, $_POST['nim']));
    $nama = trim(mysqli_real_escape_string($conn, $_POST['nama']));
    $kontak = trim(mysqli_real_escape_string($conn, $_POST['kontak']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $kelamin = trim(mysqli_real_escape_string($conn, $_POST['kelamin']));

    $pin_default_mhs = 2222;
    $peran_default = 'M';
    $sandi = sha1($nim);
    
    $max_nim = 10; 
    $max_kontak = 13;

    $panjang_nim = strlen($nim);
    $panjang_kontak =strlen($kontak);



    if ($panjang_nim >= $max_nim) {
        echo '<script> alert("NIM Tidak boleh lebih dari 10 digit! Input yang lain");
        window.location.href="../data_mahasiswa" </script>';
        exit();
    } elseif ($panjang_kontak >= $max_kontak) {
        echo '<script> alert("Kontak Tidak boleh lebih dari 13 digit! Input yang lain");
        window.location.href="../data_mahasiswa" </script>';
        exit();
    }
    else {

        $cek_nim = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim = '$nim' ") 
        or die (mysqli_error($conn));
        $rv = mysqli_num_rows($cek_nim);

        $cek_username = mysqli_query($conn, "SELECT username FROM users WHERE username = '$nim'") or die(mysqli_error($conn));
        $rv_username = mysqli_num_rows($cek_username);

        if ($rv > 0 || $rv_username > 0 ) {
            echo '<script> alert("NIM Sudah Terdaftar! Input yang lain");
            window.location.href="../data_mahasiswa" </script>';

        } else {
            $query_simpan = mysqli_query($conn, "INSERT INTO mahasiswa 
            (nim,
            nama,
            kontak,
            email,
            kelamin) 
            VALUES 
            ('$nim', 
            '$nama',
            '$kontak',
            '$email',
            '$kelamin')
            ") or die (mysqli_error($conn)) ;

            $query_simpan_user = mysqli_query($conn, "INSERT INTO users 
            (username,
            sandi,
            peran,
            pin,
            nama) 
            VALUES 
            ('$nim', 
            '$sandi',
            '$peran_default',
            '$pin_default_mhs',
            '$nama')
            ") or die (mysqli_error($conn)) ;

            echo '<script> alert("Data Berhasil Disimpan"); 
            window.location.href="../data_mahasiswa" </script>';
        }
    }
}



?>
</body>
</html>