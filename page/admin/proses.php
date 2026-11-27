<?php include('../../config/config.php');
	
	if(isset($_POST['add'])) {
		$nama = htmlspecialchars($_POST['nama']);
		$username = htmlspecialchars($_POST['username']);
		$password = htmlspecialchars($_POST['password']);
		$gambar = upload();
		if(!$gambar) {
			return false;
		}
		$group = htmlspecialchars($_POST['group']);
		$query = mysqli_query($conn, "INSERT into user values('', '$nama', '$username', '$password', '$gambar', '$group')");
		if($query) {
			echo"<script>window.location='add_user.php'</script>";
			flashdata('S', 'T');
		}
	}

	if(isset($_POST['edit'])) {
		$user_id = htmlspecialchars($_POST['user_id']);
		$nama = htmlspecialchars($_POST['nama']);
		$username = htmlspecialchars($_POST['username']);
		$password = htmlspecialchars($_POST['password']);
		$gambar_lama = htmlspecialchars($_POST['gambar_lama']);
		$group = htmlspecialchars($_POST['group']);
		if($_FILES['gambar']['error'] === 4){
			$gambar = $gambar_lama;
		} else {
			$gambar = upload();		
		}
		$query = mysqli_query($conn, "UPDATE user set nama = '$nama', username = '$username', password = '$password', gambar = '$gambar', role = '$group' where user_id = '$user_id'");
		if($query) {
			echo"<script>window.location='edit_user.php?id=".$user_id."'</script>";
			flashdata('S', 'U');
		}
	}

	if(@$_GET['del']){
		$query = mysqli_query($conn, "DELETE from user where user_id = '$_GET[del]'");
		hapusGambar($_GET['gambar']);
		if($query) {
			echo"<script>window.location='index.php'</script>";
			flashdata('S', 'H');
		}
	}

	function upload()
	{	
		if($_FILES['gambar']['name']){
			$namafile = $_FILES['gambar']['name'];	
			$ukuranfile = $_FILES['gambar']['size'];
			$error = $_FILES['gambar']['error'];
			$tmpname = $_FILES['gambar']['tmp_name'];
			if( $error === 4 )
			{
				echo "<script> alert
				('pilih gambar terlebih dahulu
				');
				</script>";
				return false;
			}
			$ekstensigambarvalid = ['jpg','jpeg','png'];
			$ekstensigambar = explode(".", $namafile);
			$ekstensigambar = strtolower(end($ekstensigambar));
			if( !in_array($ekstensigambar, $ekstensigambarvalid))
			{
			echo "<script> alert
				('yang anda upload bukan gambar!');
				</script>";
				return false;
			}
			if( $ukuranfile > 1000000 )
			{
				echo "<script> alert
				('ukuran gambar terlalu besar');
				</script>";
				return false;
			}
			move_uploaded_file($tmpname, '../assets/img/upload/'.$namafile);
			return $namafile;
		} else {
			return 'default.jpg';
		}
	}

	function hapusGambar($gambar){
		if($gambar != 'default.jpg'){
			unlink('../assets/img/upload/'.$gambar);
		}else{
			return true;
		}
	}

