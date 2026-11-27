<?php include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {
        $id_user  = $_SESSION['user_data']['user_id'];
        $sekarang = tanggal();
        $query    = mysqli_query($conn, "UPDATE kp set approve_penguapan = 'TRUE', id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$_GET[kode_kp]'");

        if($query) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di teruskan ke bagian QC");
        }

    }

    if(isset($_POST['tambahPengeringan'])) {
        
        $kode_kp    = htmlspecialchars($_POST['kode_kp']);
        $kode_mesin = htmlspecialchars($_POST['mesin']);
        $temperatur = htmlspecialchars($_POST['temperatur']);
        $kecepatan  = htmlspecialchars($_POST['kecepatan']);
        $press      = htmlspecialchars($_POST['press']);
        $sekarang   = tanggal();
        
        $kp        = mysqli_query($conn, "UPDATE kp set approve_penguapan = 'PROGRESS' where kode_kp = '$kode_kp'");
        $penguapan = mysqli_query($conn, "INSERT into penguapan values('', '$kode_kp', '$kode_mesin', '$temperatur', '$kecepatan', '$press', 'PROGRESS', '$sekarang')");

        if($kp && $penguapan) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di tambah");
        }
    }

?>