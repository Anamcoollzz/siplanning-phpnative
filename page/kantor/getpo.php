<?php
 include('../../config/config.php');
// get the q parameter from URL
$nopo = $_POST["nopo"]; 
      $query = mysqli_query($conn, "SELECT  kp.tanggal_po,customer.nama,customer.id_customer from kp join customer using(id_customer) where kp.no_po = '$nopo'");
      $kp = mysqli_fetch_assoc($query);
      $query2 = mysqli_query($conn, "SELECT nama,id_customer from customer");
       $cust = mysqli_fetch_assoc($query2);

 
// Output "no suggestion" if no hint was found or output correct values
echo json_encode(array(
            "tanggal_po" =>$kp['tanggal_po'], 
            "namacust" =>$kp['nama'], 
            "id_customer" =>$kp['id_customer']
        ));
?>