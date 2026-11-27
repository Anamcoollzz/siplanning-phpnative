<?php 
    include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {    
        // var_dump($_REQUEST);die;
        $kode_kp = $_GET['kode_kp'];
        $sekarang = tanggal();
        $query_penguapan = mysqli_query($conn, "UPDATE penguapan set penguapan.status = 'FINISH', diperbarui = '$sekarang' where kode_kp = '$kode_kp'");

        if($query_penguapan) {
            header('Location: index.php');
            flashdata('S', 'Data berhasil diteruskan ke admin PENGUAPAN');
        }
    }