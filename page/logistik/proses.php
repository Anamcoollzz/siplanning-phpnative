<?php include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {

        $id_user  = $_SESSION['user_data']['user_id'];
        $no_po  = $_GET['no_po'];
        $sekarang = tanggal();
        $query    = mysqli_query($conn, "UPDATE kp set approve_logistik = 'PROGRESS', id_user = '$id_user', diperbarui = '$sekarang' where no_po = '$no_po'");

        $query_logistik = mysqli_query($conn, "INSERT into logistik values('', '$no_po', 'PROGRESS', '$sekarang')");

        if($query && $query_logistik) {
            header('Location: index.php');
            flashdata('S', "Surat jalan telah diminta");
        }

    }

    if(@$_GET['req'] == 'Cetak_surat_jalan') {

        $no_po = $_GET['no_po'];
        $sekarang = tanggal();

        $query = mysqli_query($conn, "UPDATE kp set approve_logistik = 'TRUE' where no_po = '$no_po'");
        $query_logistik = mysqli_query($conn, "INSERT into logistik values('', '$no_po', 'PROGRESS', '$sekarang')");
        if($query) {
            header("Location: cetak_surat_jalan.php?no_po=$no_po");
            // flashdata('S', "Surat jalan telah diminta");
        }
    }
?>