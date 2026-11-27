<?php 
    include('../template/header.php');

?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>Mesin</li>
            <li><i class="icon_plus"></i>Tambah Mesin</li>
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
                      <label class="col-sm control-label"><b>Kode Mesin*</b></label>
                      <input type="text" class="form-control" name="kode_mesin" value="<?= @$_GET['kode_mesin'] ?>" required="required" autofocus>
                    </div>
                    <div class="col-sm-6">
                    <label class="col-sm control-label"><b>Divisi*</b></label>
                      <select name="divisi" id="" class="form-control">
                        <option value="PEWARNAAN">PEWARNAAN</option>
                        <option value="PENGERINGAN">PENGERINGAN</option>
                        <option value="PENGUAPAN">PENGUAPAN</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="tambah_mesin" class="btn btn-success" style="margin-left: 50px;">Tambah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      <!-- </section> -->
    <!-- </section> -->

<?php   include('../template/footer.php'); ?>