<?php   
      include('../template/header.php');;
      $query = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor = 'TRUE' and approve_QCpenguapan = 'REJECT' and dihapus = 'FALSE' order by diperbarui desc ");
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper ">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li><i class="icon_documents_alt"></i>Reject Penguapan</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Histori PO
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
                            <th> jenis Kain</th>
                            <th> Lebar Kain</th>
                            <th> Kode warna</th>
                            <th> Aksi</th>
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
                            <td>
                            <a class="btn btn-sm btn-primary" onclick="confirm('Apakah anda yakin?') ? window.location='proses.php?req=Kirim_ulang&kode_kp=<?=$kp['kode_kp'];?>&location=reject_penguapan' : null " >Kirim ulang</a>
                            </td>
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