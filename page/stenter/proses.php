<?php include('../../config/config.php');

    if(@$_GET['req'] == 'Approve') {
        $id_user  = $_SESSION['user_data']['user_id'];
        $sekarang = tanggal();
        $query    = mysqli_query($conn, "UPDATE kp set approve_stenter = 'TRUE', id_user = '$id_user', diperbarui = '$sekarang' where kode_kp = '$_GET[kode_kp]'");

        if($query) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di teruskan ke bagian QC");
        }

    }

    if(isset($_POST['tambahStenter'])) {

        $kode_kp    = htmlspecialchars($_POST['kode_kp']);
        $temperatur = htmlspecialchars($_POST['temperatur']);
        $kecepatan  = htmlspecialchars($_POST['kecepatan']);
        $press      = htmlspecialchars($_POST['press']);
        $dibuat     = tanggal();
        // var_dump($_POST);
        // die;
        $query    = mysqli_query($conn, "INSERT into stenter values('', '$kode_kp', '$temperatur', '$kecepatan', '$press', '$dibuat')");
        $kp = mysqli_query($conn, "UPDATE kp set approve_stenter = 'PROGRESS' where kode_kp = '$kode_kp'");
        if($query && $kp) {
            header('Location: index.php');
            flashdata('S', "Data berhasil di tambah");
        }

    }

?>