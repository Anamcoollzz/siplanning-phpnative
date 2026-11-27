<?php include('../../config/config.php'); ?>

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

  <style>
    .p {
      margin-top:10px;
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
      <a href="<?= base_url('page/admin/root/index.php')?>" class="logo">Nice <span class="lite">Admin</span></a>
      <!--logo end-->


      <div class="top-nav notification-row">
        <!-- notificatoin dropdown start-->
        <ul class="nav pull-right top-menu">

 
          <!-- user login dropdown start-->
          <!-- user login dropdown end -->
        </ul>
        <!-- notificatoin dropdown end-->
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


<header class="header dark-bg">
      <a href="<?= base_url() ?>" class="logo">Welcome <span class="lite">To PT Hobby Sentosa</span></a>
      <div class="top-nav notification-row">
        <ul class="nav pull-right top-menu">
        </ul>
      </div>      
    </header>

      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"> Selamat Datang </h3>
          </div>
        </div>

          
        <div class="row">
          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <a href="<?= base_url('page/kantor/') ?>" target="_blank">
              <div class="info-box blue-bg">
                <i class="icon_document_alt"></i>
                <div class="count">Kantor</div>
              </div>
            </a>
          </div>

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
          <a href="<?= base_url('page/gudang/') ?>" target="_blank">
              <div class="info-box brown-bg">
                <i class="icon_document_alt"></i>
                <div class="count">Gudang</div>
              </div>
            </a>
          </div>

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <a href="<?= base_url('page/pewarnaan/') ?>" target="_blank">
              <div class="info-box dark-bg">
                <i class="icon_document_alt"></i>
                <div class="count">Produksi</div>
              </div>
            </a>
          </div>

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <a href="<?= base_url('page/stenter/') ?>" target="_blank">
            <div class="info-box yellow-bg">
              <i class="icon_document_alt"></i>
              <div class="count">QC</div>
              </div>
              </a>
            </div>

          <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <a href="<?= base_url('page/logistik/') ?>" target="_blank">
            <div class="info-box green-bg">
              <i class="icon_document_alt"></i>
              <div class="count">Logistik</div>
              </div>
              </a>
            </div>

          <!--/.col-->
          </div>

      </section>  



