<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'M_PEWARNAAN'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp JOIN customer using(id_customer) JOIN pewarnaan on kp.kode_kp = pewarnaan.kode_kp where pewarnaan.status = 'PROGRESS' and approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan !='TRUE' and dihapus = 'FALSE' order by kp.id desc");
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> MESIN PEWARNAAN</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
              <li><i class="icon_documents_alt"></i>Semua Data PO</li> <?= $_SESSION['user'] ;?>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Data PO 
                        <div class="btn-group pull-right" style="margin-right: 15px;">

                          </button>
                        </div>
                      </header>

                      <?php alert() ?>

                      <table class="table table-striped table-advance table-hover" id="table_kp_kantor">
                        <thead>
                          <tr>
                            <th> Kode KP</th>
                            <th> Tanggal KP</th>
                            <th> No PO</th>
                            <th> Tanggal PO</th>
                            <th> Nama Customer</th>
                            <th> Kode Warna</th>
                            <th> Kode Handfeel</th>
                            <th> Proses Awal</th>
                            <th> Proses Akhir</th>
                            <th> Waktu Mulai</th>
                            <th> Waktu Berakhir</th>
                            <th> Jumlah Roll</th>
                            <th> Jumlah Berat</th>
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
                            <td><?= $kp['proses_awal']; ?></td>
                            <td><?= $kp['proses_akhir']; ?></td>
                            <td><?= $kp['waktu_mulai']; ?></td>
                            <td><?= $kp['waktu_berakhir']; ?></td>
                            <td><?= $kp['jumlah_roll']; ?></td>
                            <td><?= $kp['jumlah_berat']; ?></td>
                            <td>
                              <div class="btn-group">
                                <a class="btn btn-success" data-toggle="modal" data-target="#pewarnaantModal" onclick="kirim('<?= $kp['kode_kp'] ?>')" title="Approve"><i class="icon_check"></i></a>
                              </div>
                            </tr>
                          <?php } ?>
                          </tbody>
                      </table>
                    </section>
                  </div>
                </div>

      </section>
    </section>

<div class="modal fade" id="pewarnaantModal" tabindex="-1" role="dialog" aria-labelledby="pewarnaantModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    <form action="proses.php" method="post">
      <div class="modal-header">
        <h5 class="modal-title" id="pewarnaantModalLabel">Form</h5>
        <!-- <button type="button" class="close mb-5" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button> -->
      </div>
      <div class="modal-body">
        <div class="form-group">
          <div class="col">
            <input type="hidden" name="kode_kp" id="kode_kp">
            <label class="col-sm control-label"><b>Proses akhir*</b></label>
            <input type="text" class="form-control" name="proses_akhir" required="required">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="submit" name="KirimanDariMesin" class="btn btn-primary">Kirim</button>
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