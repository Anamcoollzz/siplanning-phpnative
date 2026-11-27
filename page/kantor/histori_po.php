<?php   
      include('../template/header.php');;
      
      if(isset($_POST['cari'])) {
        $query   = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor = 'TRUE' and approve_qcpenguapan not in ('REJECT', 'FALSE') and tanggal_kp BETWEEN '$_POST[mulai]' and '$_POST[sampai]' and dihapus = 'FALSE' order by id desc ");
      } else {
        $query   = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor = 'TRUE' and approve_qcpenguapan not in ('REJECT', 'FALSE') and dihapus = 'FALSE' order by id desc ");
      }
  ?>

    <section id="main-content">
      <section class="wrapper ">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li><i class="icon_documents_alt"></i>Histori PO</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Histori PO
                      </header>

                      <div class="" style="margin-top: 10px;">
                        <form action="" method="post">

                          <div class="form-row">
                            <div class="form-group col-xs-4">
                              <label for=""><b>Dari</b></label>
                              <input type="date" class="form-control" name="mulai">
                            </div>
                            <div class="form-group col-xs-4">
                            <label for=""><b>Sampai</b></label>
                              <input type="date" class="form-control" name="sampai">
                            </div>
                            <div class="form-group col-xs-4">
                              <button type="submit" name="cari" class="btn btn-info" style="margin-top: 24px">Cari</button>
                            </div>
                          </div>
                          
                        </form>
                      </div>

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
                            <th> jenis Kain</th>
                            <th> Lebar Kain</th>
                            <th> Kode warna</th>
                          </tr>
                        </thead>
                         <tbody>
                            <?php foreach(@$query as $kp) { ?>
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
                          </tr>
                          <?php } ?>
                          </tbody>
                          
                        </tbody>
                      </table>
                    </section>
                  </div>
                </div>

      </section>
    </section>

 
  <?php include('../template/footer.php') ?>