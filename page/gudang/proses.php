<?php include('../../config/config.php');

	
	if(isset($_POST['simpan_check'])) {
		// var_dump($_POST['isi_cup_a'][0]);die;
		$id_kp = $_POST['id_kp'];
			for($i=0; $i < count($_POST['id_cup_a']); $i++) {
				$id_cup_a = $_POST['id_cup_a'][$i];
				$isi_cup_a = @$_POST['isi_cup_a'][$i];
				$query = mysqli_query($conn, "UPDATE cup_a set status_cup_a = '$isi_cup_a' where id = '$id_cup_a'");
				}

				for($i=0; $i < count($_POST['id_cup_b']); $i++) {
					$id_cup_b = $_POST['id_cup_b'][$i];
					$isi_cup_b = @$_POST['isi_cup_b'][$i];
					$query = mysqli_query($conn, "UPDATE cup_b set status_cup_b = '$isi_cup_b' where id = '$id_cup_b'");
					}

				for($i=0; $i < count($_POST['id_cup_c']); $i++) {
					$id_cup_c = $_POST['id_cup_c'][$i];
					$isi_cup_c = @$_POST['isi_cup_c'][$i];
					$query = mysqli_query($conn, "UPDATE cup_c set status_cup_c = '$isi_cup_c' where id = '$id_cup_c'");
					}

				for($i=0; $i < count($_POST['id_cup_d']); $i++) {
					$id_cup_d = $_POST['id_cup_d'][$i];
					$isi_cup_d = @$_POST['isi_cup_d'][$i];
					$query = mysqli_query($conn, "UPDATE cup_d set status_cup_d = '$isi_cup_d' where id = '$id_cup_d'");
					}

				for($i=0; $i < count($_POST['id_cup_e']); $i++) {
					$id_cup_e = $_POST['id_cup_e'][$i];
					$isi_cup_e = @$_POST['isi_cup_e'][$i];
					$query = mysqli_query($conn, "UPDATE cup_e set status_cup_e = '$isi_cup_e' where id = '$id_cup_e'");
					}

			$query_kp = mysqli_query($conn, "UPDATE kp set approve_gudang = 'PROGRESS' where id = '$id_kp'");
			if($query_kp) {
			echo"<script>window.location='cek.php?id=".$id_kp."'</script>";
			flashdata('S', 'S');
		}
	}

	if(@$_GET['status'] == 'arsip'){
		$id_kp = $_GET['id'];
		if(!$id_kp){
			echo "<script>alert('tidak ada data yang dipilih')</script>";
		} else {
			$tanggal = date('Y-m-d');
			$query_kp = mysqli_query($conn, "UPDATE kp set status = '2', tanggal_arsip = '$tanggal' where id = '$id_kp'");
			if($query_kp) {
				echo"<script>window.location='index.php?res=ture&id_kp=".$id_kp."'</script>";
			}
		}
	}

	if(@$_GET['req'] == 'Approve') {
		// var_dump($_GET); die;
		$sekarang = tanggal();
		$query = mysqli_query($conn, "UPDATE kp set approve_gudang = 'TRUE', diperbarui = '$sekarang' where id = '$_GET[id_kp]'");
		// var_dump($query);die;
		echo"<script>window.location='index.php'</script>";
		flashdata('S', 'Data berhasil diteruskan ke pewarnaan!');
	}