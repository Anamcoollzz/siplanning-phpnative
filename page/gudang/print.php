<?php 
    require_once('../../config/config.php'); 
    $query = mysqli_query($conn, "SELECT *, kp.id as id_kp from kumpulan_cup
                  inner join kp on kumpulan_cup.kode_kp = kp.kode_kp join customer on customer.id_customer  = kp.id_customer where kumpulan_cup.kode_kp = '$_GET[id]'
                  ");
    // $cek = mysqli_num_rows($query);
    // var_dump($cek); die;
    // if($cek == 0) {
    //   echo "<script>window.location='cek.php?id=".$_GET['id']."'</script>";
    //   flashdata('W', 'Centang terlebih dulu  berat kain mentah!');
    // }
     $data = mysqli_fetch_assoc($query);
    //  var_dump($data); die;
  ?>

      <h3 style="text-align: center;">Laporan KP</h3>

            <table class="table mt-5" style="margin-top: 50px; width: 100%; height: auto;"  border="1" cellspacing="0" cellpadding="10">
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
						  	<td><?= $data['nama'] ?></td>
						  	<td><?= $data['no_po'] ?></td>
						  	<td colspan="2"><?= $data['tanggal_po'] ?></td>
						</tr>
						<tr>
						  <th colspan="2"> jenis Kain</th>
					      <th colspan="5" class="text-center">Berat kain mentah tiap roll</th>
					      <th>air celup</th>
					    </tr>
					    <tr>
						    <td colspan="2" rowspan="3"> 
						      	<?= $data['jenis_kain'] ?>
					      	</td>
					      	<th  style="text-align: center;">cup a</th>
					      	<th  style="text-align: center;">cup b</th>
					      	<th  style="text-align: center; width: 100px;">cup c</th>
					      	<th  style="text-align: center;">cup d</th>
					      	<th  style="text-align: center;">cup e</th>
					      	<td colspan="1" rowspan="5"></td>
					    </tr>
					    
					    <tr>
					    	<td rowspan="6">
					    		<?php $query_cup_a = mysqli_query($conn, "SELECT * from cup_a where kode_cup_single_a = '$data[kode_cup_single_a]'"); 
					    	foreach($query_cup_a as $a) { ?>
					    		<b><?= $a['isi_cup_a'] ?></b> &nbsp;
                  <?= $a['status_cup_a'] == '1' ? '✔' : '✖'?>
					    		<?php } ?>	
				    		</td>
					    	<td rowspan="6">
					    		<?php $query_cup_b = mysqli_query($conn, "SELECT * from cup_b where kode_cup_single_b = '$data[kode_cup_single_b]'"); 
					    		foreach($query_cup_b as $b) { ?>
					    			<b><?= $b['isi_cup_b'] ?></b>&nbsp;
                    <?= $b['status_cup_b'] == '1' ? '✔' : '✖'?>
					    		<?php } ?>	
					    	</td>
					    	<td rowspan="6">
					    		<?php $query_cup_c = mysqli_query($conn, "SELECT * from cup_c where kode_cup_single_c = '$data[kode_cup_single_c]'"); 
					    		foreach($query_cup_c as $c) { ?>
					    			<b><?= $c['isi_cup_c'] ?></b>&nbsp;
                    <?= $c['status_cup_c'] == '1' ? '✔' : '✖'?>
					    		<?php } ?>
					    	</td>
					    	<td rowspan="6">
				    			<?php $query_cup_d = mysqli_query($conn, "SELECT * from cup_d where kode_cup_single_d = '$data[kode_cup_single_d]'"); 
					    		foreach($query_cup_d as $d) { ?>
					    			<b><?= $d['isi_cup_d'] ?></b>&nbsp;
                    <?= $d['status_cup_d'] == '1' ? '✔' : '✖'?>
					    		<?php } ?>
					    	</td>
					    	<td rowspan="6">
					    		<?php $query_cup_e = mysqli_query($conn, "SELECT * from cup_e where kode_cup_single_e = '$data[kode_cup_single_e]'"); 
					    		foreach($query_cup_e as $e) { ?>
					    			<b><?= $e['isi_cup_e'] ?></b>&nbsp;
                    <?= $e['status_cup_e'] == '1' ? '✔' : '✖'?>
				    			<?php } ?>
					    	</td>
					    </tr>
					
<tr></tr>
					    <tr>
					    	<th colspan="2">cuci setting</th>
					    </tr>
					    <tr>
					    	<td colspan="2"><b>Penguapan : </b>  </td>
					    </tr>
					    <tr>
					    	<td colspan="2"><b>hand feel : </b> <?= $data['handfeel'] ?></td>
					    	<th>air handler</th>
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
				    			<?= $a['isi'] ?><br>
				    			<?php } ?>	
					    	</td>
					    	<td>
					    		<?php $query_cup_b = mysqli_query($conn, "SELECT sum(isi_cup_b) as isi, count(isi_cup_b) as baris from cup_b where kode_cup_single_b = '$data[kode_cup_single_b]'"); 
					    		foreach($query_cup_b as $b) { ?>
					    		<?php $b['baris'] ?>
					    		<?= $b['isi'] ?>
					    		<?php } ?>
					    	</td>
					    	<td>
					    		<?php $query_cup_c = mysqli_query($conn, "SELECT sum(isi_cup_c) as isi, count(isi_cup_c) as baris from cup_c where kode_cup_single_c = '$data[kode_cup_single_c]'"); 
					    		foreach($query_cup_c as $c) { ?>
					    			<?php $c['baris'] ?>
					    			<?= $c['isi'] ?>
					    		<?php } ?>
					    	</td>
					    	<td>
	    		    			<?php $query_cup_d = mysqli_query($conn, "SELECT sum(isi_cup_d) as isi, count(isi_cup_d) as baris from cup_d where kode_cup_single_d = '$data[kode_cup_single_d]'"); 
	    			    		foreach($query_cup_d as $d) { ?>
	    			    			<?php $d['baris'] ?>
	    			    			<?= $d['isi'] ?>
	    			    		<?php } ?>
					    	</td>
					    	<td>
	    			    		<?php $query_cup_e = mysqli_query($conn, "SELECT sum(isi_cup_e) as isi, count(isi_cup_e) as baris from cup_e where kode_cup_single_e = '$data[kode_cup_single_e]'"); 
	    			    		foreach($query_cup_e as $e) { ?>
	    			    			<?php $e['baris'] ?>
	    			    			<?= $e['isi'] ?>
	    		    			<?php } ?>
					    	</td>
					    </tr>
					    <tr>
					    	<th colspan="2">Total roll</th>
					    	<td colspan="6" style="text-align: center"><b><?= $a['baris']+$b['baris']+$c['baris']+$d['baris']+$e['baris'] ?></b></td>
					    </tr>	
					    <tr>
					    	<th colspan="2">Berat total</th>
					    	<td colspan="6" style="text-align: center"><b><?= $a['isi']+$b['isi']+$c['isi']+$d['isi']+$e['isi']  ?></b></td>
					    </tr>
					    <tr>
					    	<th colspan="2">Keterangan</th>
					    	<td colspan="6" style="text-align: center"><b><?= $data['keterangan'] ?></b></td>
					    </tr>
					</table>



<script type="text/javascript">
  window.print();
</script>