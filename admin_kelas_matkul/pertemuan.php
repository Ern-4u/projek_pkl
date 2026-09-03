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
              Data Pertemuan Kelas
            </h3>
          </div>
          <div class="card-body">
            <button class="btn btn-primary mb-3"  data-toggle="modal" data-target="#modal-tambah"><i class="fas fa-plus"></i>Tambah Pertemuan</button>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Pertemuan ke</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                  
                  $detail_pertemuan = mysqli_query($conn, "SELECT pertemuan.* , kelas.nama_kelas 
                  FROM pertemuan
                  LEFT JOIN kelas ON pertemuan.kode_kelas = kelas.kode_kelas
                  WHERE pertemuan.kode_kelas ='$kode_kelas' 
                  ") or die(mysqli_error($conn));


                  $no = 1; 
                  while ($m =mysqli_fetch_array($detail_pertemuan)) { ?>
                    <tr>
                      <td><?=  $no++ ; ?></td>
                      <td><?= $m['pertemuan_ke']; ?></td>
                      <td><?= $m['judul_pertemuan']; ?></td>
                      <td><?= $m['tanggal'] ?></td>
                      <td><?= ($m['status'] == 0)? 'Non-Aktif' : 'Aktif' ?></td>
                      <td>
                      <a type="button" class="btn btn-danger btn-xs" href="hapus_pertemuan.php?id=<?= $m['id_pertemuan']?>&kode_kelas=<?= $m['kode_kelas'] ?>"><i class="fas fa-trash"></i></a>
                      <button class="btn btn-primary btn-xs"  data-toggle="modal" data-target="#modal-edit"
                      data-id_pertemuan="<?= $m['id_pertemuan'] ?>"
                      data-kode_kelas="<?= $m['kode_kelas'] ?>"
                      data-pertemuan_ke="<?= $m['pertemuan_ke'] ?>"
                      data-tanggal="<?= $m['tanggal'] ?>"
                      data-judul_pertemuan="<?= $m['judul_pertemuan'] ?>"
                      data-status="<?= $m['status'] ?>"
                      ><i class="fas fa-edit"></i></button>
                      <a type="button" class="btn btn-warning btn-xs" href="presensi.php?id=<?= $m['id_pertemuan']?>&kode_kelas=<?= $m['kode_kelas'] ?>"><i class="bi bi-qr-code"></i></a>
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


  <!-- modal Tambah -->
      <div class="modal fade" id="modal-tambah">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Pertemuan Kelas</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="" method="post">
                <div class="form-group">
                    
                    <input type="hidden" name="kode_kelas" value="<?= $kode_kelas ?>" class="form-control" id="kode_kelas" placeholder="Masukan Nama Kelas" readonly required>
                </div>
                <div class="form-group">
                    <label for="judul_pertemuan">Judul Pertemuan</label>
                    <input type="text" name="judul_pertemuan" class="form-control" id="judul_pertemuan" placeholder="Masukan Judul Pertemuan" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal Pertemuan</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal" placeholder="Masukan Tanggal Pertemuan" required>
                </div>
                <div class="form-group">
                    <label for="status">Status Pertemuan</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">-- Masukan Status Pertemuan --</option>
                        <option value="1">Aktif</option>
                        <option value="0">Non-Aktif</option>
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
        if (isset($_POST['btn_tambah'])) {
            
            $kode_kelas = trim(mysqli_real_escape_string($conn, $_POST['kode_kelas']));
            $judul_pertemuan = trim(mysqli_real_escape_string($conn, $_POST['judul_pertemuan']));
            $tanggal = trim(mysqli_real_escape_string($conn, $_POST['tanggal']));
            $status = trim(mysqli_real_escape_string($conn, $_POST['status']));

            $tanggal_sekarang = Date('Y-m-d');

            if ($tanggal_sekarang > $tanggal) {?>
                    <script> alert("Data Berhasil Di Tambah"); 
                    window.location.href="pertemuan.php?kode_kelas=<?= $kode_kelas ?>" </script> <?php
            }

            $pertemuan_ke = 1;
            $cek_total_pertemuan = mysqli_query($conn, "SELECT max(pertemuan_ke) as pertemuan FROM pertemuan WHERE kode_kelas ='$kode_kelas'")or die(mysqli_error($conn));
            $data_pertemuan = mysqli_fetch_array($cek_total_pertemuan);
            $pertemuan_terakir = $data_pertemuan['pertemuan'];

            if ($pertemuan_terakir < 1 ) {
                                
            $query_simpan = mysqli_query($conn, "INSERT INTO pertemuan  
            VALUES 
            (null,'$kode_kelas','$tanggal','$judul_pertemuan','$status','$pertemuan_ke')") or die (mysqli_error($conn)) ;

                if ($query_simpan) { ?>
                    <script> alert("Data Berhasil Di Tambah"); 
                    window.location.href="pertemuan.php?kode_kelas=<?= $kode_kelas ?>" </script> <?php ;
                } else {
                    ?> <script> alert("Data GAGAL Di Ditambah !!!!!"); 
                    window.location.href="pertemuan.php?kode_kelas=<?= $kode_kelas  ?>" </script> <?php ;
                }
            
            } else {
            $pertemuan_ke += $pertemuan_terakir;
            $query_simpan = mysqli_query($conn, "INSERT INTO pertemuan  
            VALUES 
            (null,'$kode_kelas','$tanggal','$judul_pertemuan','$status','$pertemuan_ke')") or die (mysqli_error($conn)) ;

                if ($query_simpan) { ?>
                    <script> alert("Data Berhasil Di Tambah"); 
                    window.location.href="pertemuan.php?kode_kelas=<?= $kode_kelas ?>" </script> <?php ;
                } else {
                    ?> <script> alert("Data GAGAL Di Ditambah !!!!!"); 
                    window.location.href="pertemuan.php?kode_kelas=<?= $kode_kelas  ?>" </script> <?php ;
                }
            
            }

        }
        ?>

      <!-- modal Edit -->
      <div class="modal fade" id="modal-edit">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Pertemuan Kelas</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="id_pertemuan" id="">
                <input type="hidden" name="kode_kelas"class="form-control" id="kode_kelas" placeholder="Masukan Nama Kelas" readonly required>
                <div class="form-group">
                    <label for="pertemuan_ke">Pertemuan Ke</label>
                    <input type="text" name="pertemuan_ke" class="form-control" id="pertemuan_ke" placeholder="Pertemuan ke?" required>
                </div>
                <div class="form-group">
                    <label for="judul_pertemuan">Judul Pertemuan</label>
                    <input type="text" name="judul_pertemuan" class="form-control" id="judul_pertemuan" placeholder="Masukan Judul Pertemuan" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal Pertemuan</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal" placeholder="Masukan Tanggal Pertemuan" required>
                </div>
                <div class="form-group">
                    <label for="status">Status Pertemuan</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">-- Masukan Status Pertemuan --</option>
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

      <?php 
      if (isset($_POST['btn_edit'])) {
            $id_pertemuan = trim(mysqli_real_escape_string($conn, $_POST['id_pertemuan']));
            $kode_kelas = trim(mysqli_real_escape_string($conn, $_POST['kode_kelas']));
            $pertemuan_ke = trim(mysqli_real_escape_string($conn, $_POST['pertemuan_ke']));
            $judul_pertemuan = trim(mysqli_real_escape_string($conn, $_POST['judul_pertemuan']));
            $tanggal = trim(mysqli_real_escape_string($conn, $_POST['tanggal']));
            $status = trim(mysqli_real_escape_string($conn, $_POST['status']));

                
                
                    
                    $query = "UPDATE pertemuan SET kode_kelas='$kode_kelas', judul_pertemuan ='$judul_pertemuan', tanggal='$tanggal', status='$status', pertemuan_ke='$pertemuan_ke'  WHERE id_pertemuan='$id_pertemuan'";
                    $result = mysqli_query($conn, $query);

                    if ($result) {
                    echo '<script> alert("Data Berhasil Di Edit"); 
                    window.location.href="pertemuan.php?kode_kelas='.$kode_kelas.'" </script>';
                } else {
                    echo '<script> alert("Data GAGAL Di Edit !!!!!"); 
                    window.location.href="pertemuan.php?kode_kelas='.$kode_kelas.'" </script>';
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

<script type="text/javascript">
   $('#modal-edit').on('show.bs.modal', function(e) {

   var kode_kelas = $(e.relatedTarget).data('kode_kelas');
   var tanggal = $(e.relatedTarget).data('tanggal');
   var judul_pertemuan = $(e.relatedTarget).data('judul_pertemuan');
   var status = $(e.relatedTarget).data('status');
   var pertemuan_ke = $(e.relatedTarget).data('pertemuan_ke');
   var id_pertemuan = $(e.relatedTarget).data('id_pertemuan');

 

  $(e.currentTarget).find('input[name="kode_kelas"]').val(kode_kelas);
  $(e.currentTarget).find('input[name="tanggal"]').val(tanggal);
  $(e.currentTarget).find('input[name="judul_pertemuan"]').val(judul_pertemuan);
  $(e.currentTarget).find('select[name="status"]').val(status);
  $(e.currentTarget).find('input[name="pertemuan_ke"]').val(pertemuan_ke);
  $(e.currentTarget).find('input[name="id_pertemuan"]').val(id_pertemuan);
   
   });
 
</script>


</body>
</html>
<?php
}
?>