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
        <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <form action="" method="post">
                <div class="row">
                    <div class="col-3">
                        <?php 
                        $panggil_periode_akademik = mysqli_query($conn, "SELECT * FROM akademik" )or die($conn);
                        ?>
                        <div class="form-group">                    
                            <select class="form-control" name="kode_akd" id="">
                              <option value="">-- Masukan Periode Akademik --</option>
                                <?php 
                                while ($data_periode = mysqli_fetch_array($panggil_periode_akademik)){
                                    $kode_akd = $data_periode['kode_akd'];
                                    $semester = $data_periode['semester'];
                                    $tahun = $data_periode['tahun'];?>
                                <option value="<?= $kode_akd; ?>"><?= $tahun?> - <?= ($semester == 'GL')? 'Ganjil' : 'Genap'?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-2.5">
                        <button type="submit" name="btn_cari" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan Data</button>
                    </div>
                </div>
            </form>
            <?php 
            if (isset($_POST['btn_cari'])){
            $kode_akd = trim(mysqli_real_escape_string($conn, $_POST['kode_akd']));
            $id_dosen = @$_SESSION['username'];

            $query_kelas = mysqli_query($conn, "SELECT kelas.*,akademik.tahun, akademik.semester,dosen.nama, jurusan.nama_jurusan, matkul.nama_matkul
            FROM kelas 
            LEFT JOIN akademik ON kelas.kode_akd = akademik.kode_akd
            LEFT JOIN dosen ON kelas.nik = dosen.nik
            LEFT JOIN jurusan ON kelas.kode_jurusan = jurusan.kode_jurusan
            LEFT JOIN matkul ON kelas.kode_matkul = matkul.kode_matkul
            where kelas.kode_akd = '$kode_akd' AND kelas.nik ='$id_dosen'
            ") or die(mysqli_error($conn));

            ?>


              <div class="card card-primary">
                <div class="card-header">
                  <h3 class="card-tittle">
                    Data Kelas
                  </h3>
                </div>
                <div class="card-body">
                 <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Kode Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Akademik</th>
                    <th>Dosen</th>
                    <th>Jurusan</th>
                    <th>Mata Kuliah</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                  $no = 1; 
                  while ($m =mysqli_fetch_array($query_kelas)) : ?>
                    <tr>
                      <td><?=  $no++ ; ?></td>
                      <td><?= $m['kode_kelas']; ?></td>
                      <td><?= $m['nama_kelas']; ?></td>
                      <td><?= $m['tahun'] ?> - <?= $m['semester'] ?> </td>
                      <td><?= $m['nama'] ?> </td>
                      <td><?= $m['nama_jurusan'] ?></td>
                      <td><?= $m['nama_matkul'] ?></td>
                      <td>
                      <a type="button" class="btn btn-success btn-xs" href="../dosen_detail_kelas_matkul/?kode_kelas=<?= $m['kode_kelas']?>"><i class="fas fa-eye"></i></a>
                      <a type="button" class="btn btn-warning btn-xs" href="pertemuan.php?kode_kelas=<?= $m['kode_kelas']?>"><i class="fas fa-eye"></i></a>
                      </td>
                    </tr>
                     <?php endwhile; ?>
                  </tbody>
                </table>
                </div>
              </div>
            <?php 
            } 
            ?>
        </div>
      <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
        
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