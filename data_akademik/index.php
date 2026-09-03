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
  $hal = "data_akademik";

  $query = "SELECT * FROM akademik";
  $result = mysqli_query($conn, $query);
  $data_akademik = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

  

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
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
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
          <a href="#" class="d-block">Alexander Pierce</a>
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
              <div class="card-header">
                <h3 class="card-title">Data Akademik</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modal-tambah-akademik">
                  <i class="fas fa-plus"></i>
                  Tambah Akademik
                </button>
                <button type="button" class="btn btn-warning mb-3" data-toggle="modal" data-target="#modal-import">
                  <i class="fas fa-file-excel"></i>
                  Import Akademik
                </button>
                <a href="export_excel.php" class="btn btn-default mb-3"><i class="fas fa-file-excel"></i> Export Excel</a>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Kode Akademik</th>
                    <th>Semester</th>
                    <th>Tahun</th>
                    <th>Active</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                  $no = 1; 
                  foreach ($data_akademik as $akd) : ?>
                    <tr>
                      <td><?=  $no++ ; ?></td>
                      <td><?= $akd['kode_akd']; ?></td>
                      <td>
                        <?php 
                        $semester = $akd['semester'];
                        if ($semester == 'GL') {
                          echo 'Ganjil';
                        } else {
                          echo 'Genap';
                        }
                        ?>
                      </td>
                      <td><?= $akd['tahun']?></td>
                      <td>
                        <?php 
                        $semester = $akd['is_active'];
                        if ($semester == '1') {
                          echo 'Aktif';
                        } else {
                          echo 'Non-Aktif';
                        }
                        ?>
                      </td>
                      <td>
                        <a href="hapus.php?kode_akd=<?= $akd['kode_akd']; ?>" 
                        class="btn btn-danger btn-xs" onclick="return confirm('YAKIN LU?')"
                        ><i class="fas fa-trash"></i></a>
                        <button class="btn btn-warning btn-xs" type="submit" data-target="#modal-edit-akd" data-kode_akd="<?= $akd['kode_akd']?>" 
                        data-nama_matkul="<?= $akd['semester']?>" data-tahun="<?= $akd['tahun']?>" data-is_active="<?= $akd['is_active']?>" data-toggle="modal">
                        <i class="fas fa-edit"></i>
                        </button>
                      </td>
                    </tr>
                     <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
        </div>
        <!-- /.card -->

        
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


<!-- modal Tambah -->
      <div class="modal fade" id="modal-tambah-akademik">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Akademik</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="tambah.php" method="post">
                <div class="form-group">
                    <label for="kode_akd">Kode Akademik</label>
                    <input type="text" name="kode_akd" class="form-control" id="kode_akd" placeholder="Masukan Kode Akademik" required>
                </div>
                <div class="form-group">
                  <label for="semester">Semester</label>
                  <select name="semester" class="form-control" id="semester">
                    <option value="">--Pilih Semester--</option>
                    <option value="GL">Ganjil</option>
                    <option value="GN">Genap</option>
                  </select>
                </div>
                <div class="form-group">
                    <label for="tahun">Tahun Akademik</label>
                    <input type="text" name="tahun" class="form-control" id="tahun" placeholder="Masukan Tahun Akademik" required>
                </div>
                <div class="form-group">
                  <label for="is_active">Status</label>
                  <select name="is_active" class="form-control" id="is_active">
                    <option value="">--Pilih Akademik--</option>
                    <option value="0">Non-Aktif</option>
                    <option value="1">Aktif</option>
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

<?php
 
?>


      <!-- modal Edit -->
      <div class="modal fade" id="modal-edit-akd" >
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Akademik</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="edit.php" method="post" id="editForm">
                <div class="form-group">
                    <label for="kode_akd">Kode Akademik</label>
                    <input type="text" id="edit-kode_akd" name="kode_akd" class="form-control" readonly>
                </div>
                <div class="form-group">
                  <label for="semester">Semester</label>
                  <select name="semester" id="edit-semester" class="form-control">
                    <option value="">--Pilih Semester--</option>
                    <option value="GL">Ganjil</option>
                    <option value="GN">Genap</option>
                  </select>
                </div>
                <div class="form-group">
                    <label for="tahun">Tahun</label>
                    <input type="text" id="edit-tahun" name="tahun" class="form-control"  placeholder="Masukan tahun akademik">
                </div>
                <div class="form-group">
                  <label for="is_active">Status</label>
                  <select name="is_active" id="edit-is_active" class="form-control" >
                    <option value="">--Pilih Status--</option>
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                  </select>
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
                <div class="form-group">
                    <a href="template/template_data_akademik.xls" class="btn btn-warning">Download Template</a>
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


<!-- jQuery -->
<?php include '../script.php'; ?>
</body>

<script type="text/javascript">
   $('#modal-edit-akd').on('show.bs.modal', function(e) {

   var kode_akd = $(e.relatedTarget).data('kode_akd');
   var semester = $(e.relatedTarget).data('semester');
   var tahun = $(e.relatedTarget).data('tahun');
   var is_active = $(e.relatedTarget).data('is_active');

  

  $(e.currentTarget).find('input[name="kode_akd"]').val(kode_akd);
  $(e.currentTarget).find('select[name="semester"]').val(semester);
  $(e.currentTarget).find('input[name="tahun"]').val(tahun);
  $(e.currentTarget).find('select[name="is_active"]').val(is_active);
   
   });
 
</script> 


</html>
<?php
}
?>