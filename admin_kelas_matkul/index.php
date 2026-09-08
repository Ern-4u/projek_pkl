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
                    <div class="col-6">
                      <button type="button"  data-toggle="modal" data-target="#modal-tambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kelas</button>
                      <button type="button"  data-toggle="modal" data-target="#modal-import" class="btn btn-primary"><i class="fas fa-file-excel"></i> Import Kelas</button>
                    </div>
                </div>
            </form>
            <?php 
            if (isset($_POST['btn_cari'])){
            $kode_akd = trim(mysqli_real_escape_string($conn, $_POST['kode_akd']));

            $query_kelas = mysqli_query($conn, "SELECT kelas.*,akademik.tahun, akademik.semester,dosen.nama, jurusan.nama_jurusan, matkul.nama_matkul
            FROM kelas 
            LEFT JOIN akademik ON kelas.kode_akd = akademik.kode_akd
            LEFT JOIN dosen ON kelas.nik = dosen.nik
            LEFT JOIN jurusan ON kelas.kode_jurusan = jurusan.kode_jurusan
            LEFT JOIN matkul ON kelas.kode_matkul = matkul.kode_matkul
            where kelas.kode_akd = '$kode_akd'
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
                      <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modal-edit"  
                      data-kode_kelas="<?= $m['kode_kelas'] ?>"
                      data-nama_kelas="<?= $m['nama_kelas'] ?>"
                      data-kode_akd="<?= $m['kode_akd'] ?>"
                      data-nik="<?= $m['nik'] ?>"
                      data-kode_jurusan="<?= $m['kode_jurusan'] ?>"
                      data-kode_matkul="<?= $m['kode_matkul'] ?>"
                      data-presentase_nilai="<?= $m['presentase_nilai'] ?>"
                      ><i class="fas fa-edit"></i></button>
                      <a type="button" class="btn btn-danger btn-xs" href="hapus.php?kode_kelas=<?= $m['kode_kelas']?>"><i class="fas fa-trash"></i></a>
                      <a type="button" class="btn btn-success btn-xs" href="../admin_detail_kelas_matkul/?kode_kelas=<?= $m['kode_kelas']?>"><i class="fas fa-eye"></i></a>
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


  <!-- modal Tambah -->
      <div class="modal fade" id="modal-tambah">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Jurusan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <?php 
            $query_jurusan = mysqli_query($conn, "SELECT * FROM jurusan")or die(mysqli_error($conn));
            $query_dosen = mysqli_query($conn, "SELECT * FROM dosen")or die(mysqli_error($conn));
            $query_matkul = mysqli_query($conn, "SELECT * FROM matkul")or die(mysqli_error($conn));
            
            ?>
            <div class="modal-body">
              <form action="tambah.php" method="post">
                <div class="form-group">
                    <label for="kode_kelas">Kode Kelas</label>
                    <input type="text" name="kode_kelas" class="form-control" id="kode_kelas" placeholder="Masukan Kode Kelas" required>
                </div>
                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="form-control" id="nama_kelas" placeholder="Masukan Nama Kelas" required>
                </div>
                <div class="form-group">
                  <label for="">Periode Akademik</label>
                  <select name="kode_akd" id="kode_akd" class="form-control">
                    <option value="">--Masukan Periode Akademik--</option>
                    <?php 
                    mysqli_data_seek($panggil_periode_akademik, 0);
                   while ($dp = mysqli_fetch_array($panggil_periode_akademik)){ ?>
                   <option value="<?= $dp['kode_akd']?>"><?= $dp['tahun']?> - <?= ($dp['semester']=='GL')? 'Ganjil' : 'Genap' ?> </option>
                    <?php }?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="">Jurusan</label>
                  <select name="kode_jurusan" id="kode_jurusan" class="form-control">
                    <option value="">--Masukan Jurusan--</option>
                    <?php 
                   while ($dj = mysqli_fetch_array($query_jurusan)){ ?>
                   <option value="<?= $dj['kode_jurusan']?>"><?= $dj['nama_jurusan']?> </option>
                    <?php }?>
                    </select>
                </div>
                <div class="form-group">
                  <label for="">Dosen</label>
                  <select name="nik" id="nik" class="form-control">
                    <option value="">--Masukan Dosen--</option>
                    <?php 
                      while ($dd = mysqli_fetch_array($query_dosen)){ ?>
                     <option value="<?= $dd['nik']?>"> <?= $dd['nama']?> </option>
                    <?php }?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="">Mata Kuliah</label>
                  <select name="kode_matkul" id="kode_matkul" class="form-control">
                    <option value="">--Masukan Mata Kuliah--</option>
                    <?php 
                   while ($dm = mysqli_fetch_array($query_matkul)){ ?>
                   <option value="<?= $dm['kode_matkul']?>"><?= $dm['nama_matkul']?> </option>
                    <?php }?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="presentase_nilai">Masukan Presentase Nilai</label>
                  <input type="number" class="form-control" name="presentase_nilai" placeholder="Masukan Presentase Nilai Kehadiran">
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

      <!-- modal Edit -->
      <div class="modal fade" id="modal-edit">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Jurusan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="edit.php" method="post">
                <div class="form-group">
                    <label for="kode_kelas">Kode Kelas</label>
                    <input type="text" name="kode_kelas" class="form-control" id="kode_kelas" placeholder="Masukan Kode Kelas" required>
                </div>
                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="form-control" id="nama_kelas" placeholder="Masukan Nama Kelas" required>
                </div>
                <div class="form-group">
                  <label for="">Periode Akademik</label>
                  <select name="kode_akd" id="kode_akd" class="form-control">
                    <option value="">--Masukan Periode Akademik--</option>
                    <?php 
                    mysqli_data_seek($panggil_periode_akademik, 0);
                   while ($dp = mysqli_fetch_array($panggil_periode_akademik)){ ?>
                   <option value="<?= $dp['kode_akd']?>"><?= $dp['tahun']?> - <?= ($dp['semester']=='GL')? 'Ganjil' : 'Genap' ?> </option>
                    <?php }?>
                  </select>
                </div>

                <div class="form-group">
                  <label for="">Jurusan</label>
                  <select name="kode_jurusan" id="kode_jurusan" class="form-control">
                    <option value="">--Masukan Jurusan--</option>
                    <?php mysqli_data_seek($query_jurusan, 0); 
                   while ($dj = mysqli_fetch_array($query_jurusan)){ ?>
                   <option value="<?= $dj['kode_jurusan']?>"><?= $dj['nama_jurusan']?> </option>
                    <?php }?>
                    </select>
                </div>
                <div class="form-group">
                  <label for="">Dosen</label>
                  <select name="nik" id="nik" class="form-control">
                    <option value="">--Masukan Dosen--</option>
                    <?php 
                     mysqli_data_seek($query_dosen, 0);
                      while ($dd = mysqli_fetch_array($query_dosen)){ ?>
                     <option value="<?= $dd['nik']?>"> <?= $dd['nama']?> </option>
                    <?php }?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="">Mata Kuliah</label>
                  <select name="kode_matkul" id="kode_matkul" class="form-control">
                    <option value="">--Masukan Mata Kuliah--</option>
                    <?php 
                    mysqli_data_seek($query_matkul, 0);
                   while ($dm = mysqli_fetch_array($query_matkul)){ ?>
                   <option value="<?= $dm['kode_matkul']?>"><?= $dm['nama_matkul']?> </option>
                    <?php }?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="presentase_nilai">Masukan Presentase Nilai</label>
                  <input type="number" class="form-control" name="presentase_nilai" placeholder="Masukan Presentase Nilai Kehadiran">
                </div>
                
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_edit" class="btn btn-primary">Simpan</button>
              </div>
              </form>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal Edit -->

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
                
                  <label for="">Download Data</label>
                  <a href="template/template_data_kelas.xls" class="btn btn-warning "> Download Template</a>
                  <a href="../data_akademik/export_excel.php" class="btn btn-warning ">Data Akademik</a>
                  <a href="../data_jurusan/export_excel.php" class="btn btn-warning "> Data Jurusan</a>
                  <a href="../data_dosen/export_excel.php" class="btn btn-warning "> Data Dosen</a>
                  <a href="../data_matkul/export.php" class="btn btn-warning "> Data Matkul</a>
              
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

<script type="text/javascript">
   $('#modal-edit').on('show.bs.modal', function(e) {

   var kode_kelas = $(e.relatedTarget).data('kode_kelas');
   var nama_kelas = $(e.relatedTarget).data('nama_kelas');
   var kode_akd = $(e.relatedTarget).data('kode_akd');
   var nik = $(e.relatedTarget).data('nik');
   var kode_matkul = $(e.relatedTarget).data('kode_matkul');
   var kode_jurusan = $(e.relatedTarget).data('kode_jurusan');
   var presentase_nilai = $(e.relatedTarget).data('presentase_nilai');

 

  $(e.currentTarget).find('input[name="kode_kelas"]').val(kode_kelas);
  $(e.currentTarget).find('input[name="nama_kelas"]').val(nama_kelas);
  $(e.currentTarget).find('select[name="kode_akd"]').val(kode_akd);
  $(e.currentTarget).find('select[name="nik"]').val(nik);
  $(e.currentTarget).find('select[name="kode_matkul"]').val(kode_matkul);
  $(e.currentTarget).find('select[name="kode_jurusan"]').val(kode_jurusan);
  $(e.currentTarget).find('input[name="presentase_nilai"]').val(presentase_nilai);
   
   });
 
</script>
</body>
</html>
<?php
}
?>