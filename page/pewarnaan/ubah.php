<?php include('../template/header.php'); 
    $kp = mysqli_fetch_array(mysqli_query($conn, "SELECT *, pewarnaan.id as id_pewarnaan from pewarnaan inner join kp on pewarnaan.kode_kp = kp. kode_kp where kp.id = '$_GET[id]'"));
?>
    
    <section id="main-content">
        <section class="wrapper">
            <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header"><i class="icon_documents_alt"></i> Pewarnaan</h3>
                <ol class="breadcrumb">
                <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
                <li><i class="icon_documents_alt"></i>Pewarnaan</li>
                </ol>
            </div>
            </div>

            <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Form tambah kp pengguna

              </header>
              <?php alert() ?>
              <div class="panel-body">
                <form enctype="multipart/form-kp" class="form-horizontal " method="post" action="proses.php">

                  <div class="form-group">
                    <div class="col-sm-4">
                    <input type="hidden" name="id_pewarnaan" value="<?= $kp['id_pewarnaan'] ?>" required="required">
                      <label class="col-sm control-label"><b>Kode KP*</b></label>
                      <input type="hidden" name="kode_kp" value="<?= $kp['kode_kp'] ?>" required="required">
                      <input type="text" class="form-control" name="kode_kp" value="<?= $kp['kode_kp'] ?>" disabled>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Customer*</b></label>
                      <input type="hidden" name="customer" value="<?= $kp['nama_customer'] ?>" required="required">
                      <input type="text" class="form-control" name="customer" value="<?= $kp['nama_customer'] ?>" disabled>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Jenis kain*</b></label>
                      <input type="hidden" name="jenis_kain"  value="<?= $kp['jenis_kain'] ?>" required="required">
                      <input type="text" class="form-control" name="jenis_kain"  value="<?= $kp['jenis_kain'] ?>" disabled>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Jumlah roll*</b></label>
                      <input type="hidden" name="total_roll"value="<?= $kp['jumlah_roll'] ?>">
                      <input type="text" class="form-control" name="total_roll" value="<?= $kp['jumlah_roll'] ?>" required="required" disabled>
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Jumlah KG*</b></label>
                      <input type="hidden" name="total_berat" value="<?= $kp['jumlah_berat'] ?>">
                      <input type="text" class="form-control" name="total_berat" value="<?= $kp['jumlah_berat'] ?>" required="required" disabled>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Mesin*</b></label>
                      <!-- <input type="text" class="form-control" name="mesin" value="<?= $kp['mesin'] ?>"  required="required" autofocus> -->
                      <select name="mesin" class="form-control" required>
                          <option value="" hidden>Pilih mesin</option>
                          <?php $mesin = mysqli_query($conn, "SELECT * from mesin"); foreach($mesin as $m) { ?>
                            <option value="<?= $m['kode_mesin'] ?>" <?= $kp['mesin'] == $m['kode_mesin'] ? 'selected' : null ?> ><?= $m['kode_mesin'] ?></option>
                          <?php } ?>
                      </select>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Proses awal*</b></label>
                      <input type="text" class="form-control" name="proses_awal" value="<?= $kp['proses_awal'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Proses akhir*</b></label>
                      <input type="text" class="form-control" name="proses_akhir" value="<?= $kp['proses_akhir'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Warna*</b></label>
                      <!-- <input type="text" class="form-control" name="warna" value="<?= $kp['warna'] ?>" required="required"> -->
                      <select name="warna" id="" class="form-control">
                            <option value="" hidden>Pilih warna</option>
                        <?php $warna = mysqli_query($conn, "SELECT * from warna"); foreach($warna as $w) { ?>
                        <option value="<?= $w['kode_warna'] ?>" <?= $kp['warna'] == $m['kode_warna'] ? 'selected' : null ?> > <?= $w['kode_warna'] ?> </option>
                      <?php } ?>
                      </select>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Waktu mulai*</b></label>
                      <input type="time" class="form-control" name="waktu_mulai" value="<?= $kp['waktu_mulai'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>WAktu berakhir*</b></label>
                      <input type="time" class="form-control" name="waktu_berakhir" value="<?= $kp['waktu_berakhir'] ?>" required="required">
                    </div>
                  </div>
                    
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="ubah" class="btn btn-success" style="margin-left: 50px;">Simpan</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

        </section>
    </section>


    <?php include('../template/footer.php'); ?>