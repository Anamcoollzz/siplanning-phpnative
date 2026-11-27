<?php include('../../config/config.php');

    $sekarang       = tanggal();
    $id_user = $_SESSION['user_data']['user_id'];

    if(isset($_POST['tambahWarna'])) {
        // var_dump($_POST);die;
        $kode_kp        = htmlspecialchars($_POST['kode_kp']);
        $mesin          = htmlspecialchars($_POST['mesin']);
        $warna          = htmlspecialchars($_POST['warna']);
        $proses_awal    = htmlspecialchars($_POST['proses_awal']);
        // $proses_akhir   = htmlspecialchars($_POST['proses_akhir']);
        $waktu_mulai    = htmlspecialchars($_POST['waktu_mulai']);
        $waktu_berakhir = htmlspecialchars($_POST['waktu_berakhir']);
        $total_roll     = htmlspecialchars($_POST['total_roll']);
        $total_berat    = htmlspecialchars($_POST['total_berat']);

        // var_dump($_POST);die;
        
        $query = mysqli_query($conn, "INSERT INTO pewarnaan values('', '$kode_kp', '$mesin', '$warna', 
        '$proses_awal', '', '$waktu_mulai', '$waktu_berakhir', '$total_roll', '$total_berat', 'PROGRESS', '$sekarang')");

        $update = mysqli_query($conn, "UPDATE kp set approve_pewarnaan = 'PROGRESS' WHERE kode_kp = '$kode_kp'");
        // var_dump($query);
        // var_dump($update);die;
        if($query && $update) {
            echo"<script>window.location='index.php?'</script>";
            flashdata('S', "Data dengan kode KP $kode_kp berhasil di kirim ke mesin $mesin");
        }
    }

    if(isset($_POST['ubah'])) {
        
        $id_pewarnaan   = htmlspecialchars($_POST['id_pewarnaan']);
        $kode_kp        = htmlspecialchars($_POST['kode_kp']);
        $mesin          = htmlspecialchars($_POST['mesin']);
        $warna          = htmlspecialchars($_POST['warna']);
        $proses_awal    = htmlspecialchars($_POST['proses_awal']);
        $proses_akhir   = htmlspecialchars($_POST['proses_akhir']);
        $waktu_mulai    = htmlspecialchars($_POST['waktu_mulai']);
        $waktu_berakhir = htmlspecialchars($_POST['waktu_berakhir']);
        $jumlah_roll    = htmlspecialchars($_POST['total_roll']);
        $jumlah_berat   = htmlspecialchars($_POST['total_berat']);

        $query = mysqli_query($conn, "UPDATE pewarnaan set mesin = '$mesin', warna = '$warna', proses_awal = '$proses_awal', proses_akhir = '$proses_akhir', waktu_mulai = '$waktu_mulai', waktu_berakhir = '$waktu_berakhir',  jumlah_roll = '$jumlah_roll', jumlah_berat = '$jumlah_berat' where id = '$id_pewarnaan'");

        $kp = mysqli_query($conn, "UPDATE kp set id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$kode_kp'");

        if($query && $kp) {
            echo"<script>window.location='index.php'</script>";
            flashdata('S', 'U');
        }

    }

    if(@$_GET['req'] == 'Approve') {

        $kode_kp = $_GET['kode_kp'];
        $kp      = mysqli_query($conn, "UPDATE kp set approve_pewarnaan = 'TRUE', id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$kode_kp'");
        header('Location:index.php');
        flashdata('S', 'Data berhasil diteruskan ke bagian pengeringan');
        
    }
    

?>