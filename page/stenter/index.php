<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'STENTER'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from kp join customer using(kode_customer) where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan ='TRUE' and approve_pengeringan = 'TRUE' and (approve_stenter != 'TRUE' or approve_stenter is null) and kode_kp like 'F%' and dihapus = 'FALSE' order by diperbarui desc");
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> STENTER</h3>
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
                            <?php foreach($query as $kp) : ?>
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
                                    <?php }else{ 
                                      $sek_stenter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from qc_stenter where kode_kp = '$kp[kode_kp]'"));
                                     if($sek_stenter) { ?>
                                      <span class="label label-warning">RIJEK</span>
                                     <?php } else { ?>
                                      <span class="label label-info">BARU</span>
                                     <?php } ?>
                                    <?php } ?>
                              </td>
                              <td>
                                  <?php if($kp['approve_stenter'] == '' || $kp['approve_stenter'] == NULL || $kp['approve_stenter'] == 'FALSE') { ?>
                                      <div class="btn-group">
                                        <a href="stenter.php?kode_kp=<?=$kp['kode_kp'];?>" class="btn btn-primary"><i class="fa fa-arrow-up"></i></a>
                                      </div>  
                                    <?php } else { ?> 
                                      <div class="btn-group">
                                        <a class="btn btn-success" onclick="confirm('Apakah anda yakin? Data akan diteruskan kebagian QC.') ? window.location='proses.php?req=Approve&kode_kp=<?= $kp['kode_kp'] ?>' : null " title="Approve"><i class="fa fa-check"></i></a>
                                      </div>
                                    <?php } ?>
                              </td>
                          </tr>
                        <?php endforeach; ?> 
                        </tbody>
                      </table>
                    </section>
                  </div>
                </div>

      </section>
    </section>

 
  <?php include('../template/footer.php') ?>