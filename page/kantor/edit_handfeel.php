<?php 
    include('../template/header.php');
    $handfeel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from handfeel where id = '$_GET[id]'"));
    
?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> KANTOR</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>handfeel</li>
            <li><i class="icon_plus"></i>Tambah handfeel</li>
          </ol>
        </div>
      </div>


        <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Form Elements

              </header>

              <?php alert();?>
              
              <div class="panel-body">
                <form class="form-horizontal " method="post" action="proses.php">
                <input type="hidden" name="id_handfeel" value="<?= $handfeel['id'] ?>">
                  <div class="form-group">
                    <div class="col-sm-12">
                      <label class="col-sm control-label"><b>Kode handfeel*</b></label>
                      <input type="text" class="form-control" name="kode_handfeel" value="<?= $handfeel['kode_handfeel'] ?>" required="required" readonly>
                    </div>
                  </div>

                  <table>
                    <tr>
                      <th style="text-align: center;">Nama Bahan*</th>
                      <th style="text-align: center;">Berat</th>
                      <th style="text-align: center;">Satuan</th>
                    </tr>
                    <?php $komposisi = mysqli_query($conn, "SELECT * from komposisi_handfeel where kode_handfeel = '$handfeel[kode_handfeel]'");
                    foreach($komposisi as $k) { ?>
                        <input type="hidden" name="id_komposisi[]" value="<?= $k['id'] ?>">
                    <tr>
                      <td>
                        <input type="text" class="form-control" name="nama_bahan[]" value="<?= $k['nama_bahan'] ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="berat[]" value="<?= $k['berat'] ?>">
                      </td>
                      <td>
                            <select name="satuan[]" class="form-control">
                                <option value="gr" <?= $k['satuan'] == 'gr' ? 'selected' : null ?>>gr</option>
                                <option value="kg" <?= $k['satuan'] == 'kg' ? 'selected' : null ?>>KG</option>
                                <option value="liter" <?= $k['satuan'] == 'liter' ? 'selected' : null ?>>Liter</option>
                            </select>
                      </td>
                    </tr>
                  <?php } ?>
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="Ubah_handfeel" class="btn btn-success" style="margin-left: 50px;">Simpan</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      <!-- </section> -->
    <!-- </section> -->

<?php   include('../template/footer.php'); ?>