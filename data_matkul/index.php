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
  $hal = "data_matkul";

  $query = "SELECT * FROM matkul";
  $result = mysqli_query($conn, $query);
  $data_matkul = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

  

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
                <h3 class="card-title">Data Matkul</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modal-tambah-matkul">
                  <i class="fas fa-plus"></i>
                  Tambah Matkul
                </button>
                <a href="halaman_tambah.php" class="btn btn-success mb-3" type="button">Tambah Matkul</a>

                <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#modal-import">
                  <i class="fas fa-file-excel"></i>
                  Import Excel
                </button>
                <a href="pdf.php" target="_blank" class="btn btn-default mb-3"><i class="fas fa-file-pdf"></i>Export PDF</a>
                <a href="export.php" class="btn btn-default mb-3"><i class="fas fa-file-pdf"></i>Export PDF</a>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Kode Matkul</th>
                    <th>Nama Matkul</th>
                    <th>Jumlah SKS</th>
                    <th>Jumlah CPMK</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                  $no = 1; 
                  foreach ($data_matkul as $m) : ?>
                    <tr>
                      <td><?=  $no++ ; ?></td>
                      <td><?= $m['kode_matkul']; ?></td>
                      <td><?= $m['nama_matkul']; ?></td>
                      <td><?= $m['jml_sks']; ?></td>  
                      <td><?= $m['jml_cpmk']; ?></td>                   
                      <td>
                        <a href="hapus.php?kode_matkul=<?= $m['kode_matkul']; ?>" 
                        class="btn btn-danger btn-xs" onclick="return confirm('YAKIN LU?')"
                        ><i class="fas fa-trash"></i></a>
                        <button class="btn btn-warning btn-xs" type="submit" data-target="#modal-edit" data-kode_matkul="<?= $m['kode_matkul'] ?>" 
                        data-nama_matkul="<?= $m['nama_matkul']?>" data-jml_sks="<?= $m['jml_sks']?>" data-jml_cpmk="<?= $m['jml_cpmk']?>" data-toggle="modal">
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
      <div class="modal fade" id="modal-tambah-matkul">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data User</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="tambah.php" method="post">
                <div class="form-group">
                    <label for="kode_matkul">Kode Matkul</label>
                    <input type="text" name="kode_matkul" class="form-control" id="kode_matkul" placeholder="Masukan Kode Matkul" required>
                </div>
                <div class="form-group">
                    <label for="nama_matkul">Nama Matkul</label>
                    <input type="text" name="nama_matkul" class="form-control" id="nama_matkul" placeholder="Masukan Nama Matkul" required>
                </div>
                <div class="form-group">
                    <label for="jml_sks">Jumlah SKS</label>
                    <input type="number" name="jml_sks" class="form-control" id="jml_sks" placeholder="Masukan Jumlah SKS" required>
                </div>
                <div class="form-group">
                    <label for="jml_cpmk">Jumlah CPMK</label>
                    <input type="number" name="jml_cpmk" class="form-control" id="jml_cpmk" placeholder="Masukan Jumlah CPMK" required>
                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_tambah_matkul" class="btn btn-primary">Simpan</button>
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
      <div class="modal fade" id="modal-edit" >
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Matkul</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="edit.php" method="post" id="editForm">
                <div class="form-group">
                    <label for="kode_matkul">Kode Matkul</label>
                    <input type="text" id="edit-kode_matkul" name="kode_matkul" class="form-control"  placeholder="Masukan Kode Matkul" readonly>
                </div>
                <div class="form-group">
                    <label for="nama_matkul">Nama Matkul</label>
                    <input type="text" id="edit-nama_matkul" name="nama_matkul" class="form-control"  placeholder="Masukan Nama Matkul">
                </div>
                <div class="form-group">
                    <label for="jml_sks">Jumlah SKS</label>
                    <input type="number" id="edit-jml_sks" name="jml_sks" class="form-control"  placeholder="Masukan Jumlah SKS">
                </div>
                <div class="form-group">
                    <label for="jml_cpmk">Jumlah CPMK</label>
                    <input type="number" id="edit-jml_cpmk" name="jml_cpmk" class="form-control"  placeholder="Masukan Jumlah CPMK">
                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_edit_matkul" class="btn btn-primary">Simpan</button>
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
              <h4 class="modal-title">Import Data Matkul</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="import.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                  <a href="template/temp_matkul.xls" class="btn btn-warning "> Download Template</a>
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
   $('#modal-edit').on('show.bs.modal', function(e) {

   var kode_matkul = $(e.relatedTarget).data('kode_matkul');
   var nama_matkul = $(e.relatedTarget).data('nama_matkul');
   var jml_sks = $(e.relatedTarget).data('jml_sks');
   var jml_cpmk = $(e.relatedTarget).data('jml_cpmk');

  

  $(e.currentTarget).find('input[name="kode_matkul"]').val(kode_matkul);
  $(e.currentTarget).find('input[name="nama_matkul"]').val(nama_matkul);
  $(e.currentTarget).find('input[name="jml_sks"]').val(jml_sks);
  $(e.currentTarget).find('input[name="jml_cpmk"]').val(jml_cpmk);
   
   });
 
</script> 


</html>
<?php
}
?>