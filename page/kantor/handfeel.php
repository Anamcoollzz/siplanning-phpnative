<?php   
      include('../template/header.php');;
      $query = mysqli_query($conn, "SELECT * from handfeel");
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper ">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li><i class="icon_documents_alt"></i>Data Handfeel</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Data Handfeel
                        <div class="btn-group pull-right" style="margin-right: 15px;">
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalTambahHandfeel"><span class="fa fa-plus"></span> tambah
                          </button>
                        </div>
                      </header>

                      <?php alert() ?>

                      <table class="table table-striped table-advance table-hover" id="table_handfeel">
                        <thead>
                          <tr>
                            <th> Kode Handfeel</th>
                            <th> Bahan-bahan</th>
                            <th> Berat</th>
                            <th style="width: 130px;"> Aksi</th>
                          </tr>
                        </thead>
                         <tbody>
                            <?php  foreach($query as $data) { ?>
                                <tr>
                                    <td><?= $data['kode_handfeel'] ?></td>
                                    <td>
                                        <?php $query_komposisi = mysqli_query($conn, "SELECT * from komposisi_handfeel where kode_handfeel = '$data[kode_handfeel]'"); foreach($query_komposisi as $qk) { ?>
                                            <?= $qk['nama_bahan'] ?> <br>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php foreach($query_komposisi as $qk) { ?>
                                            <?= $qk['berat']. ' '.$qk['satuan'] ?> <br>
                                        <?php } ?>
                                    </td>
                                    <td>
                                    <div class="btn-group">
                                        <a class="btn btn-warning" href="edit_handfeel.php?id=<?= $data['id'] ?>" title="Ubah"><i class="icon_pencil-edit"></i></a>
                                    </div>
                                    <div class="btn-group">
                                        <a class="btn btn-danger" onclick=" return confirm('Apakah anda ykin ingin menghapus?')" href="proses.php?req=Hapus_handfeel&id=<?= $data['id'] ?>&kode_handfeel=<?= $data['kode_handfeel'] ?>" title="Hapus"><i class=" icon_trash_alt"></i></a>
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


    <!-- Button trigger modal -->
  

    <!-- Modal -->
    <div class="modal fade" id="ModalTambahHandfeel" tabindex="-1" role="dialog" aria-labelledby="modalLableHandfeel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form method="get" action="add_handfeel.php">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLableHandfeel">Jumlah kolom data
              <button type="button" class="close mb-3" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button></h5>
          </div>
          <div class="modal-body">
            <input type="number" name="jumlah_data" class="form-control" required="required" autofocus="autofocus" value="1">
          </div>
          <div class="modal-footer">
            <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button> -->
            <button type="submit" class="btn btn-primary">Kirim</button>
          </div>
          </form>
        </div>
      </div>
    </div>

 
  <?php include('../template/footer.php') ?>