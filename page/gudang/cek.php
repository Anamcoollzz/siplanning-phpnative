<?php   
      include('../template/header.php');
      $query = mysqli_query($conn, "SELECT *, kp.id as id_kp, kp.kode_kp as kp_kode from kumpulan_cup
                  inner join kp on kumpulan_cup.kode_kp = kp.kode_kp
                  where kp.id = '$_GET[id]'
                  ");
      $data = mysqli_fetch_assoc($query);

  ?>

  	<!--main content start-->
  	<section id="main-content">
  	  <section class="wrapper">
  	    <div class="row">
  	      <div class="col-lg-12">
  	        <h3 class="page-header"><i class="icon_documents_alt"></i> KP Admin</h3>
  	        <ol class="breadcrumb">
  	          <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
  	          <li><a href="<?= base_url('kp_admin') ?>"><i class="icon_documents_alt"></i>KP</a></li>
  	          <li><i class="icon_documents_alt"></i>Detail</li>
  	        </ol>
  	      </div>
  	    </div>

			<?php alert(); ?>

		<div class="row">
	      <div class="col-lg-12">
	      	<form method="post" action="proses.php">
	        <section class="panel">
	          <header class="panel-heading">
	            Data KP 
	            
	            <div class="form-group pull-right" style="margin-right: 15px;">
					
					<?php if($data['approve_gudang'] == 'PROGRESS') { ?>
						<a class="btn btn-success fa fa-check"style="margin-right: 15px;" onclick="confirm('Data akan diteruskan kebagian pewarnaan. Pastikan data sudah diisi dengan benar!') ? window.location='proses.php?req=Approve&id_kp=<?= $data['id_kp'] ?>' : null " title="Approve"></a>
						<a class="btn btn-info fa fa-print"style="margin-right: 15px;" target="_blank" href="print.php?id=<?= $data['kp_kode'] ?>" title="Print"></a>
					<?php } ?>
						<button type="submit" name="simpan_check" class="btn btn-sm btn-<?= $data['approve_gudang'] == '' || $data['approve_gudang'] == 'FALSE' ? 'success' : 'warning' ?>"> Simpan</button>
              </div>
		        
	          </header>

					<table class="table" style="margin-top: 3px;" border="1">
					    <tr>
				    	  <th colspan="2"> Tanggal KP</th>
					      <th colspan="2"> No KP</th>
					      <th> Customer</th>
					      <th> No PO</th>
					      <th colspan="2"> Tanggal PO</th>
						</tr>
						<tr>
						  	<td colspan="2"><?= $data['tanggal_kp'] ?></td>
						  	<td colspan="2"><?= $data['kode_kp'] ?></td>
						  	<td><?= $data['id_customer'] ?></td>
						  	<td><?= $data['no_po'] ?></td>
						  	<td colspan="2"><?= $data['tanggal_po'] ?></td>
						</tr>
						<tr>
						  <th colspan="2"> jenis Kain</th>
					      <th colspan="6" class="text-center">Berat kain mentah tiap roll</th>
					    </tr>
					    <tr>
						    <td colspan="2" rowspan="3"> 
						      	<?= $data['jenis_kain'] ?>
					      	</td>
					      	<th  style="text-align: center;">cup a</th>
					      	<th  style="text-align: center;">cup b</th>
					      	<th  style="text-align: center;">cup c</th>
					      	<th  style="text-align: center;">cup d</th>
					      	<th  style="text-align: center;">cup e</th>
					      	<td colspan="1" rowspan="6"></td>
					    </tr>
					    
					    <tr>
					    	<input type="hidden" name="id_kp" value="<?= $_GET['id'] ?>">
					    	<td rowspan="6">
					    		<?php $query_cup_a = mysqli_query($conn, "SELECT * from cup_a where kode_cup_single_a = '$data[kode_cup_single_a]'"); 
					    	foreach($query_cup_a as $a) { ?>
					    		<input type="hidden" name="id_cup_a[]" value="<?= $a['id'] ?>">
					    		<b><?= $a['isi_cup_a'] ?> Kg</b> &nbsp;
					    		<input type="checkbox" value="1" name="isi_cup_a[]" <?= $a['status_cup_a'] == '1' ? 'checked' : null ?>>
					    		<hr>
					    		<?php } ?>	
				    		</td>
					    	<td rowspan="6">
					    		<?php $query_cup_b = mysqli_query($conn, "SELECT * from cup_b where kode_cup_single_b = '$data[kode_cup_single_b]'"); 
					    		foreach($query_cup_b as $b) { ?>
					    			<input type="hidden" name="id_cup_b[]" value="<?= $b['id'] ?>">
					    			<b><?= $b['isi_cup_b'] ?> Kg</b>&nbsp;
					    			<input type="checkbox" value="1" name="isi_cup_b[]" <?= $b['status_cup_b'] == '1' ? 'checked' : null ?>>
					    			<hr>
					    		<?php } ?>	
					    	</td>
					    	<td rowspan="6">
					    		<?php $query_cup_c = mysqli_query($conn, "SELECT * from cup_c where kode_cup_single_c = '$data[kode_cup_single_c]'"); 
					    		foreach($query_cup_c as $c) { ?>
					    			<input type="hidden" name="id_cup_c[]" value="<?= $c['id'] ?>">
					    			<b><?= $c['isi_cup_c'] ?> Kg</b>&nbsp;
					    			<input type="checkbox" value="1" name="isi_cup_c[]" <?= $c['status_cup_c'] == '1' ? 'checked' : null ?>>
					    			<hr>
					    		<?php } ?>
					    	</td>
					    	<td rowspan="6">
				    			<?php $query_cup_d = mysqli_query($conn, "SELECT * from cup_d where kode_cup_single_d = '$data[kode_cup_single_d]'"); 
					    		foreach($query_cup_d as $d) { ?>
					    			<input type="hidden" name="id_cup_d[]" value="<?= $d['id'] ?>">
					    			<b><?= $d['isi_cup_d'] ?> Kg</b>&nbsp;
					    			<input type="checkbox" value="1" name="isi_cup_d[]" <?= $d['status_cup_d'] == '1' ? 'checked' : null ?>>
					    			<hr>
					    		<?php } ?>
					    	</td>
					    	<td rowspan="6">
					    		<?php $query_cup_e = mysqli_query($conn, "SELECT * from cup_e where kode_cup_single_e = '$data[kode_cup_single_e]'"); 
					    		foreach($query_cup_e as $e) { ?>
					    			<input type="hidden" name="id_cup_e[]" value="<?= $e['id'] ?>">
					    			<b><?= $e['isi_cup_e'] ?> Kg</b>&nbsp;
					    			<input type="checkbox" value="1" name="isi_cup_e[]" <?= $e['status_cup_e'] == '1' ? 'checked' : null ?>>
					    			<hr>
				    			<?php } ?>
					    	</td>
					    </tr>
					
<tr></tr>
					    <tr>
					    	<th colspan="2">Kode warna : <?= $data['kode_warna'] ?></th>
					    </tr>
					    <tr>
					    	<td colspan="2"><b>Tebal kain : <?= $data['lebar_kain'] ?></b>  </td>
					    </tr>
					    <tr>
					    	<td colspan="2"><b>hand feel : </b> <?= $data['handfeel'] ?></td>
					    </tr>
					    <tr>
					    	<td colspan="2"><b>gramasi : </b><?= $data['gramasi'] ?></td>
					    	<td rowspan="2"></td>
					    </tr>
					    <tr>
					    	<th colspan="2">total</th>
					    	<td>
				    			<?php $query_cup_a = mysqli_query($conn, "SELECT sum(isi_cup_a) as isi, count(isi_cup_a) as baris from cup_a where kode_cup_single_a = '$data[kode_cup_single_a]'"); 
				    		foreach($query_cup_a as $a) { ?>
				    			<?php $a['baris'] ?>
				    			<?= $a['isi'] ?> Kg<br>
				    			<?php } ?>	
					    	</td>
					    	<td>
					    		<?php $query_cup_b = mysqli_query($conn, "SELECT sum(isi_cup_b) as isi, count(isi_cup_b) as baris from cup_b where kode_cup_single_b = '$data[kode_cup_single_b]'"); 
					    		foreach($query_cup_b as $b) { ?>
					    		<?php $b['baris'] ?>
					    		<?= $b['isi'] ?> Kg
					    		<?php } ?>
					    	</td>
					    	<td>
					    		<?php $query_cup_c = mysqli_query($conn, "SELECT sum(isi_cup_c) as isi, count(isi_cup_c) as baris from cup_c where kode_cup_single_c = '$data[kode_cup_single_c]'"); 
					    		foreach($query_cup_c as $c) { ?>
					    			<?php $c['baris'] ?>
					    			<?= $c['isi'] ?> Kg
					    		<?php } ?>
					    	</td>
					    	<td>
	    		    			<?php $query_cup_d = mysqli_query($conn, "SELECT sum(isi_cup_d) as isi, count(isi_cup_d) as baris from cup_d where kode_cup_single_d = '$data[kode_cup_single_d]'"); 
	    			    		foreach($query_cup_d as $d) { ?>
	    			    			<?php $d['baris'] ?>
	    			    			<?= $d['isi'] ?> Kg
	    			    		<?php } ?>
					    	</td>
					    	<td>
	    			    		<?php $query_cup_e = mysqli_query($conn, "SELECT sum(isi_cup_e) as isi, count(isi_cup_e) as baris from cup_e where kode_cup_single_e = '$data[kode_cup_single_e]'"); 
	    			    		foreach($query_cup_e as $e) { ?>
	    			    			<?php $e['baris'] ?>
	    			    			<?= $e['isi'] ?> Kg
	    		    			<?php } ?>
					    	</td>
					    </tr>
					    <tr>
					    	<th colspan="2">Total roll</th>
					    	<td colspan="6" style="text-align: center"><b><?= $a['baris']+$b['baris']+$c['baris']+$d['baris']+$e['baris'] ?> Kg</b></td>
					    </tr>	
					    <tr>
					    	<th colspan="2">Berat total</th>
					    	<td colspan="6" style="text-align: center"><b><?= $a['isi']+$b['isi']+$c['isi']+$d['isi']+$e['isi']  ?> Kg</b></td>
					    </tr>
					    <tr>
					    	<th colspan="2">Keterangan</th>
					    	<td colspan="6" style="text-align: center"><b><?= $data['keterangan'] ?></b></td>
					    </tr>
					</table>
				</section>
			</form>
			</div>
		</div>

	 </section>
	</section>

	<?php include('../template/footer.php') ?>