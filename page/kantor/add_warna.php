<?php 
    include('../template/header.php');
  // var_dump($_POST);die;
?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>Warna</li>
            <li><i class="icon_plus"></i>Tambah Warna</li>
          </ol>
        </div>
      </div>


        <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Form Elements

              </header>

              <?php alert() ?>
              
              <div class="panel-body">
                <form class="form-horizontal " method="post" action="proses.php">
                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Kode Warna*</b></label>
                      <input type="text" class="form-control" name="kode_warna" value="<?= @$_GET['kode_warna'] ?>" required="required" autofocus>
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Nama Warna*</b></label>
                      <input type="text" class="form-control" name="nama_warna" value="<?= @$_GET['nama_warna'] ?>" required="required" autofocus>
                    </div>
                  </div>
                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="Tambah_warna" class="btn btn-success" style="margin-left: 50px;">Tambah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      <!-- </section> -->
    <!-- </section> -->

<?php   include('../template/footer.php'); ?>