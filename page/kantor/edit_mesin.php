<?php 
    include('../template/header.php');
    $mesin = mysqli_fetch_array(mysqli_query($conn, "SELECT * from mesin where id = '$_GET[id]'"));
?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>Mesin</li>
            <li><i class="icon_plus"></i>Ubah Mesin</li>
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
                <input type="hidden" value="<?= $mesin['id']?>" name="id">
                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Kode Mesin*</b></label>
                      <input type="hidden" name="kode_lama" value="<?= $mesin['kode_mesin'] ?>">
                      <input type="text" class="form-control" name="kode_mesin" value="<?= $mesin['kode_mesin'] ?>" required="required" >
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Divisi*</b></label>
                      <select name="divisi" id="" class="form-control">
                        <option value="PEWARNAAN">PEWARNAAN</option>
                        <option value="PENGERINGAN">PENGERINGAN</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="ubah_mesin" class="btn btn-success" style="margin-left: 50px;">Simpan</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      <!-- </section> -->
    <!-- </section> -->

<?php   include('../template/footer.php'); ?>