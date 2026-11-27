<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'PENGUAPAN'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp JOIN customer using(id_customer) where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan ='TRUE' and approve_pengeringan = 'TRUE' and (approve_penguapan != 'TRUE' or approve_penguapan is null) and kode_kp not like 'F%' and dihapus = 'FALSE' order by kp.diperbarui desc");
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> Penguapan</h3>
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
                            <?php foreach($query as $kp) : ?>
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
                                    <?php }else { ?>
                                      <span class="label label-info">BARU</span>
                                     <?php } ?>
                                    
                              </td>
                              <td>
                                  <div class="btn-group">
                                    <?php if($kp['approve_penguapan'] == '' || $kp['approve_penguapan'] == NULL ||$kp['approve_penguapan'] == 'FALSE') { ?>
                                      <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#KirimKeMesin" title="Kirim ke mesin" onclick="kirim('<?=$kp['kode_kp'];?>')"><i class="fa fa-arrow-up"></i></button> -->
                                      <a href="penguapan.php?kode_kp=<?=$kp['kode_kp'];?>" class="btn btn-primary"><i class="fa fa-arrow-up"></i></a>
                                  <?php } else { 
                                    $penguapan = mysqli_fetch_array(mysqli_query($conn, "SELECT * from penguapan where kode_kp = '$kp[kode_kp]' AND penguapan.status = 'FINISH'"));
                                    if($penguapan) { ?>
                                      <a class="btn btn-success" onclick="confirm('Apakah anda yakin? Data akan diteruskan kebagian QC.!') ? window.location='proses.php?req=Approve&kode_kp=<?= $kp['kode_kp'] ?>' : null " title="Approve"><i class="fa fa-check"></i></a>
                                    <?php } else {?>
                                      <span class="badge bg-info" width="11px"><i class="icon_clock"></i></span>
                                    <?php } } ?>
                                  </div>
                              </td>
                          </tr>
                        <?php endforeach; ?> 
                        </tbody>
                      </table>
                    </section>
                  </div>
                </div>

      </section>
    </section>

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
          <input type="hidden" name="kode_kp" id="kode_kp_penguapan">
            <select name="kode_mesin" id="" class="form-control" required>
            <option value="" hidden>Pilih Mesin</option>
            <?php $mesin = mysqli_query($conn, "SELECT * from mesin where divisi = 'PENGUAPAN'"); foreach($mesin as $m) { ?>
              <option value="<?= $m['kode_mesin'] ?>"> <?= $m['kode_mesin'] ?></option>
            <?php } ?>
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
    document.getElementById('kode_kp_penguapan').value = param;
  }
</script>
 
  <?php include('../template/footer.php') ?>