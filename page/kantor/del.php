<?php include('../../config/config.php');
	
	$query = mysqli_query($conn, "DELETE from kp where id = '$_GET[id]'");
	if($query) {
		echo"<script>alert('data berhasil dihapus');window.location='index.php'</script>";
	}