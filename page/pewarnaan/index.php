<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'PEWARNAAN'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan !='TRUE' and dihapus = 'FALSE' order by diperbarui desc");
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> Pewarnaan</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
              <li><i class="icon_documents_alt"></i>Data KP</li>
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
                              <th> Kode warna</th>
                              <th> Status</th>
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
                              <?php $param = ["", null, 'FALSE']; if(in_array($kp['approve_pewarnaan'], $param)) { ?>
                                 <div class="btn-group"> 
                                    <a class="btn btn-primary" href="pewarnaan.php?id=<?= $kp['id'] ?>" title="Tambah data pewarnaan"><i class="icon_plus"></i></a>
                                  </div>
                                <?php } elseif($kp['approve_pewarnaan'] == 'PROGRESS') { ?>
                              
                                  <?php

                                    $pewarnaan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from pewarnaan where kode_kp = '$kp[kode_kp]'"));
                                    
                                      if($pewarnaan['status'] == 'PROGRESS') { ?>

                                        <div class="btn-group">                                                             
                                          <span class="badge bg-info" width="11px"><i class="icon_clock"></i></span>
                                        </div>

                                      <?php }else{ ?>
                                      
                                      <div class="btn-group">
                                        <a class="btn btn-success" onclick="confirm('Data akan diteruskan kebagian PENGERINGAN. Pastikan data sudah diisi dengan benar!') ? window.location='proses.php?req=Approve&kode_kp=<?= $kp['kode_kp'] ?>' : null " title="Approve"><i class="fa fa-check"></i></a>
                                      </div>
                                      <!-- <div class="btn-group">
                                        <a class="btn btn-warning" href="ubah.php?id=<?= $kp['id'] ?>" title="Ubah data pewarnaan"><i class="icon_pencil"></i></a>
                                      </div> -->

                                  <?php }  ?>

                                <?php } ?>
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