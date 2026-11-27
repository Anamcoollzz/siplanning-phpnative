<?php include('../config/config.php');
  if(isset($_SESSION['user'])) {
    header("Location: ".base_url());
  } else if(@$_SESSION['user']){
    header("Location: ".base_url());
  } else {
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Creative - Bootstrap 3 Responsive Admin Template">
  <meta name="author" content="GeeksLabs">
  <meta name="keyword" content="Creative, Dashboard, Admin, Template, Theme, Bootstrap, Responsive, Retina, Minimal">
  <link rel="shortcut icon" href="<?= base_url('assets/') ?>img/favicon.png">

  <title>Login Page 2 | Creative - Bootstrap 3 Responsive Admin Template</title>

  <!-- Bootstrap CSS -->
  <link href="<?= base_url('assets/') ?>css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap theme -->
  <link href="<?= base_url('assets/') ?>css/bootstrap-theme.css" rel="stylesheet">
  <!--external css-->
  <!-- font icon -->
  <link href="<?= base_url('assets/') ?>css/elegant-icons-style.css" rel="stylesheet" />
  <link href="<?= base_url('assets/') ?>css/font-awesome.css" rel="stylesheet" />
  <!-- Custom styles -->
  <link href="<?= base_url('assets/') ?>css/style.css" rel="stylesheet">
  <link href="<?= base_url('assets/') ?>css/style-responsive.css" rel="stylesheet" />

  <!-- HTML5 shim and Respond.js IE8 support of HTML5 -->
  <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->

    <!-- =======================================================
      Theme Name: NiceAdmin
      Theme URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
      Author: BootstrapMade
      Author URL: https://bootstrapmade.com
    ======================================================= -->
</head>

<body class="login-img3-body">

  <div class="container">

    <form class="login-form" action="" method="post">
      <div class="login-wrap">
        <p class="login-img"><i class="icon_lock_alt"></i></p>

       
          <?php if(isset($_POST['login'])) {
            $user = trim(mysqli_real_escape_string($conn, $_POST['username']));
            $pass = trim(mysqli_real_escape_string($conn, $_POST['password']));
            
            if($user != '' && $pass != '') {
              
              $role = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from user where username = '$user' and user.password = '$pass'"));
              if(@$role['username'] == $user && @$role['password'] == $pass) {
                $sql_login = TRUE;
              }else {
                $sql_login = FALSE;
              }

            } else {
              $sql_login = FALSE;
            }

          // var_dump($role);die;
              if($sql_login > 0) {
                  $_SESSION['user'] = $user;
                  $_SESSION['role'] = $role["role"];
                  $_SESSION['user_data'] = $role;
                  // var_dump($_SESSION['role']);
                  // die;
                  header("Location: ".base_url());
                } else { ?>
                 <div class="form-group">
                      <div class="col-lg">
                        <div class="alert alert-danger alert-dismissable" role="alert">
                          <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>  
                          <span class="glyphicon glyphicon-exclcamatiion-sign" aria-hidden="true" ></span>
                          <strong>Login Gagal</strong> Username / Passwor Salah
                        </div>
                      </div>
                 </div>
          <?php } } ?>
       
       <?php alert() ?>
        <div class="input-group">
          <span class="input-group-addon"><i class="icon_profile"></i></span>
          <input type="text" name="username" class="form-control" placeholder="Username" autofocus required>
        </div>
        <div class="input-group">
          <span class="input-group-addon"><i class="icon_key_alt"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <br>
 
          <button class="btn btn-primary btn-lg btn-block" type="submit" name="login">Login</button>
        
      </div>
    </form>

  </div>


</body>

</html>

<?php } ?>
