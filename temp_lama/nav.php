
    <header class="header dark-bg">
      <div class="toggle-nav">
        <div class="icon-reorder tooltips" data-original-title="Toggle Navigation" data-placement="bottom"><i class="icon_menu"></i></div>
      </div>
      <a href="index.html" class="logo">Nice <span class="lite">Admin</span></a>

      <div class="top-nav notification-row">
        <ul class="nav pull-right top-menu">
          <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="dropdown-toggle">
                            <span class="profile-ava">
                                <img height="30px" width="auto" alt="" src="<?= base_url('assets') ?>/img/upload/default.jpg">
                            </span>
                            <span class="username"><?= $_SESSION['user'] ?></span>
                            <!-- <b class="caret"></b> -->
                        </a>
            <ul class="dropdown-menu extended logout">
              <div class="log-arrow-up"></div>
              <li class="eborder-top">
                <a href="#"><i class="icon_profile"></i> My Profile</a>
              </li>
            
              <li>
                <a href="<?= base_url('auth/logout.php') ?>"><i class="icon_key_alt"></i> Log Out</a>
              </li>
             
            </ul>
          </li>
        </ul>
      </div>   

    </header>
