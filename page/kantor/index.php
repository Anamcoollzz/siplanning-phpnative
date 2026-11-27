<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'KANTOR'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor in('', null) and kp.dihapus = 'FALSE' order by kp.diperbarui desc ");
      // $getById = mysqli_query($conn, "SELECT * from kp where id = '$_GET[id_kp]'");
      // $result = mysqli_fetch_assoc($getById);
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper p">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li><i class="icon_documents_alt"></i>Data PO</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading" >
                        Data PO 
                        <div class="btn-group pull-right" style="margin-right: 15px;">
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalTambahKp"><span class="fa fa-plus"></span> tambah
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
                            <th> Estimasi Selesai</th>
                            <th> Nama Customer</th>
                            <th> Kode Warna</th>
                            <th> Handfeel</th>
                            <th> Gramasi</th>
                            <th> jenis Kain</th>
                            <th> Lebar Kain</th>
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
                            <td><?= $kp['tanggal_produksi']; ?></td>
                            <td><?= $kp['nama']; ?></td>
                            <td><?= $kp['kode_warna']; ?></td>
                            <td><?= $kp['handfeel']; ?></td>
                            <td><?= $kp['gramasi']; ?></td>
                            <td><?= $kp['jenis_kain']; ?></td>
                            <td><?= $kp['lebar_kain']; ?></td>
                            <td>
                            <div class="btn-group">
                                <a class="btn btn-success"  onclick="confirm('Data akan diteruskan kebagian gudang. Pastikan data sudah diisi dengan benar!') ? window.location='proses.php?req=Approve&id=<?= $kp['id'] ?>' : null " title="Approve"><i class="icon_check"></i></a>
                              </div>
                              <div class="btn-group">
                                <a class="btn btn-warning" href="edit.php?id=<?= $kp['id'] ?>" title="Ubah"><i class="icon_pencil-edit"></i></a>
                              </div>
                              <div class="btn-group">
                                <a class="btn btn-danger" onclick=" return confirm('Apakah anda ykin ingin menghapus?')" href="proses.php?req=Hapus&id=<?= $kp['id'] ?>" title="Hapus"><i class=" icon_trash_alt"></i></a>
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
    <div class="modal fade" id="ModalTambahKp" tabindex="-1" role="dialog" aria-labelledby="modalLableKpKantor" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form method="get" action="add.php">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLableKpKantor">Jumlah kolom untuk cup
              <button type="button" class="close mb-3" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button></h5>
          </div>
          <div class="modal-body">
            <input type="number" name="jumlah_cup" class="form-control" required="required" autofocus="autofocus" value="1">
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