<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'QCSTENTER'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp join customer using(kode_customer) where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan ='TRUE' and approve_pengeringan = 'TRUE' and approve_stenter = 'TRUE' and approve_qcstenter != 'TRUE' and kode_kp like 'F%' and dihapus = 'FALSE' order by diperbarui desc");
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> QC STENTER</h3>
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
                              <td style="text-align: center">
                                  <?php $cek_penguapan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from qc_penguapan where kode_kp = '$kp[kode_kp]'")); 
                                    if($cek_penguapan) { ?>
                                     <span class="label label-warning">RIJEK</span>
                                    <?php }else{ 
                                      $sek_stenter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from qc_stenter where kode_kp = '$kp[kode_kp]'"));
                                     if($sek_stenter) { ?>
                                      <span class="label label-warning">RIJEK</span>
                                     <?php } else { ?>
                                      <span class="label label-info">BARU</span>
                                     <?php } ?>
                                    <?php } ?>
                              </td>
                              <td>
                                  <div class="btn-group">
                                    <a class="btn btn-success" onclick="confirm('Data akan diteruskan kebagian LOGISTIK. Pastikan data sudah dicek dengan benar!') ? window.location='proses.php?req=Approve&kode_kp=<?= $kp['kode_kp'] ?>' : null " title="Approve"><i class="fa fa-check"></i></a>
                                  </div>
                                  <div class="btn-group">
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#rejectModal"  title="reject" onclick="kirim('<?=$kp['kode_kp']?>')"><i class="fa fa-times"></i></button>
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
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    <form action="proses.php" method="post">
      <div class="modal-header">
        <h5 class="modal-title" id="rejectModalLabel">Keterangan Reject</h5>
        <!-- <button type="button" class="close mb-5" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button> -->
      </div>
      <div class="modal-body">
        <div class="form-group">
          <div class="col">
            <input type="hidden" name="kode_kp" id="kode_kp">
            <label class="col-sm control-label"><b>Keterangan*</b></label>
            <input type="text" class="form-control" name="keterangan" required="required">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="submit" name="Reject" class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>

<script>
  function kirim(param)
  {
    document.getElementById('kode_kp').value = param;
  }
</script>
  <?php include('../template/footer.php') ?>