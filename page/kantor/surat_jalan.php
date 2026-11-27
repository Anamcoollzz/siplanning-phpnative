<?php   
      include('../template/header.php');
      $no_po       = $_GET['no_po'];
      $mono        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from kp join customer using(id_customer) where no_po = '$no_po'"));
      $query_kp    = mysqli_query($conn, "SELECT * from kp join customer using(kode_customer) where no_po = '$no_po'");
      $surat_jalan = mysqli_fetch_array(mysqli_query($conn, "SELECT max(id) as no_sj from surat_jalan where no_po = '$no_po'"));
    //   $cup_a = mysqli_fetch_assoc(mysqli_query($conn, "SELECT");
?>
<style>
    .leb{
        width: 125px;
    }
    .border {
        border: solid black 1px;
    }
    .bawah {
        border-top : none;
    }
</style>
<section id="main-content">
  	  <section class="wrapper">
  	    <div class="row">
  	      <div class="col-lg-12">
  	        <h3 class="page-header"><i class="icon_documents_alt"></i> KP Admin</h3>
  	        <ol class="breadcrumb">
  	          <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
  	          <li><i class="icon_documents_alt"></i>Logistik</li>
  	          <li><i class="icon_documents_alt"></i>Cetak Surat Jalan</li>
  	        </ol>
  	      </div>
  	    </div>

			<?php alert();?>

		<div class="row">
	      <div class="col-lg-12">
	      	<form method="post" action="proses.php">
	        <section class="panel">
	          <header class="panel-heading">
	            Surat Jalan
	            
	            <div class="form-group pull-right" style="margin-right: 15px;">
                    <?php 
                        $query_sj = mysqli_fetch_array(mysqli_query($conn, "SELECT * from surat_jalan where no_po = '$mono[no_po]'"));
                    if($query_sj) {?>
                        <span class="label label-success">Surat jalan sudah dikirim</span>
                    <?php } else { ?>
                        <a href="proses.php?req=Kirim_surat_jalan&no_po=<?=$mono['no_po'];?>" class="btn btn-primary">Kirim surat jalan</a>
                    <?php } ?>
              </div>
	          </header>

                    <div class="text-center">
                        <h4><b>SURAT JALAN</b></h4>
                        <h5><b>No: <?= $surat_jalan['no_sj'] ?? $surat_jalan['no_sj']+1;  ?></b></h5>
                    </div>

                    
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="col-sm-10">
                                        <div class="pull-right">
                                            Tangerang, <br>
                                            Kepada Yth <br>
                                            Alamat <br>
                                            NO PO
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="pull-right">
                                            : <?= tanggal_indo(date('Y-m-d')) ?> <br>
                                            : <?= $mono['nama'] ?> <br>
                                            : <?= $mono['alamat'] ?> <br>
                                            : <?= $mono['no_po'] ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    <?php foreach($query_kp as $kp) : ?>
                        <div class="render">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="col-sm-6 border">
                                        <div class="col-sm-3">
                                            Jenis kain  <br>
                                            Warna  <br>
                                            Kode KP  <br>
                                            Lebar kain  <br>
                                            Handfeel  <br>
                                            Gramasi 
                                        </div>
                                        <div class="col-sm-3">
                                            : <?= $kp['jenis_kain'] ?> <br>
                                            : <?= $kp['kode_warna'] ?> <br>
                                            : <?= $kp['kode_kp'] ?> <br>
                                            : <?= $kp['lebar_kain'] ?> <br>
                                            : <?= $kp['handfeel'] ?> <br>
                                            : <?= $kp['gramasi'] ?> 
                                        </div>
                                    </div>

                                    <?php $kumpulan_cup = mysqli_query($conn, "SELECT * from kumpulan_cup where kode_kp = '$kp[kode_kp]'"); foreach($kumpulan_cup as $k_c) : ?>
                                    <div class="col-sm-6 border" style="height: 122px; border-left: none;">
                                        <!-- A -->
                                        <div class="col-sm-1">
                                            <?php $cup_a = mysqli_query($conn, "SELECT *,sum(isi_cup_a) as sum_cup_a from cup_a where kode_cup_single_a = '$k_c[kode_cup_single_a]'");
                                            
                                                foreach($cup_a as $c_a){
                                                    echo $c_a['isi_cup_a'].'<br>';
                                                    $sum_a = $c_a['sum_cup_a'];
                                                } ?>
                                        </div>
                                        <!-- B -->
                                        <div class="col-sm-1">
                                            <?php $cup_b = mysqli_query($conn, "SELECT *,sum(isi_cup_b) as sum_cup_b from cup_b where kode_cup_single_b = '$k_c[kode_cup_single_b]'");
                                                foreach($cup_b as $c_b){
                                                    echo $c_b['isi_cup_b'].'<br>';
                                                    $sum_b = $c_b['sum_cup_b'];
                                                } ?>
                                        </div>
                                        <!-- C -->
                                        <div class="col-sm-1">
                                            <?php $cup_c = mysqli_query($conn, "SELECT *,sum(isi_cup_c) as sum_cup_c from cup_c where kode_cup_single_c = '$k_c[kode_cup_single_c]'");
                                                foreach($cup_c as $c_c){
                                                    echo $c_c['isi_cup_c'].'<br>';
                                                    $sum_c = $c_c['sum_cup_c'];
                                                } ?>
                                        </div>
                                        <!-- D -->
                                        <div class="col-sm-1">
                                            <?php $cup_d = mysqli_query($conn, "SELECT *,sum(isi_cup_d) as sum_cup_d from cup_d where kode_cup_single_d = '$k_c[kode_cup_single_d]'");
                                                foreach($cup_d as $c_d){
                                                    echo $c_d['isi_cup_d'].'<br>';
                                                    $sum_d = $c_d['sum_cup_d'];
                                                } ?>
                                        </div>
                                        <!-- E -->
                                        <div class="col-sm-1">
                                            <?php $cup_e = mysqli_query($conn, "SELECT *,sum(isi_cup_e) as sum_cup_e from cup_e where kode_cup_single_e = '$k_c[kode_cup_single_e]'");
                                                foreach($cup_e as $c_e){
                                                    echo $c_e['isi_cup_e'].'<br>';
                                                    $sum_e = $c_e['sum_cup_e'];
                                                } ?>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-center">
                                        <div class="col-sm-6 border bawah" style="border-right: none;">
                                            <b>TOTAL</b>
                                        </div>
                                        <div class="col-sm-6 border bawah" style="border-left: none;">
                                            <?php $total_roll = $sum_a + $sum_b + $sum_c + $sum_d + $sum_e; 
                                                    echo $total_roll;
                                            ?>
                                        </div>
                                </div>
                            </div>

                            <?php endforeach; ?>

                        </div>
                        <br>
                    <?php endforeach; ?>
                    <br>
                    <div class="row">
                        <div class="col-sm-6 text-center">
                            Yang menerima. <br>
                            <span style="margin-right: 130px">(</span>)
                        </div>
                        <div class="col-sm-6 text-center">
                            <div class="jarak">
                                Hormat kami <br>
                                <span style="margin-right: 130px">(</span>H.S)
                            </div>
                        </div>
                    </div> 
                    <br>                        
                </section>
              </form>
            </div>
        </div>
    </section>
</section>


<?php include('../template/footer.php'); ?>
