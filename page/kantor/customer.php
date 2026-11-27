<?php   
      include('../template/header.php');;
      $query = mysqli_query($conn, "SELECT * from customer where customer_dihapus = 'FALSE'");
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper ">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li><i class="icon_documents_alt"></i>Data Customer</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Data Customer
                        <div class="btn-group pull-right" style="margin-right: 15px;">
                          <a href="add_customer.php" class="btn btn-primary"><span class="fa fa-plus"></span> tambah
                          </a>
                        </div>
                      </header>

                      <?php alert() ?>

                      <table class="table table-striped table-advance table-hover" id="table_kp_kantor">
                        <thead>
                          <tr>
                            <th> Nama</th>
                            <th> Alamat</th>
                            <th> No. Telp</th>
                            <th style="width: 50px;"> Aksi</th>
                          </tr>
                        </thead>
                         <tbody>
                            <?php foreach($query as $kp) { ?>
                          <tr>
                            <td><?= $kp['nama']; ?></td>
                            <td><?= $kp['alamat']; ?></td>
                            <td><?= $kp['no_telp']; ?></td>
                            <td>
                              <div class="btn-group">
                                <a class="btn btn-warning" href="edit_customer.php?id_customer=<?= $kp['id_customer'] ?>" title="Ubah"><i class="icon_pencil-edit"></i></a>
                              </div>
                              <div class="btn-group">
                                <a class="btn btn-danger" onclick=" return confirm('Apakah anda ykin ingin menghapus?')" href="proses.php?req=Hapus_customer&id_customer=<?= $kp['id_customer'] ?>" title="Hapus"><i class=" icon_trash_alt"></i></a>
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