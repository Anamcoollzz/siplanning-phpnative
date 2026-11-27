<?php   
      include('../template/header.php');

      $code = "SELECT  * FROM kp where id = '$_GET[id]'";
 
      $query = mysqli_query($conn, "SELECT  *, kp.id as id_kp, kumpulan_cup.id as id_kc from kp join customer using(id_customer) join kumpulan_cup using(kode_kp) where kp.id = '$_GET[id]'");
      $kp = mysqli_fetch_assoc($query);
 
  ?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> KP Kantor</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><a href="<?= base_url('kp_kantor') ?>"><i class="icon_documents_alt"></i>KP</a></li>
            <li><i class="icon_pencil-edit"></i>Ubah</li>
          </ol>
        </div>
      </div>

      <?php alert();?>

        <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Form Elements
              </header>

              <div class="panel-body">
                <form class="form-horizontal " method="post" action="proses.php">

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Kode KP</b></label>
                      <input type="hidden" name="id" value="<?= $kp['id_kp'] ?>">
                      <input type="hidden" name="id_kc" value="<?= $kp['id_kc'] ?>">
                      <input type="text" class="form-control" name="kode_kp" value="<?= $kp['kode_kp'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Tanggal KP</b></label>
                      <input type="date" class="form-control" name="tanggal_kp" value="<?= $kp['tanggal_kp'] ?>" required="required" readonly>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Nama Customer</b></label>
                      <select name="id_customer" class="form-control">
                      <?php $customer = mysqli_query($conn, "SELECT * from customer"); foreach($customer as $c) { ?>
                        <option value="<?= $c['id_customer'] ?>" <?= $kp['id_customer'] == $c['id_customer'] ? 'selected' : null ?>><?= $c['nama'] ?></option>
                      <?php } ?>
                      </select>
                      
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>No PO</b></label>
                      <input type="text" class="form-control" name="no_po" value="<?= $kp['no_po'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Tanggal PO</b></label>
                      <input type="date" class="form-control" name="tanggal_po" value="<?= $kp['tanggal_po'] ?>" required="required">
                    </div>
                    <div class="col-sm-2">
                      <label class="col-sm control-label"><b>Estimasi Tanggal Produksi*</b></label>
                      <input type="date" class="form-control" name="tanggal_produksi" value="<?= $kp['tanggal_produksi'] ?>" required="required">
                    </div>
                    <div class="col-sm-2">
                      <label class="col-sm control-label"><b>Jenis Kain</b></label>
                      <input type="text" class="form-control" name="jenis_kain" value="<?= $kp['jenis_kain'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Obat warna*</b></label>
                      <select name="kode_warna" id="" class="form-control">
                      <?php $warna = mysqli_query($conn, "SELECT * from warna"); foreach($warna as $w) { ?>
                        <option value="<?= $w['id'] ?>" <?= $kp['id'] == $w['id'] ? 'selected' : null ?>> <?= $w['kode_warna'] ?>&nbsp; <?= $w['nama_warna'] ?> </option>
                      <?php } ?>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Handfeel*</b></label>
                      <select name="handfeel" id="pilih_handfeel" class="form-control">
                      <?php $handfeel = mysqli_query($conn, "SELECT * from handfeel"); foreach($handfeel as $h) { ?>
                        <option value="<?= $h['kode_handfeel'] ?>" <?= $kp['handfeel'] == $h['kode_handfeel'] ? 'selected' : null ?>> <?= $h['kode_handfeel'] ?> </option>
                      <?php } ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Lebar kain*</b></label>
                      <input type="text" class="form-control" name="lebar_kain" value="<?= $kp['lebar_kain'] ?>" required="required">
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Gramasi</b></label>
                      <input type="text" class="form-control" name="gramasi"  value="<?= $kp['gramasi'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Keterangan</label>
                      <textarea class="form-control" name="keterangan">
                        <?= $kp['keterangan'] ?>
                      </textarea>
                    </div>
                  </div>
                  
                  <table>
                    <tr>
                      <th style="text-align: center;">Cup A</th>
                      <th style="text-align: center;">Cup B</th>
                      <th style="text-align: center;">Cup C</th>
                      <th style="text-align: center;">Cup D</th>
                      <th style="text-align: center;">Cup E</th>
                    </tr>
                    <tr>
                      <td>
                        <?php $query_a = mysqli_query($conn, "SELECT * from cup_a where kode_cup_single_a = '$kp[kode_cup_single_a]'");
                         foreach ($query_a as $a) { ?>
                        
                        <input type="hidden" name="row[]" value="<?= $a['kode_cup_single_a'] ?>">
                        <input type="hidden" name="id_a[]" value="<?= $a['id'] ?>">
                        <input type="text" class="form-control" name="cup_a[]" value="<?= $a['isi_cup_a'] ?>"><?php } ?>
                      </td>
                      <td>
                        <?php $query_b = mysqli_query($conn, "SELECT * from cup_b where kode_cup_single_b = '$kp[kode_cup_single_b]'");
                         foreach ($query_b as $b) { ?>
                        <input type="hidden" name="id_b[]" value="<?= $b['id'] ?>">
                        <input type="text" class="form-control" name="cup_b[]" value="<?= $b['isi_cup_b'] ?>">
                        <?php } ?>
                      </td>
                      <td>
                        <?php $query_c = mysqli_query($conn, "SELECT * from cup_c where kode_cup_single_c = '$kp[kode_cup_single_c]'");
                         foreach ($query_c as $c) { ?>
                        <input type="hidden" name="id_c[]" value="<?= $c['id'] ?>">
                        <input type="text" class="form-control" name="cup_c[]" value="<?= $c['isi_cup_c'] ?>">
                        <?php } ?>
                      </td>
                      <td>
                        <?php $query_d = mysqli_query($conn, "SELECT * from cup_d where kode_cup_single_d = '$kp[kode_cup_single_d]'");
                         foreach ($query_d as $d) { ?>
                        <input type="hidden" name="id_d[]" value="<?= $d['id'] ?>">
                        <input type="text" class="form-control" name="cup_d[]" value="<?= $d['isi_cup_d'] ?>">
                        <?php } ?>
                      </td>
                      <td>
                        <?php $query_e = mysqli_query($conn, "SELECT * from cup_e where kode_cup_single_e = '$kp[kode_cup_single_e]'");
                         foreach ($query_e as $e) { ?>
                        <input type="hidden" name="id_e[]" value="<?= $e['id'] ?>">
                        <input type="text" class="form-control" name="cup_e[]" value="<?= $e['isi_cup_e'] ?>">
                        <?php } ?>
                      </td>  
                    </tr>
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="edit" class="btn btn-success" style="margin-left: 50px;">Simpan</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      </section>
    </section>

<?php   include('../template/footer.php'); ?>