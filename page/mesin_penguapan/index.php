<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'M_PENGUAPAN'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) JOIN penguapan using(kode_kp) where penguapan.status = 'PROGRESS' and approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_penguapan !='TRUE' and dihapus = 'FALSE' order by kp.id desc");
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> MESIN PENGUAPAN</h3>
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
                            <th> Handfeel</th>
                            <th> Gramasi</th>
                            <th> Temperatur</th>
                            <th> Kecepatan</th>
                            <th> Press</th>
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
                            <td><?= $kp['temperatur']; ?></td>
                            <td><?= $kp['kecepatan']; ?></td>
                            <td><?= $kp['press']; ?></td>
                            <td>
                              <div class="btn-group">
                              <a class="btn btn-success" onclick="confirm('Data akan dikirim ke admin PENGUAPAN. Pastikan data sudah diproses dengan benar!') ? window.location='proses.php?req=Approve&kode_kp=<?= $kp['kode_kp'] ?>' : null " title="Approve"><i class="fa fa-check"></i></a>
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
 
  <?php include('../template/footer.php') ?>