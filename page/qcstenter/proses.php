<?php include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {
        // var_dump($_REQUEST);
        // die;
        $id_user  = $_SESSION['user_data']['user_id'];
        $sekarang = tanggal();
        $query    = mysqli_query($conn, "UPDATE kp set approve_qcstenter = 'TRUE', id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$_GET[kode_kp]'");

        if($query) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di teruskan ke bagian LOGISTIK");
        }

    }

    if(isset($_POST['Reject'])) {

        $kode_kp    = htmlspecialchars($_POST['kode_kp']);
        $keterangan = htmlspecialchars($_POST['keterangan']);
        $id_user    = $_SESSION['user_data']['user_id'];
        $sekarang   = tanggal();

        $query      = mysqli_query($conn, "UPDATE kp set approve_qcstenter = 'REJECT', approve_gudang = 'FALSE', approve_pewarnaan = 'FALSE', approve_pengeringan = 'FALSE', approve_penguapan = 'FALSE', id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$kode_kp'");

        $keterangan = mysqli_query($conn, "INSERT into qc_stenter values('' ,'$kode_kp', '$keterangan', '$sekarang')");

        if($query && $keterangan) {
            header('Location: index.php');
            flashdata('S', "Data berhasil dikembalikan ke bagian ADMINI KANTOR");
        }

    }

?>