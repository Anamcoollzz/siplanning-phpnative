<?php 
    include('../../config/config.php');
    if(isset($_POST['KirimanDariMesin'])) {
        
        // var_dump($_REQUEST);die;
        $kode_kp = $_POST['kode_kp'];
        $query_pewarnaan = mysqli_query($conn, "UPDATE pewarnaan set pewarnaan.status = 'FINISH', proses_akhir = '$_POST[proses_akhir]' where kode_kp = '$kode_kp'");

        if($query_pewarnaan) {
            header('Location: index.php');
            flashdata('S', 'Data berhasil diteruskan');
        }
    }