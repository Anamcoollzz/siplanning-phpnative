<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'DRAYER'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan ='TRUE' and (approve_pengeringan != 'TRUE' || approve_pengeringan is null) and dihapus = 'FALSE' order by diperbarui desc");
     
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> Pengeringan</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
              <li><i class="icon_documents_alt"></i>Data KP</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading">
                        Data KP
                      </header>
                      
                       <?php alert(); ?>

                      <table class="table table-striped table-advance table-hover" id="table_kp_admin">
                        <thead> 
                            <tr>
                            <th> Kode KP</th>
                            <th> Tanggal KP</th>
                            <th> No PO</th>
                            <th> Tanggal PO</th>
                            <th> Nama Customer</th>
                            <th> Kode Warna</th>
                            <th> Handfeel</th>
                            <th> Gramasi</th>
                            <th> jenis Kain</th>
                            <th> Lebar Kain</th>
                            <th> Kode warna</th>
                            <th> Status</th>
                            <th style="width: 50px;"> Aksi</th>
                            </tr>
                        </thead>
                          <tbody>
                            <?php foreach($query as $kp) { ?>
                            <tr>
                            <td><?= $kp['kode_kp']; ?></td>
                            <td><?= $kp['tanggal_kp']; ?></td>
                            <td><?= $kp['no_po']; ?></td>
                            <td><?= $kp['tanggal_po']; ?></td>
                            <td><?= $kp['nama']; ?></td>
                            <td><?= $kp['kode_warna']; ?></td>
                            <td><?= $kp['handfeel']; ?></td>
                            <td><?= $kp['gramasi']; ?></td>
                            <td><?= $kp['jenis_kain']; ?></td>
                            <td><?= $kp['lebar_kain']; ?></td>
                            <td><?= $kp['kode_warna']; ?></td>
                            <td style="text-align: center">
                                  <?php $cek_penguapan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from qc_penguapan where kode_kp = '$kp[kode_kp]'")); 
                                    if($cek_penguapan) { ?>
                                     <span class="label label-warning">RIJEK</span>
                                    <?php } else { ?>
                                      <span class="label label-info">BARU</span>
                                     <?php } ?>
                                    
                              </td>
                              <td>
                                  <div class="btn-group">
                                    <?php $sub = substr($kp['kode_kp'], 0, 1); $sub == 'F' ? $bagian = 'STENTER' : $bagian = 'PENGUAPAN';  ?>
                                    <?php if($kp['approve_pengeringan'] == null || $kp['approve_pengeringan'] == '') { ?>
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#KirimKeMesin" title="Kirim ke mesin" onclick="kirim('<?=$kp['kode_kp'];?>')"><i class="fa fa-arrow-up"></i></button>

                                    <?php } elseif($kp['approve_pengeringan'] == 'PROGRESS') { 
                                      $pengeringan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from pengeringan where kode_kp = '$kp[kode_kp]'"));
                                 
                                       if($pengeringan['status'] == 'FINISH') { ?>

                                        <a class="btn btn-success" onclick="confirm('Data akan diteruskan kebagian <?= $bagian ?>. Pastikan data sudah diisi dengan benar!') ? window.location='proses.php?req=Approve&kode_kp=<?= $kp['kode_kp'] ?>' : null " title="Approve"><i class="fa fa-check"></i></a>
                                      <?php } else { ?>
                                      
                                      <span class="badge bg-info" width="11px"><i class="icon_clock"></i></span>
                                      <?php } ?>
                                    <?php } ?>
                                  </div>
                              </td>
                          </tr>
                          <?php } ?> 
                        </tbody>
                      </table>
                    </section>
                  </div>
                </div>

      </section>
    </section>


<!-- Modal -->
<div class="modal fade" id="KirimKeMesin" tabindex="-1" role="dialog" aria-labelledby="KirimKeMesinLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    <form action="proses.php" method="post">
      <div class="modal-header">
        <h5 class="modal-title" id="KirimKeMesinLabel"><b>Kirim Ke Mesin</b></h5>
        <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button> -->
      </div>
      <div class="modal-body">
        <div class="form-group">
          <div class="col-sm-12">
          <input type="hidden" name="kode_kp" id="kode_kp_pengeringan">
            <select name="kode_mesin" id="" class="form-control" required>
            <option value="" hidden>Pilih Mesin</option>
            <option>PEWARNAAN</option>
            <option>PENGERINGAN</option>
            <option>PENGUAPAN</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="submit" name="Pilih_mesin" class="btn btn-primary">Kirim</button>
      </div>
      </form>
    </div>
  </div>
</div>

<script>
  function kirim(param){
    document.getElementById('kode_kp_pengeringan').value = param;
  }
</script>


 
  <?php include('../template/footer.php') ?>