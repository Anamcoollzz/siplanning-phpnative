<?php 
  require_once"../config/config.php";
  unset($_SESSION['user']);
  unset($_SESSION['role']);
  unset($_SESSION['user_data']);
  header("Location: ".base_url('auth/index.php'));
  flashdata('S','Anda berhasil keluar!');
 
?>