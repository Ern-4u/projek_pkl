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

  $query = "SELECT * FROM mahasiswa";
  $result = mysqli_query($conn, $query);
  $data_mahasiswa = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

  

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
          <a href="#" class="dropdown-item">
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
                <h3 class="card-title">Data Mahasiswa</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modal-tambah-mahasiswa">
                  <i class="fas fa-plus"></i>
                  Tambah Mahasiswa
                </button>
                <button type="button" class="btn btn-warning mb-3" data-toggle="modal" data-target="#modal-import">
                  <i class="fas fa-file-excel"></i>
                  Import Data
                </button>
                <a href="reset.php" class="btn btn-danger mb-3" onclick="return confirm('Anda yakin akan reset data?')"><i class="fa fa-exclamation"></i> Reset Data
                </a>
                <a href="pdf.php" target="_blank" class="btn btn-default mb-3">
                  <i class="fas fa-file-pdf"></i>Export PDF
                </a>
                <a href="export_excel.php"  class="btn btn-default mb-3">
                  <i class="fas fa-file-pdf"></i>Export Excel
                </a>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Email</th>
                    <th>Foto</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                  $no = 1; 
                  foreach ($data_mahasiswa as $m) : ?>
                    <tr>
                      <td><?=  $no++ ; ?></td>
                      <td><?= $m['nim']; ?></td>
                      <td><?= $m['nama']; ?></td>
                      <td><?= $m['kontak'] ?> </td>
                      <td><?= $m['email'] ?> </td>
                      <td>
                      <?php
                      if ($m['foto'] == '') {    
                        if ($m['kelamin'] == 'L') { ?>
                            <button type="button"  data-toggle="modal" data-target="#modal-foto" data-nim="<?= $m['nim'] ?>">
                            <img src='../assets/foto_mahasiswa/mhs_cowo.png' class='img-fluid' width='50px' height='50px'>
                            </button>
                      <?php    } else { ?>
                            <button type="button"  data-toggle="modal" data-target="#modal-foto" data-nim="<?= $m['nim'] ?>">
                            <img src='../assets/foto_mahasiswa/mhs_cewe.jpg' class='img-fluid' width='50px' height='50px'>
                            </button>
                       <?php    }
                      } else { ?>
                            <button type="button"  data-toggle="modal" data-target="#modal-foto" data-nim="<?= $m['nim'] ?>">
                            <img src="../assets/foto_mahasiswa/<?=$m['foto'] ?>" width="50px" height="50px">
                            </button>
                      <?php }
                      ?>
                      </td>
                      <td>
                        <?php 
                          if ($m['kelamin'] == 'L') {
                            echo "Laki-laki";
                          } else {
                            echo "Perempuan";
                          }
                        ?>
                      </td>
                      <td>
                        <a href="hapus.php?nim=<?= $m['nim']; ?>" 
                        class="btn btn-danger btn-xs" onclick="return confirm('YAKIN LU?')"
                        ><i class="fas fa-trash"></i></a>
                        <button class="btn btn-warning btn-xs" type="submit" data-target="#modal-edit" 
                        data-nim="<?= $m['nim'] ?>" 
                        data-nama="<?= $m['nama']?>" 
                        data-kontak="<?= $m['kontak']?>" 
                        data-email="<?= $m['email']?>" 
                        data-kelamin="<?= $m['kelamin']?>" 
                        data-toggle="modal">
                        <i class="fas fa-edit"></i>
                        </button>
                        <a href="surat.php?nim=<?= $m['nim'] ?>" target="_blank" class="btn btn-primary btn-xs"><i class="bi bi-envelope-paper-fill"></i></a>
                        <a href="detail.php?nim=<?= $m['nim']?>" class="btn btn-success btn-xs"><i class="fas fa-eye"></i></a>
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
      <div class="modal fade" id="modal-tambah-mahasiswa">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Mahasiswa</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="tambah.php" method="post">
                <div class="form-group">
                    <label for="nim">Nim</label>
                    <input type="number" name="nim" class="form-control" id="nim" placeholder="Masukan NIM" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Masukan Nama Ands" required>
                </div>
                <div class="form-group">
                    <label for="kontak">Kontak</label>
                    <input type="text" name="kontak" class="form-control" id="kontak" placeholder="Masukan Kontak" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Masukan Email" required>
                </div>
                <div class="form-group">
                  <label for="kelamin">Jenis Kelamin</label>
                  <select name="kelamin" class="form-control" id="kelamin">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                  </select>
                </div>
                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" name="foto" class="form-control" id="foto" placeholder="Masukan Foto" >
                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_tambah_mahasiswa" class="btn btn-primary">Simpan</button>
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
              <h4 class="modal-title">Edit Data User</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="edit.php" method="post" id="editForm">
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="number" id="edit-nim" name="nim" class="form-control"  placeholder="Masukan NIM" readonly>
                </div>
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="edit-nama" name="nama" class="form-control"  placeholder="Masukan username">
                </div>
                <div class="form-group">
                    <label for="kontak">Kontak</label>
                    <input type="text" id="edit-kontak" name="kontak" class="form-control"  placeholder="Masukan kontak" >
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="edit-email" name="email" class="form-control"  placeholder="Masukan Email" >
                </div>
                <div class="form-group">
                  <label for="kelamin">Kelamin</label>
                  <select name="kelamin" id="edit-kelamin" class="form-control" >
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                  </select>
                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="submit" name="btn_edit_mahasiswa" class="btn btn-primary">Simpan</button>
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
                  <a href="template/temp_mahasiswa.xls" class="btn btn-warning "> Download Template</a>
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


<!-- jQuery -->
<?php include '../script.php'; ?>
</body>

<script type="text/javascript">
   $('#modal-edit').on('show.bs.modal', function(e) {

   var nim = $(e.relatedTarget).data('nim');
   var nama = $(e.relatedTarget).data('nama');
   var kontak = $(e.relatedTarget).data('kontak');
   var email = $(e.relatedTarget).data('email');
   var kelamin = $(e.relatedTarget).data('kelamin');

 

  $(e.currentTarget).find('input[name="nim"]').val(nim);
  $(e.currentTarget).find('input[name="nama"]').val(nama);
  $(e.currentTarget).find('input[name="kontak"]').val(kontak);
  $(e.currentTarget).find('input[name="email"]').val(email);
  $(e.currentTarget).find('select[name="kelamin"]').val(kelamin);
   
   });
 
</script> 
<script type="text/javascript">
   $('#modal-foto').on('show.bs.modal', function(e) {

   var nim = $(e.relatedTarget).data('nim');

  $(e.currentTarget).find('input[name="nim"]').val(nim);
 
   
   });
 
</script> 


</html>
<?php
}
?>