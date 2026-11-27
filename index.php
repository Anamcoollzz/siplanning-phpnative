  <?php 
  require_once"config/config.php";

    // switch($_SESSION['role']) {
    //   case 'ADMIN'        : header("Location: ".base_url('page/root')); break;
    //   case 'KANTOR'       : header("Location: ".base_url('page/kantor')); break;
    //   case 'GUDANG'       : header("Location: ".base_url('page/gudang')); break;
    //   case 'DRAYER'       : header("Location: ".base_url('page/drayer')); break;
    //   case 'STENTER'      : header("Location: ".base_url('page/stenter')); break;
    //   case 'SETTING'      : header("Location: ".base_url('page/setting')); break;
    //   case 'QCSETTING'    : header("Location: ".base_url('page/qcsetting')); break;
    //   case 'QCSTENTER'    : header("Location: ".base_url('page/qcstenter')); break;
    //   case 'LOGISTIK'     : header("Location: ".base_url('page/logistik')); break;
    //   case 'PEWARNAAN'    : header("Location: ".base_url('page/pewarnaan')); break;
    //   case 'M_PEWARNAAN'  : header("Location: ".base_url('page/mesin_pewarnaan')); break;
    //   case 'M_PENGERINGAN': header("Location: ".base_url('page/mesin_pengeringan')); break;
    //   case 'M_PENGUAPAN'  : header("Location: ".base_url('page/mesin_penguapan')); break;
    //        default        : header("Location: ".base_url('auth/login.php')); break;
    // }

    if($_SESSION['role'] == 'ADMIN') {
      header("Location: ".base_url('page/root')); 
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'KANTOR') {
      header("Location: ".base_url('page/kantor'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'GUDANG') {
      header("Location: ".base_url('page/gudang'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'DRAYER') {
      header("Location: ".base_url('page/drayer'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'PEWARNAAN') {
      header("Location: ".base_url('page/pewarnaan'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'SETTING') {
      header("Location: ".base_url('page/penguapan'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'QCSETTING') {
      header("Location: ".base_url('page/qcpenguapan'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'LOGISTIK') {
      header("Location: ".base_url('page/logistik'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'PEWARNAAN') {
      header("Location: ".base_url('page/pewarnaan'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'M_PEWARNAAN') {
      header("Location: ".base_url('page/mesin_pewarnaan'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'M_PENGERINGAN') {
      header("Location: ".base_url('page/mesin_pengeringan'));
    } else if ($_SESSION['role'] == 'ADMIN' || $_SESSION['role'] == 'M_PENGUAPAN') {
      header("Location: ".base_url('page/mesin_penguapan'));
    } else { 
      header("Location: ".base_url('auth/index.php'));
	}
  

?>