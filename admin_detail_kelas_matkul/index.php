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
  $kode_kelas = @$_GET['kode_kelas'];
  $query_kelas = mysqli_query($conn, "SELECT kelas.*,akademik.tahun, akademik.semester,dosen.nama, jurusan.nama_jurusan, matkul.nama_matkul
            FROM kelas 
            LEFT JOIN akademik ON kelas.kode_akd = akademik.kode_akd
            LEFT JOIN dosen ON kelas.nik = dosen.nik
            LEFT JOIN jurusan ON kelas.kode_jurusan = jurusan.kode_jurusan
            LEFT JOIN matkul ON kelas.kode_matkul = matkul.kode_matkul
            where kelas.kode_kelas = '$kode_kelas'
            ") or die(mysqli_error($conn));
  $dt = mysqli_fetch_array($query_kelas)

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

      <div class="card">
        <div class="card-header ">
          <h3 class="card-title"><b>INFORMASI KELAS</b></h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6">
              <table class="table">
                <tr>
                  <td>Kode Kelas</td>
                  <td width="5%">:</td>
                  <td><?= $dt['kode_kelas'] ?></td>
                </tr>
                <tr>
                  <td>Nama Kelas</td>
                  <td width="5%">:</td>
                  <td><?= $dt['nama_kelas'] ?></td>
                </tr>
                <tr>
                  <td>Periode Akademik</td>
                  <td width="5%">:</td>
                  <td><?= $dt['tahun'] ?> - <?= ($dt['semester'] == 'GL') ? 'Ganjil' : 'Genap' ?></td>
                </tr>
              </table>
            </div>
            <div class="col-lg-6">
              <table class="table">
                <tr>
                  <td>Dosen Pengampu</td>
                  <td width="5%">:</td>
                  <td><?= $dt['nama'] ?></td>
                </tr>
                <tr>
                  <td>Mata Kuliah</td>
                  <td width="5%">:</td>
                  <td><?= $dt['nama_matkul'] ?></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              Data Detail Kelas Matakuliah
            </h3>
          </div>
          <div class="card-body">
            <button class="btn btn-primary mb-3"  data-toggle="modal" data-target="#modal-tambah"><i class="fas fa-plus"></i>Tambah Mahasiswa</button>
            <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#modal-import">
                  <i class="bi bi-file-earmark-excel-fill"></i>
                  Import Data
                </button>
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
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

            <?php 
            $query_mhs = mysqli_query($conn, "SELECT * FROM mahasiswa")or die(mysqli_error($conn));
            
            ?>

  <!-- modal Tambah -->
      <div class="modal fade" id="modal-tambah">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Detail Kelas</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="tambah.php" method="post">
                <div class="form-group">
                    <input type="text" name="kode_kelas" value="<?= $kode_kelas ?>" class="form-control" id="kode_kelas" placeholder="Masukan Nama Kelas" hidden required>
                </div>
                <div class="form-group">
                  <label for="">Mahasiswa</label>
                  <select name="nim" id="nim" class="form-control">
                    <option value="">--Masukan Mahasiswa--</option>
                    <?php 
                   while ($dm = mysqli_fetch_array($query_mhs)){ ?>
                   <option value="<?= $dm['nim']?>"><?= $dm['nama']?> </option>
                    <?php }?>
                    </select>
                </div>
                
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_tambah" class="btn btn-primary">Simpan</button>
              </div>
              </form>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal Tambah -->

      <!-- modal Import -->
      <div class="modal fade" id="modal-import">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Import Data Detail Kelas</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="import.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                  <a href="template/import_data_kelas.xls" class="btn btn-warning "> Download Template</a>
                </div>
                <div class="form-group">
                    <input type="text" name="kode_kelas" value="<?= $kode_kelas ?>" class="form-control" id="kode_kelas" placeholder="Masukan Nama Kelas" hidden required>
                </div>
                <div class="form-group">
                    <label for="file_excel">Upload File Template</label>
                    <input type="file" accept=".xls" name="file_excel" class="form-control" id="file_excel" placeholder="Upload File Excel" required>
                </div>
                
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_import" class="btn btn-primary">Simpan</button>
              </div>
              </form>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal Import -->

      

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