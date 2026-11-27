<?php   
      include('../template/header.php');
      $query = mysqli_query($conn, "SELECT * from kp where status = 2 order by status asc ");
      $getById = mysqli_query($conn, "SELECT * from kp where id = '$_GET[id_kp]'");
      $result = mysqli_fetch_assoc($getById);
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper p">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="fa fa-archive"></i> Arsip</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
              <li> <i class="fa fa-archive"></i>Arsip</li>
            </ol>
          </div>
        </div>

        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading">
                        Data KP
                      </header>
                      <!--  -->
                       <?php if(@$_GET['res']=='ture'){ echo '<div class="alert alert-success" role="alert">
                              <b>Data dengan kode KP ('.$result["kode_kp"].') berhasil di arsipkan!</b>
                            </div>'; } 
                        ?>

                      <table class="table table-striped table-advance table-hover" id="table_arsip">
                        <thead>
                          <tr>
                            <th> Kode KP</th>
                            <th> Tanggal KP</th>
                            <th> No PO</th>
                            <th> Tangaal PO</th>
                            <th> Nama Customer</th>
                            <th> Kode Warna</th>
                            <th> Handfeel</th>
                            <th> Gramasi</th>
                            <th> jenis Kain</th>
                            <th> Tanggal arsip</th>
                            <!-- <th> Aksi</th> -->
                          </tr>
                          </thead>
                          <tbody>
                          <?php foreach($query as $kp) { ?>
                          <tr>
                              <td><?= $kp['kode_kp']; ?></td>
                              <td><?= $kp['tanggal_kp']; ?></td>
                              <td><?= $kp['no_po']; ?></td>
                              <td><?= $kp['tanggal_po']; ?></td>
                              <td><?= $kp['nama_customer']; ?></td>
                              <td><?= $kp['kode_warna']; ?></td>
                              <td><?= $kp['handfeel']; ?></td>
                              <td><?= $kp['gramasi']; ?></td>
                              <td><?= $kp['jenis_kain']; ?></td>
                              <td><?= $kp['tanggal_arsip']; ?></td>
                             <!--  <td><?php  if($kp['status'] == '0') {
                                echo '<button class="btn btn-danger btn-sm" title="Baru"><span>NEW</span></button>';
                                } else {
                                  echo '<button class="btn btn-success" title="Dalam Proses"><i class="icon_check_alt"></i></button>';
                                } ?>
                              </td>
                              <td>
                                <div class="btn-group">
                                  <a class="btn btn-info" href="cek.php?id=<?= $kp['id'] ?>" title="Cek"><i class="icon_document_alt"></i></a>
                                </div>
                              </td>
                              <td>
                                <div class="btn-group">
                                  <?php if($kp['status'] == 1) {?>
                                    <a class="btn btn-primary" href="proses.php?status=arsip&id=<?= $kp['id'] ?>" title="Arsip"><i class="icon_document"></i></a>
                                  <?php }else{ ?>
                                    <a class="btn btn-warning" href="#" title="Arsip"><i class="icon_lock"></i></a>
                                  <?php } ?>
                                  
                                </div>
                              </td> -->
                          <!--   <td>
                             <div class="btn-group">
                                <a class="btn btn-info" href="detail.php?id=<?= $kp['id'] ?>" title="Detail"><i class="icon_document_alt"></i></a>
                              </div>
                            </td> -->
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