<?php include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {
        $id_user  = $_SESSION['user_data']['user_id'];
        $sekarang = tanggal();
        $query    = mysqli_query($conn, "UPDATE pengeringan set pengeringan.status = 'FINISH', dibuat = '$sekarang' where kode_kp = '$_GET[kode_kp]'");

        if($query) {
            header('Location: index.php');
            flashdata('S', "Data berhasil disimpan");
        }

    }

?>