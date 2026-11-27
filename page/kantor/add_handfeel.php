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
            <li><i class="icon_documents_alt"></i>Handfeel</li>
            <li><i class="icon_plus"></i>Tambah Handfeel</li>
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
                <input type="hidden" name="jumlah_data" value="<?= $_GET['jumlah_data'] ?>">
                  <div class="form-group">
                    <div class="col-sm-12">
                      <label class="col-sm control-label"><b>Kode Handfeel*</b></label>
                      <input type="text" class="form-control" name="kode_handfeel" value="<?= @$_GET['kode_handfeel'] ?>" required="required" autofocus>
                    </div>
                  </div>

                  <table>
                    <tr>
                      <th style="text-align: center;">Nama Bahan*</th>
                      <th style="text-align: center;">Berat</th>
                      <th style="text-align: center;">Satuan</th>
                    </tr>
                    <input type="hidden" name="jumlah_data" value="<?= $_GET['jumlah_data'] ?>">
                    <?php for($i = 1; $i <= $_GET['jumlah_data']; $i++) { ?>
                    <tr>
                      <td>
                        <input type="text" class="form-control" name="nama_bahan-<?= $i ?>" placeholder="<?= 'Nama bahan '.$i ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="berat-<?= $i ?>">
                      </td>
                      <td>
                            <select name="satuan-<?= $i ?>" class="form-control">
                                <option value="gr">gr</option>
                                <option value="kg">KG</option>
                                <option value="liter">Liter</option>
                            </select>
                      </td>
                    </tr>
                  <?php } ?>
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="tambah_handfeel" class="btn btn-success" style="margin-left: 50px;">Tambah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      <!-- </section> -->
    <!-- </section> -->

<?php   include('../template/footer.php'); ?>