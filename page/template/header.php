<?php include('../../config/config.php'); ?>

<?php if(!$_SESSION['user']){ header('Location: '.base_url('auth/login.php'));} ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Creative - Bootstrap 3 Responsive Admin Template">
  <meta name="author" content="GeeksLabs">
  <meta name="keyword" content="Creative, Dashboard, Admin, Template, Theme, Bootstrap, Responsive, Retina, Minimal">
  <link rel="shortcut icon" href="img/favicon.png">

  <title>Blank | Creative - Bootstrap 3 Responsive Admin Template</title>

  <!-- Bootstrap CSS -->
  <link href="<?= base_url('assets/') ?>css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap theme -->
  <link href="<?= base_url('assets/') ?>css/bootstrap-theme.css" rel="stylesheet">
  <!--external css-->
  <!-- font icon -->
  <link href="<?= base_url('assets/') ?>css/elegant-icons-style.css" rel="stylesheet" />
  <link href="<?= base_url('assets/') ?>css/font-awesome.min.css" rel="stylesheet" />
  <!-- Custom styles -->
  <link href="<?= base_url('assets/') ?>css/style.css" rel="stylesheet">
  <link href="<?= base_url('assets/') ?>css/style-responsive.css" rel="stylesheet" />
  <!-- select2 -->
  <link href="<?= base_url('assets/') ?>select2/select2.min.css" rel="stylesheet" />
  <style>
    .p {
      margin-top:15px;
    }
  </style>

  <!-- HTML5 shim and Respond.js IE8 support of HTML5 -->
  <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
      <script src="js/lte-ie7.js"></script>
    <![endif]-->

    <!-- =======================================================
      Theme Name: NiceAdmin
      Theme URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
      Author: BootstrapMade
      Author URL: https://bootstrapmade.com
    ======================================================= -->
</head>

<body>
  <!-- container section start -->
  <section id="container" class="">
    <!--header start-->

    <header class="header dark-bg">
      <div class="toggle-nav">
        <div class="icon-reorder tooltips" data-original-title="Toggle Navigation" data-placement="bottom"><i class="icon_menu"></i></div>
      </div>

      <!--logo start-->
      <a href="<?= base_url()?>" class="logo">Nice <span class="lite">Admin</span></a>
      <!--logo end-->


      <div class="top-nav notification-row">
        <ul class="nav pull-right top-menu">
          <li class="dropdown">
            <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <span class="profile-ava">
                                <img style="width:30px; height:30px;" alt="" src="<?= base_url('assets/img/upload/'.$_SESSION['user_data']['gambar']) ?>">
                            </span>

                        </a>
            <ul class="dropdown-menu extended logout">
              <div class="log-arrow-up"></div>
              <li class="eborder-top">
                <a href="#" data-toggle="modal" data-target="#ModalLogout"><i class="fa fa-sign-out"></i> Logout</a>
              </li>
            </ul>
          </li>
        </ul>
      </div>


    </header>
    <!--header end-->


    <div class="modal fade" id="ModalLogout" tabindex="-1" role="dialog" aria-labelledby="LabelLogout" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="LabelLogout">Keluar
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </h5>
          </div>
          <div class="modal-body">
            <h4>Apakah anda yakin ingin keluar aplikasi?</h4>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
           <a href="<?= base_url('auth/logout.php') ?>" class="btn btn-primary">Keluar</a>
          </div>
        </div>
      </div>
    </div>

    
    <!--sidebar start-->
    <aside>
      <div id="sidebar" class="nav-collapse ">
        <!-- sidebar menu start-->
        <ul class="sidebar-menu">

          <!-- <li class="<?= uri_segment(3) == 'dashboard' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/dashboard') ?>">
              <i class="fa fa-home"></i>
              <span>Dashboard</span>
            </a>
          </li> -->

          <!-- ROOT -->
          <?php if($_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'admin') { ?>
          <li class="<?= uri_segment(3) == 'admin' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/admin') ?>">
              <i class="fa fa-users"></i>
              <span>Pengguna</span>
            </a>
          </li>

          <!-- KANTOR -->
          <?php }elseif($_SESSION['role'] == 'KANTOR' && uri_segment(3) == 'kantor' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'kantor') { ?>
          <li class="<?= uri_segment(4) == 'customer.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor/customer.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data Customer</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data Kartu Produksi</span>
            </a>
          </li>
            
          <li class="<?= uri_segment(4) == 'warna.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor/warna.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data Warna</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'reject_penguapan.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor/reject_penguapan.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Reject Penguapan</span>
            </a>
          </li>
        
          <li class="<?= uri_segment(4) == 'histori_po.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor/histori_po.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Histori PO</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori_po.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor/rekap_kp.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Rekaputulasi KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

          <!-- GUDANG -->
          <?php } elseif($_SESSION['role'] == 'GUDANG' && uri_segment(3) == 'gudang' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'gudang')  { ?>
            <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/gudang') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/gudang/histori.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

          <!-- PEWARNAAN -->
        <?php } elseif ($_SESSION['role'] == 'PEWARNAAN' && uri_segment(3) == 'pewarnaan' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'pewarnaan') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/pewarnaan') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/pewarnaan/histori.php') ?>">
              <i class="fa fa-file-text"></i>
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

          <!-- PENGERINGAN -->
          <?php } elseif ($_SESSION['role'] == 'DRAYER' && uri_segment(3) == 'drayer' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'drayer') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/drayer') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/drayer/histori.php') ?>">
              <i class="fa fa-file-text"></i> 
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

        <!-- PENGUAPAN -->
        <?php } elseif ($_SESSION['role'] == 'SETTING' && uri_segment(3) == 'penguapan' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'penguapan') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/penguapan') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/penguapan/histori.php') ?>">
              <i class="fa fa-file-text"></i> 
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

        <!-- QC PENGUAPAN -->
        <?php } elseif ($_SESSION['role'] == 'QCSETTING' && uri_segment(3) == 'qcpenguapan' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'qcpenguapan') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/qcpenguapan') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/qcpenguapan/histori.php') ?>">
              <i class="fa fa-file-text"></i> 
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

          <!-- QC STENTER -->
        <?php } elseif ($_SESSION['role'] == 'QCSTENTER' && uri_segment(3) == 'qcstenter' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'qcstenter') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/qcstenter') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/qcstenter/histori.php') ?>">
              <i class="fa fa-file-text"></i> 
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

        <!-- LOGISTIK -->
        <?php } elseif ($_SESSION['role'] == 'LOGISTIK' && uri_segment(3) == 'logistik' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'logistik') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/logistik') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/logistik/histori.php') ?>">
              <i class="fa fa-file-text"></i> 
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

         <!-- STENTER -->
         <?php } elseif ($_SESSION['role'] == 'STENTER' && uri_segment(3) == 'stenter' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'stenter') { ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/stenter') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(4) == 'histori.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/stenter/histori.php') ?>">
              <i class="fa fa-file-text"></i> 
              <span>Histori KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>

        <?php } elseif($_SESSION['role'] == 'M_PEWARNAAN' && uri_segment(3) == 'mesin_pewarnaan' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'mesin_pewarnaan') {  ?>
          <li class="<?= uri_segment(4) == '' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/mesin_pewarnaan') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>
        <?php } elseif($_SESSION['role'] == 'M_PENGERINGAN' && uri_segment(3) == 'mesin_pengeringan' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'mesin_pengeringan') {  ?>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>
        <?php } elseif($_SESSION['role'] == 'M_PENGUAPAN' && uri_segment(3) == 'mesin_penguapan' || $_SESSION['role'] == 'ADMIN' && uri_segment(3) == 'mesin_penguapan') {  ?>
          <li class="">
            <a class="" href="#" data-toggle="modal" data-target="#ModalLogout">
              <i class="fa fa-"></i>
              <span>Keluar</span>
            </a>
          </li>
        <?php } ?>

        </ul>
        <!-- sidebar menu end-->
      </div>
    </aside>
    <!--sidebar end-->
    
