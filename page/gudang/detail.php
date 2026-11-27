<?php   
      include('../template/header.php');
      $query = mysqli_query($conn, "SELECT *, kp.id as id_kp from kumpulan_cup
                  inner join kp on kumpulan_cup.kode_kp = kp.kode_kp
                  where kumpulan_cup.kode_kp = '$_GET[id]'
                  ");
      $data = mysqli_fetch_assoc($query);
  ?>

  	<!--main content start-->
  	<section id="main-content">
  	  <section class="wrapper p">
  	    <div class="row">
  	      <div class="col-lg-12">
  	        <h3 class="page-header"><i class="icon_documents_alt"></i> KP Admin</h3>
  	        <ol class="breadcrumb">
  	          <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
  	          <li><i class="icon_documents_alt"></i>KP</li>
  	          <li><i class="icon_documents_alt"></i>Detail</li>
  	        </ol>
  	      </div>
  	    </div>
		<div class="row">
	      <div class="col-lg-12">
	        <section class="panel">
	          <header class="panel-heading">
	            Data KP
	            <div class="btn-group pull-right" style="margin-right: 15px;">
	            <?php if($data['status'] !== '2') { ?>
	              <a class="btn btn-success" href="proses.php?status=<?= $data['status'] ?>&id=<?= $data['id'] ?>" title="Finish"><span class="icon_check"></span> Selesai</a>
		        <?php } else { ?>
	        		<a class="btn btn-primary" href="print.php?id=<?= $data['id'] ?>" target="_blank" title="Print"><span class="fa fa-print"></span> print</a>
		        <?php } ?>
		    		</div>
	          </header>

					<table class="table" style="margin-top: 3px;" border="1">
					  <thead>
					    <tr>
				    	  <th colspan="2"> Tanggal KP</th>
					      <th colspan="2"> Kode KP</th>
					      <th colspan="2"> Nama Customer</th>
					      <th colspan="2"> No PO</th>
						</tr>
						<tr>
						  <?php foreach($query as $kp) { ?>
						  	<td colspan="2"><?= $kp['tanggal'] ?></td>
						  	<td colspan="2"><?= $kp['kode_kp'] ?></td>
						  	<td colspan="2"><?= $kp['nama_customer'] ?></td>
						  	<td colspan="2"><?= $kp['no_po'] ?></td>
						  <?php } ?>
						</tr>
						<tr>
						  <th colspan="2"> jenis Kain</th>
					      <th colspan="5" class="text-center">Berat kain mentah tiap roll</th>
					      <th>air celup</th>
					    </tr>
					    <tr>
						    <td colspan="2" rowspan="3"> 
						    	<?php foreach($query as $kp) { ?>
						      	<?= $kp['jenis_kain'] ?>
					      		<?php } ?>
					      	</td>
					      	<th>cup a</th>
					      	<th>cup b</th>
					      	<th>cup c</th>
					      	<th>cup d</th>
					      	<th>cup e</th>
					      	<td colspan="1" rowspan="5"></td>
					    </tr>
					    
					    <tr>
					    	<td rowspan="6">
					    		<?php $query_cup_a = mysqli_query($conn, "SELECT * from cup_a where kode_cup_single_a = '$data[kode_cup_single_a]'"); 
					    	foreach($query_cup_a as $a) { ?>
					    		<?= $a['isi_cup_a'] ?> &nbsp;
					    		<?= $a['status_cup_a'] == '1' ? '✔' : '✖'?>
					    		<br>
					    		<?php } ?>	
				    		</td>
					    	<td rowspan="6">
					    		<?php $query_cup_b = mysqli_query($conn, "SELECT * from cup_b where kode_cup_single_b = '$data[kode_cup_single_b]'"); 
					    		foreach($query_cup_b as $b) { ?>
					    			<?= $b['isi_cup_b'] ?> &nbsp;
					    		<?= $b['status_cup_b'] == '1' ? '✔' : '✖'?>
					    		<br>
					    		<?php } ?>	
					    	</td>
					    	<td rowspan="6">
					    		<?php $query_cup_c = mysqli_query($conn, "SELECT * from cup_c where kode_cup_single_c = '$data[kode_cup_single_c]'"); 
					    		foreach($query_cup_c as $c) { ?>
					    			<?= $c['isi_cup_c'] ?> &nbsp;
					    		<?= $c['status_cup_c'] == '1' ? '✔' : '✖'?>
					    		<br>
					    		<?php } ?>
					    	</td>
					    	<td rowspan="6">
				    			<?php $query_cup_d = mysqli_query($conn, "SELECT * from cup_d where kode_cup_single_d = '$data[kode_cup_single_d]'"); 
					    		foreach($query_cup_d as $d) { ?>
					    			<?= $d['isi_cup_d'] ?> &nbsp;
					    		<?= $d['status_cup_d'] == '1' ? '✔' : '✖'?>
					    		<br>
					    		<?php } ?>
					    	</td>
					    	<td rowspan="6">
					    		<?php $query_cup_e = mysqli_query($conn, "SELECT * from cup_e where kode_cup_single_e = '$data[kode_cup_single_e]'"); 
					    		foreach($query_cup_e as $e) { ?>
					    			<?= $e['isi_cup_e'] ?> &nbsp;
					    		<?= $e['status_cup_e'] == '1' ? '✔' : '✖'?>
					    		<br>
				    			<?php } ?>
					    	</td>
					    </tr>
					
<tr></tr>
					    <tr>
					    	<th colspan="2">cuci setting</th>
					    </tr>
					    <tr>
					    	<th colspan="2">setting</th>
					    </tr>
					    <tr>
					    	<th colspan="2">hand feel</th>
					    	<th>air handler</th>
					    </tr>
					    <tr>
					    	<th colspan="2">gramasi</th>
					    	<td rowspan="2"></td>
					    </tr>
					    <tr>
					    	<th colspan="2">total</th>
					    	<td>
				    			<?php $query_cup_a = mysqli_query($conn, "SELECT sum(isi_cup_a) as isi, count(isi_cup_a) as baris from cup_a where kode_cup_single_a = '$data[kode_cup_single_a]'"); 
				    		foreach($query_cup_a as $a) { ?>
				    			<?php $a['baris'] ?>
				    			<?= $a['isi'] ?><br>
				    			<?php } ?>	
					    	</td>
					    	<td>
					    		<?php $query_cup_b = mysqli_query($conn, "SELECT sum(isi_cup_b) as isi, count(isi_cup_b) as baris from cup_b where kode_cup_single_b = '$data[kode_cup_single_b]'"); 
					    		foreach($query_cup_b as $b) { ?>
					    		<?php $a['baris'] ?>
					    		<?= $b['isi'] ?>
					    		<?php } ?>
					    	</td>
					    	<td>
					    		<?php $query_cup_c = mysqli_query($conn, "SELECT sum(isi_cup_c) as isi, count(isi_cup_c) as baris from cup_c where kode_cup_single_c = '$data[kode_cup_single_c]'"); 
					    		foreach($query_cup_c as $c) { ?>
					    			<?php $a['baris'] ?>
					    			<?= $c['isi'] ?>
					    		<?php } ?>
					    	</td>
					    	<td>
	    		    			<?php $query_cup_d = mysqli_query($conn, "SELECT sum(isi_cup_d) as isi, count(isi_cup_d) as baris from cup_d where kode_cup_single_d = '$data[kode_cup_single_d]'"); 
	    			    		foreach($query_cup_d as $d) { ?>
	    			    			<?php $a['baris'] ?>
	    			    			<?= $d['isi'] ?>
	    			    		<?php } ?>
					    	</td>
					    	<td>
	    			    		<?php $query_cup_e = mysqli_query($conn, "SELECT sum(isi_cup_e) as isi, count(isi_cup_e) as baris from cup_e where kode_cup_single_e = '$data[kode_cup_single_e]'"); 
	    			    		foreach($query_cup_e as $e) { ?>
	    			    			<?php $a['baris'] ?>
	    			    			<?= $e['isi'] ?>
	    		    			<?php } ?>
					    	</td>
					    </tr>
					    <tr>
					    	<th colspan="2">total roll</th>
					    	<td colspan="6"><?= $a['baris']+$b['baris']+$c['baris']+$d['baris']+$e['baris'] ?></td>
					    </tr>
					</table>

				</section>
			</div>
		</div>

	 </section>
	</section>

	<?php include('../template/footer.php'); ?>