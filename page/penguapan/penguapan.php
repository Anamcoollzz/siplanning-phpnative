<?php include('../template/header.php'); 
        $kp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from kp JOIN customer using(id_customer) join kumpulan_cup using(kode_kp) where kp.kode_kp = '$_GET[kode_kp]' order by kp.diperbarui desc"));

        $t_cup_a = mysqli_fetch_array(mysqli_query($conn, "SELECT sum(isi_cup_a) as total_cup_a, count(isi_cup_a) as total_roll_a from cup_a where kode_cup_single_a = '$kp[kode_cup_single_a]'"));
        
        $b = mysqli_query($conn, "SELECT sum(isi_cup_b) as total_cup_b, count(isi_cup_b) as total_roll_b from cup_b where kode_cup_single_b = '$kp[kode_cup_single_b]'");
        $t_cup_b = mysqli_fetch_array($b);

        $t_cup_c = mysqli_fetch_array(mysqli_query($conn, "SELECT sum(isi_cup_c) as total_cup_c, count(isi_cup_c) as total_roll_c from cup_c where kode_cup_single_c = '$kp[kode_cup_single_c]'"));

        $t_cup_d = mysqli_fetch_array(mysqli_query($conn, "SELECT sum(isi_cup_d) as total_cup_d, count(isi_cup_d) as total_roll_d from cup_d where kode_cup_single_d = '$kp[kode_cup_single_d]'"));

        $t_cup_e = mysqli_fetch_array(mysqli_query($conn, "SELECT sum(isi_cup_e) as total_cup_e, count(isi_cup_e) as total_roll_e from cup_e where kode_cup_single_e = '$kp[kode_cup_single_e]'"));

        $total_roll = $t_cup_a['total_roll_a']+$t_cup_b['total_roll_b']+$t_cup_c['total_roll_c']+$t_cup_d['total_roll_d']+$t_cup_e['total_roll_e'];

        $total_berat = $t_cup_a['total_cup_a']+$t_cup_b['total_cup_b']+$t_cup_c['total_cup_c']+$t_cup_d['total_cup_d']+$t_cup_e['total_cup_e'];
?>
    
    
    <section id="main-content">
        <section class="wrapper">
            <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header"><i class="icon_documents_alt"></i> Penguapan</h3>
                <ol class="breadcrumb">
                <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
                <li><i class="icon_documents_alt"></i>Penguapan</li>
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
                      <label class="col-sm control-label"><b>Kode KP*</b></label>
                      <input type="hidden" name="kode_kp" value="<?= $kp['kode_kp'] ?>" required="required">
                      <input type="text" class="form-control" name="kode_kp" value="<?= $kp['kode_kp'] ?>" disabled>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Customer*</b></label>
                      <input type="hidden" name="customer" value="<?= $kp['nama'] ?>" required="required">
                      <input type="text" class="form-control" name="customer" value="<?= $kp['nama'] ?>" disabled>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Jenis kain*</b></label>
                      <input type="hidden" name="jenis_kain"  value="<?= $kp['jenis_kain'] ?>" required="required">
                      <input type="text" class="form-control" name="jenis_kain"  value="<?= $kp['jenis_kain'] ?>" disabled>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Jumlah roll*</b></label>
                      <input type="hidden" name="total_roll" value="<?= $total_roll ?>">
                      <input type="text" class="form-control" name="total_roll" value="<?= $total_roll ?>" required="required" disabled>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Jumlah KG*</b></label>
                      <input type="hidden" name="total_berat" value="<?= $total_berat ?>">
                      <input type="text" class="form-control" name="total_berat" value="<?= $total_berat ?>" required="required" disabled>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Mesin*</b></label>
                      <!-- <input type="text" class="form-control" name="mesin"  required="required" autofocus> -->
                      <select name="mesin" class="form-control pilihMesinPenguapan" required>
                          <option value="" hidden>Pilih mesin</option>
                          <option>PEWARNAAN</option>
                          <option>PENGUAPAN</option>
                          <option>PENGERINGAN</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Temperatur*</b></label>
                      <input type="text" class="form-control" name="temperatur" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Kecepatan*</b></label>
                        <input type="text" class="form-control" name="kecepatan" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Press*</b></label>
                        <input type="text" class="form-control" name="press" required="required">
                    </div>
                  </div>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="tambahPengeringan" class="btn btn-success" style="margin-left: 50px;">Simpan</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

        </section>
    </section>


    <?php include('../template/footer.php'); ?>