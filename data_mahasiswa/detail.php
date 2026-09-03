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
  $hal = "data_mahasiswa";
  require_once '../database/config.php';

  $nim = @$_GET['nim'];
  $query_dosen = mysqli_query($conn,"SELECT * FROM mahasiswa WHERE nim = '$nim'") or die(mysqli_error($conn));
  $data_mhs = mysqli_fetch_array($query_dosen);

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
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="index.php" >Kembali </a>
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
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body" style="display: flex; justify-content: center; align-items: center;">
                    <?php
                    if ($data_mhs['foto'] == '') {    
                        if ($data_mhs['kelamin'] == 'L') { ?>
                            <img src='../assets/foto_dosen/dosen_cowo.png' class='img-fluid' width='200px' height='300px'>   
                      <?php    } else { ?> 
                            <img src='../assets/foto_dosen/dosen_cewe.jpg' class='img-fluid' width='200px' height='300px'>
                       <?php    }
                      } else { ?>
                            <img src="../assets/foto_mahasiswa/<?=$data_mhs['foto'] ?>" width="200px" height="300px">
                      <?php }
                      ?>
                </div>
                <div class="card-footer justify-content-center" style="display: flex; justify-content: center; align-items: center;" >
                  <button type="button" class="btn btn-warning mb-3" data-toggle="modal" data-target="#modal-foto" data-nim="<?= $data_mhs['nim'] ?>"><i class="fas fa-edit"></i> Edit Foto</button>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body" style="height: 340px;display: flex; justify-content: center; align-items: center;">
                    <table class="table table-bordered">
                        <tr>
                            <td width="25%"><b>NIK</b></td>
                            <td width="4%"><b>:</b> </td>
                            <td><?= $data_mhs['nim'] ?></td>
                        </tr>
                        <tr>
                            <td width="25%"><b>NAMA</b></td>
                            <td width="4%"><b>:</b> </td>
                            <td><?= $data_mhs['nama'] ?></td>
                        </tr>
                         <tr>
                            <td width="25%"><b>KONTAK</b></td>
                            <td width="4%"><b>:</b> </td>
                            <td><?= $data_mhs['kontak'] ?></td>
                        </tr>
                        <tr>
                            <td width="25%"><b>EMAIL</b></td>
                            <td width="4%"><b>:</b> </td>
                            <td><?= $data_mhs['email'] ?></td>
                        </tr>
                        <tr>
                            <td width="25%"><b>Jenis Kelamin</b></td>
                            <td width="4%"><b>:</b> </td>
                            <td ><?= ($data_mhs['kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                        </tr>
                    </table>
                    
                </div>
                <div class="card-footer">
                 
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

   <!-- modal Foto -->
      <div class="modal fade" id="modal-foto">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Foto Pengguna</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="foto.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                  <input type="text" class="form-control" name="nim" id="nim" value="" readonly>
                </div>
                <div class="form-group">
                    <label for="foto">Upload Foto</label>
                    <input type="file" accept=".jpg,.jpeg,.png" name="foto" class="form-control" id="foto" placeholder="Upload File Excel" required>
                </div>
                
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_foto" class="btn btn-primary">Simpan</button>
              </div>
              </form>
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal Foto -->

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
   $('#modal-foto').on('show.bs.modal', function(e) {

   var nim = $(e.relatedTarget).data('nim');

  $(e.currentTarget).find('input[name="nim"]').val(nim);
 
   
   });
 
</script>
</body>
</html>
<?php
}
?>