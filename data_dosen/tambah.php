<?php 
require_once('../database/config.php');
?>
<html>
<head>
</head>
<body>
<?php
if (isset($_POST['btn_tambah_dosen'])) {
    $nik = trim(mysqli_real_escape_string($conn, $_POST['nik']));
    $nama = trim(mysqli_real_escape_string($conn, $_POST['nama']));
    $kontak = trim(mysqli_real_escape_string($conn, $_POST['kontak']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $kelamin = trim(mysqli_real_escape_string($conn, $_POST['kelamin']));

    $pin_default_dosen = 3333;
    $peran_default = 'D';
    $sandi = sha1($nik);
    
    $max_nik = 10; 
    $max_kontak = 13;

    $panjang_nik = strlen($nik);
    $panjang_kontak = strlen($kontak);


    if ( $panjang_nik > $max_nik) {
        echo '<script> alert("NIK Tidak boleh lebih dari 10 digit! Input yang lain");
        window.location.href="../data_dosen" </script>';
        exit();
    } elseif ($panjang_kontak > $max_kontak){
        echo '<script> alert("Kontak Tidak boleh lebih dari 13 digit! Input yang lain");
        window.location.href="../data_dosen" </script>';
        exit();
    } 
    else {

        $cek_nik = mysqli_query($conn, "SELECT nik FROM dosen WHERE nik = '$nik' ") 
        or die (mysqli_error($conn));
        $rv = mysqli_num_rows($cek_nik);

        $cek_username = mysqli_query($conn, "SELECT username FROM users WHERE username = '$nik'") or die(mysqli_error($conn));
        $rv_username = mysqli_num_rows($cek_username);


        if ($rv > 0 || $rv_username > 0) {
            echo '<script> alert("NIK Sudah Terdaftar! Input yang lain");
            window.location.href="../data_dosen" </script>';

        } else {
            $query_simpan = mysqli_query($conn, "INSERT INTO dosen 
            (nik,
            nama,
            kontak,
            email,
            kelamin) 
            VALUES 
            ('$nik', 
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
            ('$nik', 
            '$sandi',
            '$peran_default',
            '$pin_default_dosen',
            '$nama')
            ") or die (mysqli_error($conn)) ;

            echo '<script> alert("Data Berhasil Disimpan"); 
            window.location.href="../data_dosen" </script>';
        }
    }
}



?>
</body>
</html>