
    <!--sidebar start-->
    <aside>
      <div id="sidebar" class="nav-collapse ">
        <!-- sidebar menu start-->
        <ul class="sidebar-menu">

          <li class="<?= uri_segment(2) == 'dashboard' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/dashboard') ?>">
              <i class="fa fa-home"></i>
              <span>Dashboard</span>
            </a>
          </li>
          <!-- ROOT -->
          <?php if($_SESSION['role'] == 'ADMIN') { ?>
          <li class="<?= uri_segment(2) == 'kantor' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data PO</span>
            </a>
          </li>
          <li class="<?= uri_segment(2) == 'gudang' && uri_segment(3) == null ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/gudang') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
          <li class="<?= uri_segment(2) == 'user' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/user') ?>">
              <i class="fa fa-users"></i>
              <span>Pengguna</span>
            </a>
          </li>
          <!-- KANTOR -->
          <?php }elseif($_SESSION['role'] == 'KANTOR') { ?>
            <li class="<?= uri_segment(2) == 'kantor' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/kantor') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data PO</span>
            </a>
          </li>
          <!-- GUDANG -->
          <?php } elseif($_SESSION['role'] == 'GUDANG')  { ?>
            <li class="<?= uri_segment(2) == 'gudang' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/gudang') ?>">
              <i class="fa fa-file-text"></i>
              <span>Data KP</span>
            </a>
          </li>
        <?php } ?>
        <li class="<?= uri_segment(3) == 'arsip.php' ? 'active' : null ?>">
            <a class="" href="<?= base_url('page/gudang/arsip.php') ?>">
              <i class="fa fa-archive"></i>
              <span>Arsip</span>
            </a>
          </li>
          <li class="">
           <a href="#" data-toggle="modal" data-target="#ModalLogout">
            <i class="fa fa-sign-out"></i> 
            <span>Keluar</span>
          </a>
        </li>
          
        </ul>
        <!-- sidebar menu end-->
      </div>
    </aside>
    <!--sidebar end-->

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