<?php include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {

        $id_user  = $_SESSION['user_data']['user_id'];
        $sekarang = tanggal();
        $query = mysqli_query($conn, "UPDATE kp set approve_pengeringan = 'TRUE', id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$_GET[kode_kp]'");
        $sub = substr($_GET['kode_kp'], 0, 1);
        if($sub == 'F') {
            $param = 'STENTER';
        } else {
            $param = 'PENGUAPAN';
        }
        if($query) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di teruskan ke bagian '$param'");
        }
    }

    if(isset($_POST['Pilih_mesin'])) {
        
        $kode_kp    = htmlspecialchars($_POST['kode_kp']);
        $kode_mesin = htmlspecialchars($_POST['kode_mesin']);
        $sekarang   = tanggal();
        
        $kp          = mysqli_query($conn, "UPDATE kp set approve_pengeringan = 'PROGRESS' where kode_kp = '$kode_kp'");
        $pengeringan = mysqli_query($conn, "INSERT into pengeringan values('', '$kode_kp', '$kode_mesin', 'PROGRESS', '$sekarang')");

        if($kp && $pengeringan) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di teruskan ke MESIN PENGERINGAN");
        }
    }

?>