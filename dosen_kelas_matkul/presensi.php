<?php 
require_once '../database/config.php';
$authority = @$_SESSION['peran'];

if ($authority != 'D') {
  echo '<script> alert("Anda Tidak boleh masuk ke halaman ini!!!!");
  window.location.href="../logout.php" </script>';
}

else {


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include '../css.php'; 
  $hal = "kelas_matkul";
  require_once '../database/config.php';

  ?>

  
</head>
<!--
`body` tag options:

  Apply one or more of the following classes to to the body tag
  to get the desired effect

  * sidebar-collapse
  * sidebar-mini
-->
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <?php
          $nama = $_SESSION['nama'];
          echo $nama;
          ?>
          <i class="far fa-user"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-user mr-2"></i> Profile
          </a>
          <a href="../logout.php" class="dropdown-item">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="../assets/AdminLTE/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light"><b>SISTEM MANAJEMEN</b>
      </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../assets/AdminLTE/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Dashboard <b>Admin</b>
          </a>
        </div>
      </div>


      <!-- Sidebar Menu -->
      <?php include '../sidebar_dosen.php'; ?>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">

      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="card card-primary">
                <div class="card-header">
                    <?php $kode_kelas = @$_GET['kode_kelas'];
                    $id_pertemuan = @$_GET['id'];
                    $query_kelas = mysqli_query($conn, "SELECT kelas.*,akademik.tahun, akademik.semester,dosen.nama,dosen.kelamin,dosen.foto, jurusan.nama_jurusan, matkul.nama_matkul
                      FROM kelas 
                      LEFT JOIN akademik ON kelas.kode_akd = akademik.kode_akd
                      LEFT JOIN dosen ON kelas.nik = dosen.nik
                      LEFT JOIN jurusan ON kelas.kode_jurusan = jurusan.kode_jurusan
                      LEFT JOIN matkul ON kelas.kode_matkul = matkul.kode_matkul
                      where kelas.kode_kelas = '$kode_kelas'
                      ") or die(mysqli_error($conn));
                    $data_kelas = mysqli_fetch_array($query_kelas);

                    $detail_presensi = mysqli_query($conn, "SELECT presensi.*  ,mahasiswa.nama, pertemuan.status
                                FROM presensi
                                LEFT JOIN mahasiswa ON presensi.nim = mahasiswa.nim
                                LEFT JOIN pertemuan ON presensi.id_pertemuan = pertemuan.id_pertemuan
                                WHERE presensi.id_pertemuan ='$id_pertemuan' 
                                ") or die(mysqli_error($conn));

                    $detail_pertemuan = mysqli_query($conn, "SELECT * FROM pertemuan WHERE id_pertemuan='$id_pertemuan'")or die(mysqli_error($conn));

                    
                    ?>
                    <h3 class="card-title">Kelas Mata Kuliah <?= $kode_kelas ?></h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 mb-3 text-center">            
                                <?php
                                if ($data_kelas['foto'] == '') {    
                                    if ($data_kelas['kelamin'] == 'L') { ?>
                                        <img src='../assets/foto_dosen/dosen_cowo.png' alt="foto_dosen" class="img-fluid w-100" >   
                                <?php    } else { ?> 
                                        <img src='../assets/foto_dosen/dosen_cewe.jpg' alt="foto_dosen" class='img-fluid w-175' >
                                <?php    }
                                } else { ?>
                                        <img src="../assets/foto_mahasiswa/<?=$data_kelas['foto'] ?>" alt="foto_dosen" class="img-fluid w-175" >
                                <?php }
                                 $dt_status = mysqli_fetch_array($detail_pertemuan);
                                    if ($dt_status) { 
                                        if ($dt_status['status'] == 0) { ?> 
                                            <a href="edit_status_pertemuan.php?id=<?= $dt_status['id_pertemuan'] ?>&aksi=0&kode_kelas=<?= $dt_status['kode_kelas'] ?>" class="btn btn-danger w-100" onclick="return confirm('Apakah Yakin Anda mengaktifkan Kelas ini?')">Kelas Non-Aktif</a>
                                        <?php } else { ?>
                                            <a href="edit_status_pertemuan.php?id=<?= $dt_status['id_pertemuan'] ?>&aksi=1&kode_kelas=<?= $dt_status['kode_kelas'] ?>" class="btn btn-success w-100" onclick="return confirm('Apakah Yakin Anda non-aktifkan Kelas ini?')">Kelas Aktif</a>
                                        <?php }
                                    } else {

                                        echo "<button class='btn btn-secondary w-100' disabled>Data Pertemuan Tidak Ditemukan</button>";
                                    }
                                    ?>
                              
                        </div>
                        <div class="col-lg-6 mb-3">
                          <table class="table table-sm table-borderless">
                            <tr>
                              <td>Kode Kelas</td>
                              <td width="5%">:</td>
                              <td><?= $data_kelas['kode_kelas'] ?></td>
                            </tr>
                            <tr>
                              <td>Nama Kelas</td>
                              <td width="5%">:</td>
                              <td><?= $data_kelas['nama_kelas'] ?></td>
                            </tr>
                            <tr>
                              <td>Periode Akademik</td>
                              <td width="5%">:</td>
                              <td><?= $data_kelas['tahun'] ?> - <?= ($data_kelas['semester'] == 'GL') ? 'Ganjil' : 'Genap' ?></td>
                            </tr>
                            <tr>
                              <td>Dosen Pengampu</td>
                              <td width="5%">:</td>
                              <td><?= $data_kelas['nama'] ?></td>
                            </tr>
                            <tr>
                              <td>Mata Kuliah</td>
                              <td width="5%">:</td>
                              <td><?= $data_kelas['nama_matkul'] ?></td>
                            </tr>
                            <tr>
                              <td>Jurusan</td>
                              <td width="5%">:</td>
                              <td><?= $data_kelas['nama_jurusan'] ?></td>
                            </tr>
                          </table>
                        </div>
                        <div class="col-lg-3 mb-3 text-center">
                          <?php
                          include('../assets/phpqrcode/qrlib.php');
                          
                          $isi_qr =$id_pertemuan;
                          $fileName = 'QR-presensi-'.$id_pertemuan.'-'.round(microtime(true)).'png';
                          
                          $alamat_tujuan = 'qr/';
                          $alamat_qr = $alamat_tujuan.$fileName;
                          // generating
                              QRcode::png($isi_qr, $alamat_qr);
                          
                          // displaying
                            ?>
                          <img src="<?= $alamat_qr ?>" alt="qr_presensi" class="img-fluid mb-2" style="width: 250px;">
                          <!-- Display the countdown timer in an element -->
                          <?php
                                mysqli_data_seek($detail_pertemuan, 0);
                                $dta_status = mysqli_fetch_array($detail_pertemuan);
                                $dta_status = $dta_status['status'];

                                ?>

                                <!-- Tampilan HTML -->
                                <p class="">Status Kelas Saat Ini: <span id="status_text"><?= ($dta_status == 0) ? 'Non-Aktif' : 'Aktif' ?></span></p>

                                <?php if($dta_status == '1') { 
                                  $waktu_selesai_js = date('Y-m-d H:i:s', strtotime('+10 minute'))
                                  ?>
                                    <p>Waktu Tersisa: <span id="demo">Menghitung...</span></p>

                                    <script>
                                    // Ambil waktu selesai dari database via PHP
                                    var countDownDate = new Date("<?= $waktu_selesai_js ?>").getTime();

                                    var x = setInterval(function() {
                                        var now = new Date().getTime();
                                        var distance = countDownDate - now;

                                        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                        document.getElementById("demo").innerHTML = hours + "h " + minutes + "m " + seconds + "s ";

                                        // JIKA WAKTU HABIS
                                        if (distance < 0) {
                                            clearInterval(x);
                                            document.getElementById("demo").innerHTML = "EXPIRED";
                                            document.getElementById("status_text").innerHTML = "Non-Aktif"; // Ubah teks di layar
                                            
                                            // Panggil file PHP di background untuk update database otomatis
                                            fetch("update_status_otomatis.php?id=<?= $id_pertemuan ?>")
                                                .then(response => console.log("Status berhasil diupdate ke Non-Aktif di database"));
                                        }
                                    }, 1000);
                                    </script>
                                <?php } ?>
                        </div>
                    </div>
                    <div class="row">
                      <div class="col-lg-12">
                      <div class="card">
                        <div class="card-header">
                          <h3 class="card-title">
                            Data Presensi mahasiswa
                          </h3>
                        </div>
                        <div class="card-body">
                              <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                  <th width="5%">No</th>
                                  <th>Nama Mahasiswa</th>
                                  <th class="text-center">Status Kehadiran</th>
                                  <th class="text-center">Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                  <?php
                                
                                
                                $no = 1; 
                                while ($m =mysqli_fetch_array($detail_presensi)) { ?>
                                  <tr>
                                    <td><?=  $no++ ; ?></td>
                                    <td><?= $m['nama'] ?> - <?= $m['nim']; ?> </td>
                                    <td class="text-center" ><?php if ($m['status_kehadiran'] == 'A') {
                                      echo '<span class="badge badge-danger">Alpha</span>';
                                    }  elseif ($m['status_kehadiran']== 'I'){
                                      echo '<span class="badge badge-primary">Izin</span>';
                                    } elseif ($m['status_kehadiran']== 'S')  {
                                      echo '<span class="badge badge-warning">Sakit</span>';
                                    } elseif ($m['status_kehadiran']=='H') {
                                      echo '<span class="badge badge-success">Hadir</span>';
                                    } else {
                                      echo 'tidak ada kehadiran';
                                    }
                                    
                                    ?></td>
                                    <td class="text-center">
                                      <button class="btn btn-warning btn-xs" type="button"
                                              data-toggle="modal"
                                              data-target="#modal-status"
                                              data-id_presensi="<?= $m['id_presensi'] ?>"
                                              data-status="<?= $m['status_kehadiran'] ?>">
                                        Edit Kehadiran
                                      </button>    
                                    </td>
                                  </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                        </div>
                      </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- modal Status -->
      <div class="modal fade" id="modal-status">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Kehadiran Mahasiswa</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="id_presensi" id="">
                <div class="form-group">
                    <label for="status">Status Pertemuan</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">-- Masukan Status Kehadiran --</option>
                        <option value="A">Alpha</option>
                        <option value="I">Izin</option>
                        <option value="S">Sakit</option>
                        <option value="H">Hadir</option>
                    </select>
                </div>
                
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_status" class="btn btn-primary">Simpan</button>
              </div>
              </form>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal Edit -->

      <?php 
      if (isset($_POST['btn_status'])) {
            $id_presensi = trim(mysqli_real_escape_string($conn, $_POST['id_presensi']));
            $status = trim(mysqli_real_escape_string($conn, $_POST['status']));

            $query = "UPDATE presensi SET status_kehadiran='$status'  WHERE id_presensi='$id_presensi'";
            $result = mysqli_query($conn, $query);
            if ($result) {
              echo '<script> alert("Status Berhasil Di Edit"); 
              window.location.href="presensi.php?id='.$id_pertemuan.'&kode_kelas='.$kode_kelas.'" </script>';
            } else {
              echo '<script> alert("Status GAGAL Di Edit !!!!!"); 
              window.location.href="presensi.php?id='.$id_pertemuan.'&kode_kelas='.$kode_kelas.'" </script>';
            }
      }

      ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <?php include '../footer.php'; ?>
</div>
<!-- ./wrapper -->



<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<?php include '../script.php'; ?>

</body>

<script type="text/javascript">
   $('#modal-status').on('show.bs.modal', function(e) {

   var id_presensi = $(e.relatedTarget).data('id_presensi');
   var status = $(e.relatedTarget).data('status');
   
   $(e.currentTarget).find('input[name="id_presensi"]').val(id_presensi);
   $(e.currentTarget).find('select[name="status"]').val(status);
 
   });
 
</script>


</html>
<?php
}
?>