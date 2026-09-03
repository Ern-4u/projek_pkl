<?php 
require_once '../database/config.php';
$authority = @$_SESSION['peran'];

if ($authority != 'A') {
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
      <?php include '../sidebar_admin.php'; ?>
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
                    $query_kelas = mysqli_query($conn, "SELECT kelas.*,akademik.tahun, akademik.semester,dosen.nama,dosen.kelamin,dosen.foto, jurusan.nama_jurusan, matkul.nama_matkul
                      FROM kelas 
                      LEFT JOIN akademik ON kelas.kode_akd = akademik.kode_akd
                      LEFT JOIN dosen ON kelas.nik = dosen.nik
                      LEFT JOIN jurusan ON kelas.kode_jurusan = jurusan.kode_jurusan
                      LEFT JOIN matkul ON kelas.kode_matkul = matkul.kode_matkul
                      where kelas.kode_kelas = '$kode_kelas'
                      ") or die(mysqli_error($conn));
                    $data_kelas = mysqli_fetch_array($query_kelas);
                    ?>
                    <h3 class="card-title">Kelas Mata Kuliah <?= $kode_kelas ?></h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 mb-3">            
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
                        <div class="col-lg-3 mb-3">
                          <?php
                          include('../assets/phpqrcode/qrlib.php');
                          
                          $isi_qr =$kode_kelas;
                          $fileName = 'QR-presensi-'.$kode_kelas.'-'.round(microtime(true)).'png';
                          
                          $alamat_tujuan = 'qr/';
                          $alamat_qr = $alamat_tujuan.$fileName;
                          // generating
                              QRcode::png($isi_qr, $alamat_qr);
                          
                          // displaying
                            ?>
                            <img src="<?= $alamat_qr ?>" alt="qr_presensi" class="img-fluid mb-2" style="width: 250px;">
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
                                  <th>Kode Kelas</th>
                                  <th>Nama Kelas</th>
                                  <th>Mahasiswa</th>
                                  <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                  <?php
                                
                                $detail_kelas = mysqli_query($conn, "SELECT detail_kelas.* , kelas.nama_kelas ,mahasiswa.nama
                                FROM detail_kelas
                                LEFT JOIN kelas ON detail_kelas.kode_kelas = kelas.kode_kelas
                                LEFT JOIN mahasiswa ON detail_kelas.nim = mahasiswa.nim
                                WHERE detail_kelas.kode_kelas ='$kode_kelas' 
                                ") or die(mysqli_error($conn));
                                $no = 1; 
                                while ($m =mysqli_fetch_array($detail_kelas)) { ?>
                                  <tr>
                                    <td><?=  $no++ ; ?></td>
                                    <td><?= $m['kode_kelas']; ?></td>
                                    <td><?= $m['nama_kelas']; ?></td>
                                    <td><?= $m['nama'] ?> - <?= $m['nim'] ?> </td>
                                    <td>
                                    <a type="button" class="btn btn-danger btn-xs" href="hapus.php?id=<?= $m['id']?>&kode_kelas=<?= $m['kode_kelas'] ?>"><i class="fas fa-trash"></i></a>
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
</html>
<?php
}
?>