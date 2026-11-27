<?php 
    include('../template/header.php');

?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> Kantor</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>Customer</li>
            <li><i class="icon_plus"></i>Tambah Customer</li>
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
                      <label class="col-sm control-label"><b>Nama Customer*</b></label>
                      <input type="text" class="form-control" name="nama_customer" value="<?= @$_GET['nama_customer'] ?>" required="required">
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Nomor Telepon*</b></label>
                      <input type="text" class="form-control" name="nomor_telepon" value="<?= @$_GET['nomor_telepon'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Alamat*</b></label>
                      <textarea name="alamat" id="" cols="30" rows="5" class="form-control"></textarea>
                    </div>
                  </div>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="Tambah_customer" class="btn btn-success" style="margin-left: 50px;">Tambah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      </section>
    </section>

<?php   include('../template/footer.php'); ?>