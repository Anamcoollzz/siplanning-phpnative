<?php   
      include('../template/header.php');
      $query = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan ='TRUE' and approve_pengeringan = 'TRUE' and approve_penguapan = 'TRUE' and approve_qcpenguapan IN('TRUE', 'REJECT') and kode_kp not like '%F' and dihapus = 'FALSE' order by diperbarui desc");
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> QC Penguapan</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
              <li><i class="icon_documents_alt"></i>Histori KP</li>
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
                            <th> Obat warna</th>
                            <th> Status</th>
                            <th style="width: 50px;"> Keterangan</th>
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
                                  <?php if($kp['approve_qcpenguapan'] == 'TRUE') { ?>
                                    <span class="label label-success">Diteruskan</span>
                                  <?php } else { ?>
                                    <span class="label label-danger">Dikembalikan</span>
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

 
  <?php include('../template/footer.php') ?>