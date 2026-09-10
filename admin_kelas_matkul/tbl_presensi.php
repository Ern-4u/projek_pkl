<?php 
require_once '../database/config.php';

$kode_kelas = @$_GET['kode_kelas'];
$id_pertemuan = @$_GET['id'];
$detail_presensi = mysqli_query($conn, "SELECT presensi.*  ,mahasiswa.nama, pertemuan.status
                                FROM presensi
                                LEFT JOIN mahasiswa ON presensi.nim = mahasiswa.nim
                                LEFT JOIN pertemuan ON presensi.id_pertemuan = pertemuan.id_pertemuan
                                WHERE presensi.id_pertemuan ='$id_pertemuan' 
                                ") or die(mysqli_error($conn));

?>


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