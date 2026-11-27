<?php 
	
	// ssetting default timezone
	date_default_timezone_set('Asia/Jakarta');
	session_start();

	include'conn.php';
	

	$conn = mysqli_connect($koneksi['host'], $koneksi['user'], $koneksi['pass'], $koneksi['db']);
	if(mysqli_connect_errno()) {

		echo mysqli_connect_error();
	}

	// require("../assets/vendor/autoload.php");

	function base_url($url = null) 
	{
		$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		$host = !empty($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost:8000';
		$base_url = $scheme . "://" . $host;
		if($url != null)
		{
			return $base_url."/".$url;			
		} else {
			return $base_url;
		}
	}

	// function pdfGenerate($html, $file, $paper, $orientation)
	// {
	// 	// reference the Dompdf namespace
	// 	// use Dompdf\Dompdf;

	// 	// instantiate and use the dompdf class
	// 	$dompdf = new Dompdf();
	// 	$dompdf->loadHtml($html);

	// 	// (Optional) Setup the paper size and orientation
	// 	$dompdf->setPaper($paper, $orientation);

	// 	// Render the HTML as PDF
	// 	$dompdf->render();

	// 	// Output the generated PDF to Browser
	// 	$dompdf->stream($file);
	// }

	function tanggal_indo($tgl) 
	{
		$tanggal = substr($tgl, 8, 2);
		$bulan = substr($tgl, 5, 2);
		$tahun = substr($tgl, 0, 4);
		return $tanggal."/".$bulan."/".$tahun;
	}

	function uri_segment($param = null)
	{
		$uriSegments = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)); 
        return $uriSegments[$param];
	}

	function flashdata($res, $pesan)
	{
		switch ($res) {
			case 'S' : $param = 'success'; break;
			case 'D' : $param = 'danger'; break;
			case 'W' : $param = 'warning'; break;
			default : $param = $res; break;
		}

		if($res == 'S' && $pesan == 'T') {
			$param2 = 'Data berhasil ditambah';
		} elseif ($res == 'S' && $pesan == 'U') {
			$param2 = 'Data berhasil diubah';
		} elseif ($res == 'S' && $pesan == 'H') {
			$param2 = 'Data berhasil dihapus';
		} elseif ($res == 'S' && $pesan == 'S') {
			$param2 = 'Data berhasil disimpan';

		} elseif ($res == 'W' && $pesan == 'T') {
			$param2 = 'Data gagal ditambah';
		} elseif ($res == 'W' && $pesan == 'U') {
			$param2 = 'Data gagal diubah';
		} elseif ($res == 'W' && $pesan == 'H') {
			$param2 = 'Data gagal dihapus';
		} elseif ($res == 'W' && $pesan == 'S') {
			$param2 = 'Data gagal disimpan';
		
		} else {
			$param2 = $pesan;
		}

		$_SESSION['res']   = $param;
		$_SESSION['pesan'] = $param2;

	}

	function alert()
	{
		$res   = @$_SESSION['res'];
		$pesan = @$_SESSION['pesan'];
		if($res && $pesan) {
			echo '<div class="alert alert-'.$res.'" role="alert">
					<strong>'.$pesan.'</strong>.
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					</div>';
		}
		unset($_SESSION['res']);
		unset($_SESSION['pesan']);	
	}

	function tanggal() {
		return  date('Y-m-d H:i:s');
	}

	function us($segmenet, $param)
	{
		if(uri_segment($segment) == $param) {
			return true;
		} else {
			return false;
		}
	}

 ?>