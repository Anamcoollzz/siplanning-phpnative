<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN' || $_SESSION['role'] != 'LOGISTIK'){ header('Location: '.base_url('auth/login.php'));} 

      $data_po = mysqli_query($conn, "SELECT DISTINCT no_po as dist_po from kp  where approve_kantor = 'TRUE'and (approve_qcpenguapan = 'TRUE') and (approve_logistik != 'TRUE' or  approve_logistik is null) and dihapus = 'FALSE' order by diperbarui desc");

      $count_po_turun = "SELECT count(kode_kp) as total_kp_turun from kp where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' and approve_pewarnaan ='TRUE' and approve_pengeringan = 'TRUE' and (approve_penguapan = 'TRUE') and (approve_qcpenguapan = 'TRUE') and (approve_logistik != 'TRUE' or  approve_logistik is null) and dihapus = 'FALSE' and no_po = ";
  ?>

    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="icon_documents_alt"></i> Logistik</h3>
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
                            <th> No PO</th> 
                            <th> Nama Customer</th>
                            <th> Kode KP</th>
                            <th> Tanggal KP</th>
                            <th> Tanggal PO</th>
                            <th> Kode Warna</th>
                            <th style="text-align: center;"> Total KP</th>
                            <!-- <th style="text-align: center;"> Total KP yang sudah turun</th> -->
                            <th style="width: 50px; text-align: center;"> Aksi</th>
                            </tr>
                        </thead>
                          <tbody>
                              <?php foreach($data_po as $dp) : ?>
                                <tr>
                                  <th style="background-color: lightblue"><?= $dp['dist_po']; ?></th>
                                  <td>
                                    <?php $data = mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where (approve_qcpenguapan not in('REJECT','FALSE')) and (approve_logistik != 'TRUE' or  approve_logistik is null) and no_po = '$dp[dist_po]'"); ?>
                                    <?php foreach($data as $d) { echo $d['nama'] .'<br>' ;} ?>
                                  </td>
                                  <td><?php foreach($data as $d) { echo $d['kode_kp'] .'<br>' ;} ?></td>
                                  <td><?php foreach($data as $d) { echo $d['tanggal_kp'] .'<br>' ;} ?></td>
                                  <td><?php foreach($data as $d) { echo $d['tanggal_po'] .'<br>' ;} ?></td>
                                  <td><?php foreach($data as $d) { echo $d['kode_warna'] .'<br>' ;} ?></td>
                                  <td style="text-align: center;">
                                    <?php $kp_keseluruhan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(kode_kp) as total_kp from kp where (approve_qcpenguapan not in('REJECT','FALSE')) and (approve_logistik != 'TRUE' or  approve_logistik is null) and no_po = '$dp[dist_po]'")); 
                                    $tk =  $kp_keseluruhan['total_kp']; ?>
                                    <span class="label label-info"><?= $tk ?> </span>
                                  </td>
                                  <!-- <td style="text-align: center;">
                                    <?php $total_po_turun = mysqli_fetch_assoc(mysqli_query($conn, $count_po_turun. $dp['dist_po'])); $tpt = $total_po_turun['total_kp_turun']; ?>
                                    <span class="label label-success"><?= $tpt ?> </span>
                                  </td> -->
                                  <td>
                                    <?php if($tk == $tpt) { 

                                      // $logistik = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from logistik where no_po =  '$dp[dist_po]'")); ?>

                                      <!-- <?php //if(@$logistik['status'] == 'PROGRESS') { ?>
                                         <span class="label label-warning" width="11px">Proses</span>
                                      <?php // } else if(@$logistik['status'] == 'FINISH'){ ?>
                                          <a target="_blank" href="proses.php?req=Cetak_surat_jalan&no_po=<?= $dp['dist_po']?>" class="btn btn-sm btn-success">cetak surat</a>
                                      <?php // } else { ?>
                                        <a href="proses.php?req=Approve&no_po=<?= $dp['dist_po']; ?>" class="btn btn-primary">Minta surat jalan</a>
                                      <?php // } ?>  -->

                                        <a target="_blank" href="proses.php?req=Cetak_surat_jalan&no_po=<?= $dp['dist_po']?>" class="btn btn-sm btn-success">cetak surat</a>
                                     

                                    <?php } else { ?>
                                      <span class="label label-info" width="11px"><i class="icon_clock"></i></span>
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