<?php   
      include('../template/header.php');;
     
      if(isset($_POST['cari'])) {
        $query   = mysqli_query($conn, " SELECT k.tanggal_kp,k.kode_kp,k.no_po,k.tanggal_po,k.tanggal_produksi,cs.nama,(SUM(a.isi_cup_a)+SUM(b.isi_cup_b)+SUM(c.isi_cup_c)+SUM(d.isi_cup_d)+SUM(e.isi_cup_e)) total FROM kp k 
            INNER JOIN customer cs ON cs.id_customer=k.id_customer
            INNER JOIN kumpulan_cup kc ON kc.kode_kp=k.kode_kp
            INNER JOIN cup_a a ON a.kode_cup_single_a=kc.kode_cup_single_a
            INNER JOIN cup_b b ON b.kode_cup_single_b=kc.kode_cup_single_b
            INNER JOIN cup_c c ON c.kode_cup_single_c=kc.kode_cup_single_c
            INNER JOIN cup_d d ON d.kode_cup_single_d=kc.kode_cup_single_d
            INNER JOIN cup_e e ON e.kode_cup_single_e=kc.kode_cup_single_e
            WHERE k.dihapus = 'FALSE' AND k.tanggal_kp 
            BETWEEN '$_POST[mulai]' AND '$_POST[sampai]'
            GROUP BY k.kode_kp ORDER BY k.diperbarui ASC ");
      } else {
        $query   = mysqli_query($conn, " SELECT k.tanggal_kp,k.kode_kp,k.no_po,k.tanggal_po,k.tanggal_produksi,cs.nama,(SUM(a.isi_cup_a)+SUM(b.isi_cup_b)+SUM(c.isi_cup_c)+SUM(d.isi_cup_d)+SUM(e.isi_cup_e)) total FROM kp k 
            INNER JOIN customer cs ON cs.id_customer=k.id_customer
            INNER JOIN kumpulan_cup kc ON kc.kode_kp=k.kode_kp
            INNER JOIN cup_a a ON a.kode_cup_single_a=kc.kode_cup_single_a
            INNER JOIN cup_b b ON b.kode_cup_single_b=kc.kode_cup_single_b
            INNER JOIN cup_c c ON c.kode_cup_single_c=kc.kode_cup_single_c
            INNER JOIN cup_d d ON d.kode_cup_single_d=kc.kode_cup_single_d
            INNER JOIN cup_e e ON e.kode_cup_single_e=kc.kode_cup_single_e
            WHERE k.dihapus = 'FALSE'  
            GROUP BY k.kode_kp ORDER BY k.diperbarui ASC ");
      }
  ?>

    <section id="main-content">
      <section class="wrapper ">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li><i class="icon_documents_alt"></i>Rekaputulasi KP</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Rekaputulasi KP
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
                            <th> Estimasi Produksi</th>
                            <th> Nama Customer</th>     
                            <th> Total </th>     
                          </tr>
                        </thead>
                         <tbody>
                            <?php foreach(@$query as $kp) { ?>
                          <tr>
                            <td><?= $kp['kode_kp']; ?></td>
                            <td><?= $kp['tanggal_kp']; ?></td>
                            <td><?= $kp['no_po']; ?></td>
                            <td><?= $kp['tanggal_po']; ?></td>
                            <td><?= $kp['tanggal_produksi']; ?></td>
                            <td><?= $kp['nama']; ?></td> 
                            <td><?= $kp['total']; ?></td> 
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