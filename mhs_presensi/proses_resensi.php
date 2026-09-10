<?php
require_once '../database/config.php';


if (isset($_GET['id'])) {
    $id_pertemuan = @$_GET['id'];
    $nim = $_SESSION['username'];

    $query_ambil_status_pertemuan = mysqli_query($conn, "SELECT status FROM pertemuan WHERE id_pertemuan= '$id_pertemuan'")or die(mysqli_error($conn));
    $status_pertemuan = mysqli_fetch_array($query_ambil_status_pertemuan);

    if ($status_pertemuan['status'] == '0') {
        echo '<script> alert("Presensi Tidak Aktif");
        window.location.href="../mhs_presensi"</script>';
    } else {
        $query_status_kehadiran = mysqli_query($conn, "SELECT status_kehadiran FROM presensi WHERE id_pertemuan = '$id_pertemuan' AND nim='$nim'") or die(mysqli_error($conn));
        $data_status_kehadiran = mysqli_fetch_array($query_status_kehadiran);
        $data_kehadiran = $data_status_kehadiran['status_kehadiran'];
        if ($data_kehadiran == 'H') {
             echo '<script> alert("Anda Sudah Melakukan Presensi");
            window.location.href="../mhs_presensi"</script>';
        } else {
            $update_kehadiran = mysqli_query($conn,"UPDATE presensi SET status_kehadiran= 'H' WHERE id_pertemuan = '$id_pertemuan' AND nim ='$nim' ")or die(mysqli_error($conn));
            echo '<script> alert("Berhasil Melakukan Presensi");
            window.location.href="../mhs_presensi"</script>';
        }
    }

}
?>