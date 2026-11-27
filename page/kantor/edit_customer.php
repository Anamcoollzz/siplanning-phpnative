<?php 
    include('../template/header.php');
    $customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from customer where id_customer = '$_GET[id_customer]'"));
?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> Kantor</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>Customer</li>
            <li><i class="icon_plus"></i>Ubah Customer</li>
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
                  <input type="hidden" name="id_customer" value="<?=$customer['id_customer']?>">
                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Nama Customer*</b></label>
                      <input type="text" class="form-control" name="nama_customer" value="<?= $customer['nama'] ?>" required="required">
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Nomor Telepon*</b></label>
                      <input type="text" class="form-control" name="nomor_telepon" value="<?= $customer['no_telp'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Alamat*</b></label>
                      <textarea name="alamat" id="" cols="30" rows="5" class="form-control"><?= $customer['alamat'] ?></textarea>
                    </div>
                  </div>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="Ubah_customer" class="btn btn-success" style="margin-left: 50px;">Tambah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      </section>
    </section>

<?php   include('../template/footer.php'); ?>