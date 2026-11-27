<?php include('../../config/config.php');
	
	if(isset($_POST['add'])) {

		// var_dump($_POST);
		// die;

		$user_id       = $_SESSION['user_data']['user_id'];
		$kode_kp       = htmlspecialchars(strtoupper($_POST['kode_kp']));
		$no_po         = htmlspecialchars($_POST['no_po']);
		$id_customer   = htmlspecialchars($_POST['id_customer']);
		$kode_warna    = htmlspecialchars($_POST['kode_warna']);
		$handfeel      = htmlspecialchars($_POST['handfeel']);
		$gramasi       = htmlspecialchars($_POST['gramasi']);
		$jenis_kain    = htmlspecialchars($_POST['jenis_kain']);
		$lebar_kain    = htmlspecialchars($_POST['lebar_kain']);
		// $obat_tekstur  = htmlspecialchars($_POST['obat_tekstur']);
		// $obat_warna    = htmlspecialchars($_POST['obat_warna']);
		$tanggal_po    = htmlspecialchars($_POST['tanggal_po']);
		$tanggal_produksi    = htmlspecialchars($_POST['tanggal_produksi']);
		$tanggal_kp    = htmlspecialchars($_POST['tanggal_kp']);
		$keterangan    = htmlspecialchars($_POST['keterangan']);
		$status        = null;
		$diperbarui    = tanggal();

		$total_row = $_POST['jumlah_cup'];

		// var_dump($_POST);die;
		$queryCek = mysqli_query($conn, "SELECT kode_kp from kp where kode_kp = '$kode_kp'");
		$cek_KP = mysqli_num_rows($queryCek);
		
		// var_dump($cek_KP); die;

		if($cek_KP > 0) {
			$callback = "add.php?callback=err&jumlah_cup=$total_row&kode_kp=$kode_kp&no_po=$no_po&id_customer=$id_customer&kode_warna=$kode_warna&handfeel=$handfeel&gramasi=$gramasi&jenis_kain=$jenis_kain&tanggal_po=$tanggal_po&tanggal_produksi=$tanggal_produksi&keterangan=$keterangan&lebar_kain=$lebar_kain&jumlah_cup=$total_row";
			echo"<script>window.location='add.php?".$callback."'</script>";
			flashdata('W', 'Kode KP sudah ada!');
		} else {

			$query_kp = mysqli_query($conn, "INSERT into kp values(
				'',
				'$user_id',
				'$kode_kp',
				'$no_po',
				'$id_customer',
				'$kode_warna',
				'$handfeel',
				'$gramasi',
				'$jenis_kain',
				'$lebar_kain',
				'$tanggal_po',
				'$tanggal_produksi',
				'$tanggal_kp',
				'$keterangan',
				'',
				'', '', '', '', '', '', '', '',
				'$diperbarui',
				'FALSE')");
	
	
			$KA = 'CupA'.uniqid();
			$KB = 'CupB'.uniqid();
			$KC = 'CupC'.uniqid();
			$KD = 'CupD'.uniqid();
			$KE = 'CupE'.uniqid();
	
			$total_row = $_POST['jumlah_cup'];
			for ($i=1; $i <= $total_row; $i++) { 
				$cup_a = $_POST['cup_a-'.$i];
				$cup_b = $_POST['cup_b-'.$i];
				$cup_c = $_POST['cup_c-'.$i];
				$cup_d = $_POST['cup_d-'.$i];
				$cup_e = $_POST['cup_e-'.$i];
				$total = $cup_a + $cup_b + $cup_c + $cup_d + $cup_e;
				if($total >= 355){
					$callback = "add.php?callback=err&jumlah_cup=$total_row&kode_kp=$kode_kp&no_po=$no_po&nama_customer=$nama_customer&kode_warna=$kode_warna&handfeel=$handfeel&gramasi=$gramasi&jenis_kain=$jenis_kain&tanggal_po=$tanggal_po&tanggal_produksi=$tanggal_produksi&keterangan=$keterangan&lebar_kain=$lebar_kain&obat_tekstur=$obat_tekstur&obat_warna=$obat_warna";
					flashdata('D', 'Total berat keseluruhan roll tidak boleh lebih dari 50 Kg!');
					header("Location:".$callback);
				}elseif ($total == 0) {
					$callback = "add.php?callback=err&jumlah_cup=$total_row&kode_kp=$kode_kp&no_po=$no_po&nama_customer=$nama_customer&kode_warna=$kode_warna&handfeel=$handfeel&gramasi=$gramasi&jenis_kain=$jenis_kain&tanggal_po=$tanggal_po&tanggal_produksi=$tanggal_produksi&keterangan=$keterangan&lebar_kain=$lebar_kain&obat_tekstur=$obat_tekstur&obat_warna=$obat_warna";
					flashdata('D', 'Total berat keseluruhan roll harus diisi!');
					header("Location:".$callback);
				}else{
					
					// var_dump($query_kp); die;
	
					$query_kumpulan_cup = mysqli_query($conn, "INSERT into kumpulan_cup values(
						'',
						'$kode_kp',
						'$KA',
						'$KB',
						'$KC',
						'$KD',
						'$KE')");
	
					$query_a = mysqli_query($conn, "INSERT into cup_a values('', '$KA', '$cup_a', '0')");
					$query_b = mysqli_query($conn, "INSERT into cup_b values('', '$KB', '$cup_b', '0')");
					$query_c = mysqli_query($conn, "INSERT into cup_c values('', '$KC', '$cup_c', '0')");
					$query_d = mysqli_query($conn, "INSERT into cup_d values('', '$KD', '$cup_d', '0')");
					$query_E = mysqli_query($conn, "INSERT into cup_e values('', '$KE', '$cup_e', '0')");
				}
			}

			// var_dump($query_kp); echo '<hr>';
			// var_dump($query_kumpulan_cup);
			
			// die;
			if($query_kp && $query_kumpulan_cup) {
				echo"<script>window.location='index.php'</script>";
				flashdata('S', 'T');
			}
		}

	}

	if(isset($_POST['edit'])) {
		$id            = htmlspecialchars($_POST['id']);
		$kode_kp       = htmlspecialchars(strtoupper($_POST['kode_kp']));
		$no_po         = htmlspecialchars($_POST['no_po']);
		$id_customer   = htmlspecialchars($_POST['id_customer']);
		$kode_warna    = htmlspecialchars($_POST['kode_warna']);
		$handfeel      = htmlspecialchars($_POST['handfeel']);
		$gramasi       = htmlspecialchars($_POST['gramasi']);
		$jenis_kain    = htmlspecialchars($_POST['jenis_kain']);
		$tanggal_po    = htmlspecialchars($_POST['tanggal_po']);
		$tanggal_produksi    = htmlspecialchars($_POST['tanggal_produksi']);
		$keterangan    = htmlspecialchars($_POST['keterangan']);
		$lebar_kain    = htmlspecialchars($_POST['lebar_kain']);
		// $obat_tekstur  = htmlspecialchars($_POST['obat_tekstur']);
		// $obat_warna    = htmlspecialchars($_POST['obat_warna']);

// var_dump($_POST);die;

		$qc = mysqli_query($conn, "SELECT kode_kp from kp where kode_kp = '$kode_kp' and id != '$id'");

		if(mysqli_num_rows($qc) > 0){
			header("Location: edit.php?id=$id");
			flashdata('W', 'kode KP sudah ada!');
		}else{
			
			$row = $_POST['id_a'];
			for ($i=0; $i < count($row); $i++) { 
				$id_a = $_POST['id_a'][$i];
				$id_b = $_POST['id_b'][$i];
				$id_c = $_POST['id_c'][$i];
				$id_d = $_POST['id_d'][$i];
				$id_e = $_POST['id_e'][$i];

				$isi_cup_a = $_POST['cup_a'][$i];
				$isi_cup_b = $_POST['cup_b'][$i];
				$isi_cup_c = $_POST['cup_c'][$i];
				$isi_cup_d = $_POST['cup_d'][$i];
				$isi_cup_e = $_POST['cup_e'][$i];

				$total = $isi_cup_a + $isi_cup_b + $isi_cup_c + $isi_cup_d + $isi_cup_e;
				if($total >= 355){
					flashdata('D', 'Total berat keseluruhan roll tidak boleh lebih dari 50 Kg!');
					header("Location: edit.php?id=$id");
				}elseif ($total == 0) {
					flashdata('D', 'Total berat keseluruhan roll harus diisi!');
					header("Location: edit.php?id=$id");
				}else{

				$query_cup_a = mysqli_query($conn, "UPDATE cup_a set isi_cup_a = '$isi_cup_a' where id = '$id_a'");
				$query_cup_b = mysqli_query($conn, "UPDATE cup_b set isi_cup_b = '$isi_cup_b' where id = '$id_b'");
				$query_cup_c = mysqli_query($conn, "UPDATE cup_c set isi_cup_c = '$isi_cup_c' where id = '$id_c'");
				$query_cup_d = mysqli_query($conn, "UPDATE cup_d set isi_cup_d = '$isi_cup_d' where id = '$id_d'");
				$query_cup_e = mysqli_query($conn, "UPDATE cup_e set isi_cup_e = '$isi_cup_e' where id = '$id_e'");

				$query = mysqli_query($conn, "UPDATE kp SET 
			            kode_kp       = '$kode_kp',
			            no_po         = '$no_po',
			            id_customer   = '$id_customer',
			            kode_warna    = '$kode_warna',
			            handfeel      = '$handfeel',
			            gramasi       = '$gramasi',
			            jenis_kain    = '$jenis_kain',
			            tanggal_po    = '$tanggal_po',
			            tanggal_produksi    = '$tanggal_produksi',
			            keterangan    = '$keterangan',
			            lebar_kain    = '$lebar_kain'
						where id = '$id'");
		
					$id_kc = $_POST['id_kc'];
					$Kumpulan_cup = mysqli_query($conn, "UPDATE kumpulan_cup set kode_kp = '$kode_kp' where id = '$id_kc'");
					if($query) {
						echo"<script>window.location='edit.php?id=".$id."'</script>";
						flashdata('S', 'U');
					}
				}
			}
		}

	}

	if(@$_GET['req'] == 'Hapus') {
		
		$query = mysqli_query($conn, "UPDATE kp set dihapus = 'TRUE' where id = '$_GET[id]'");
		if($query) {
			echo"<script>window.location='index.php'</script>";
			flashdata('S', 'H');
		} 
	}

	if(@$_GET['req'] == 'Approve') {
		$query = mysqli_query($conn, "UPDATE kp set approve_kantor = 'TRUE' where id = '$_GET[id]'");
		if($query) {
			echo"<script>window.location='index.php'</script>";
			flashdata('S', 'Data berhasil di Approve!');
		} 
	}


	if(isset($_POST['Tambah_warna'])) {

		$kode_warna = htmlspecialchars($_POST['kode_warna']);
		$nama_warna = htmlspecialchars($_POST['nama_warna']);
		$sekarang   = tanggal();

		$query_warna = mysqli_query($conn, "INSERT into warna values('', '$kode_warna', '$nama_warna', '$sekarang', '$sekarang')");


		if($query_warna) {
			header('Location: warna.php');
			flashdata('S', 'T');
		}
	}

	if(@$_GET['req'] == 'Hapus_warna') {

		$query = mysqli_query($conn, "DELETE FROM warna where id = '$_GET[id]'");
		if($query) {
			header('Location: warna.php');
			flashdata('S', 'H');
		}
	}

	if(isset($_POST['Ubah_warna'])) {

		$id   		= ($_POST['id']);
		$kode_warna = htmlspecialchars($_POST['kode_warna']);
		$nama_warna = htmlspecialchars($_POST['nama_warna']);
		$sekarang      = tanggal();

		$query_warna = mysqli_query($conn, "UPDATE warna set kode_warna = '$kode_warna', nama_warna = '$nama_warna', diperbarui = '$sekarang' where id = '$id'");

		if($query_warna) {
			header('Location: warna.php');
			flashdata('S', 'T');
		}
	}

	if(isset($_POST['tambah_handfeel'])) {

		// var_dump($_REQUEST);
		// die;
		$kode_handfeel  = htmlspecialchars($_POST['kode_handfeel']);
		$jumlah_data = $_POST['jumlah_data'];
		$waktu       = tanggal();
		$callback    = "jumlah_data=$jumlah_data&kode_handfeel=$kode_handfeel";

		$query_cek = mysqli_query($conn, "SELECT * FROM handfeel where kode_handfeel = '$kode_handfeel'");

		if(mysqli_num_rows($query_cek) > 0) {
			header("Location: add_handfeel.php?$callback");
			flashdata('D', 'Kode handfeel sudah digunakan!');
		} else {

			$query_handfeel = mysqli_query($conn, "INSERT into handfeel values('', '$kode_handfeel', '$waktu', null)");
			for ($i=1; $i <= $jumlah_data; $i++) { 

				$nama_bahan  = $_POST['nama_bahan-'.$i];
				$berat       = $_POST['berat-'.$i];
				$satuan      = $_POST['satuan-'.$i];

				$query_komposisi = mysqli_query($conn, "INSERT into komposisi_handfeel values ('', '$kode_handfeel', '$nama_bahan', '$berat', '$satuan')");
			}
			// var_dump($query_handfeel);
			// var_dump($query_komposisi);
			// die;

			if($query_handfeel && $query_komposisi) {
				header('Location: handfeel.php');
				flashdata('S', 'T');
			}
		}
	}

	if(isset($_POST['Ubah_handfeel'])) {
		// var_dump($_REQUEST); die;
				for ($i=0; $i < count($_POST['id_komposisi']); $i++) { 
		
					$id_komposisi = $_POST['id_komposisi'][$i];
					$nama_bahan   = $_POST['nama_bahan'][$i];
					$berat        = $_POST['berat'][$i];
					$satuan       = $_POST['satuan'][$i];
		// var_dump(count($_POST['id_komposisi'])); die;
		
					$komposisi = mysqli_query($conn, "UPDATE komposisi_handfeel set nama_bahan = '$nama_bahan', berat = '$berat', satuan = '$satuan' where id = '$id_komposisi'");
		
					// var_dump($komposisi); die;
					if($komposisi){
						header('Location: handfeel.php');
						flashdata('S', 'U');
					}
				}
			}

	if(@$_GET['req'] == 'Hapus_handfeel'){
		// var_dump($_REQUEST);
		// die;
		$hapus_handfeel = mysqli_query($conn, "DELETE from handfeel where id = '$_GET[id]'");
		$hapus_komposisi = mysqli_query($conn, "DELETE from komposisi_handfeel where kode_handfeel = '$_GET[kode_handfeel]'");
		if($hapus_handfeel && $hapus_komposisi) {
			header("Location: handfeel.php");
			flashdata('S', 'H');
		}
	}
		

	if(isset($_POST['tambah_mesin'])) {

		$kode_mesin = htmlspecialchars($_POST['kode_mesin']);
		$divisi     = htmlspecialchars($_POST['divisi']);
		$sekarang   = tanggal();
		if($divisi == 'PEWARNAAN') {
			$role = 'M_PEWARNAAN';
		}else if($divisi == 'PENGUAPAN'){
			$role = 'M_PENGUAPAN';
		}else{
			$role = 'M_PENGERINGAN';
		}
		
		$query      = mysqli_query($conn, "INSERT into mesin values('', '$kode_mesin', '$divisi', '$sekarang', null)");
		$query_user = mysqli_query($conn, "INSERT into user values('', '$kode_mesin', '$kode_mesin', '$kode_mesin', 'default.jpg', '$role')");
		
		if($query && $query_user) {
			header('Location: add_mesin.php');
			flashdata('S', 'T');
		}
	}

	if(isset($_POST['ubah_mesin'])) {

		$id              = htmlspecialchars($_POST['id']);
		$kode_mesin      = htmlspecialchars($_POST['kode_mesin']);
		$kode_mesin_lama = $_POST['kode_lama'];
		$divisi          = htmlspecialchars($_POST['divisi']);
		$sekarang        = tanggal();

		

		$id_user    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user.user_id from user where username = '$kode_mesin_lama'"));
		$query_user = mysqli_query($conn, "UPDATE user set nama = '$kode_mesin', username = '$kode_mesin', user.password = '$kode_mesin' where user.user_id = '$id_user[user_id]'");
		$query      = mysqli_query($conn, "UPDATE mesin set kode_mesin = '$kode_mesin', divisi = '$divisi', diubah = '$sekarang' where id = '$id'");

		if( $query_user) {
			header('Location: mesin.php');
			flashdata('S', 'U');
		}
	}

	if(@$_GET['req'] == 'Hapus_mesin') {
		$query = mysqli_query($conn, "DELETE from mesin where id = '$_GET[id]'");
		if($query) {
			header('Location: mesin.php');
			flashdata('S', 'H');
		}
	}

	if(isset($_POST['Tambah_customer'])) {

		$nama_customer = htmlspecialchars($_POST['nama_customer']);
		$alamat        = htmlspecialchars($_POST['alamat']);
		$nomor_telepon = htmlspecialchars($_POST['nomor_telepon']);
		$sekarang      = tanggal();

		$query = mysqli_query($conn, "INSERT into customer values('', '$nama_customer', '$alamat', '$nomor_telepon', '$sekarang', null, 'FALSE')");


		if($query) {
			header('Location: customer.php');
			flashdata('S', 'T');
		}
	}

	if(isset($_POST['Ubah_customer'])) {

		$id_customer   = ($_POST['id_customer']);
		$nama_customer = htmlspecialchars($_POST['nama_customer']);
		$alamat        = htmlspecialchars($_POST['alamat'	]);
		$nomor_telepon = htmlspecialchars($_POST['nomor_telepon']);
		$sekarang      = tanggal();

		$query = mysqli_query($conn, "UPDATE customer set nama = '$nama_customer', alamat = '$alamat', no_telp = '$nomor_telepon', customer_diperbarui = '$sekarang' where id_customer = '$id_customer'");


		if($query) {
			header('Location: customer.php');
			flashdata('S', 'T');
		}
	}

	if(@$_GET['req'] == 'Hapus_customer') {

		$query = mysqli_query($conn, "UPDATE customer set customer_dihapus = 'TRUE' where id_customer = '$_GET[id_customer]'");
		if($query) {
			header('Location: customer.php');
			flashdata('S', 'H');
		}
	}

	if(@$_GET['req'] == 'Kirim_ulang') {
		// print_r($_REQUEST);
		// die;
		$kode_kp  = $_GET['kode_kp'];
		$location = $_GET['location'];
		$sekarang = tanggal();
		$query    = mysqli_query($conn, "UPDATE kp set 
						      approve_gudang      = '',
						      approve_pewarnaan   = '',
						      approve_Pengeringan = '',
						      approve_penguapan   = '',
						      approve_qcpenguapan = '',
						      kp.status           = 'reject',
						      diperbarui          = '$sekarang'
						where kode_kp             = '$kode_kp'
		");
		// var_dump($query);
		// die;
		if($query) {
			header("Location: $location.php");
			flashdata('S', 'Data berhasil dikirim ulang');
		}
	}

	if(@$_GET['req'] == 'Kirim_surat_jalan')
	{
		$no_po          = $_GET['no_po'];
		$sekarang       = tanggal();
		$query          = mysqli_query($conn, "INSERT INTO surat_jalan values('', '$no_po', 'DIBUAT','$sekarang')");
		$query_logistik = mysqli_query($conn, "UPDATE logistik set status = 'FINISH' where no_po = '$no_po'");

		if($query){
			header("Location: surat_jalan.php?no_po=$no_po");
			flashdata('S', 'Surat jalan berhasil dikirim');
		}
	}