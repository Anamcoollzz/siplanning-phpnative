<?php include('../template/header.php');
        $query_kp = mysqli_query($conn, "SELECT *, kp.id as id_kp, kp.kode_kp as kp_kode from kp join customer using(id_customer) 
        inner join kumpulan_cup on kumpulan_cup.kode_kp = kp.kode_kp where approve_kantor = 'TRUE' and approve_gudang = 'TRUE' 
        and approve_pewarnaan !='TRUE' and dihapus = 'FALSE' and kp.id = '$_GET[id]' order by diperbarui desc");
        $kp = mysqli_fetch_array($query_kp);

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
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Jumlah roll*</b></label>
                      <input type="hidden" name="total_roll" value="<?= $total_roll ?>">
                      <input type="text" class="form-control" name="total_roll" value="<?= $total_roll ?>" required="required" disabled>
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Jumlah KG*</b></label>
                      <input type="hidden" name="total_berat" value="<?= $total_berat ?>">
                      <input type="text" class="form-control" name="total_berat" value="<?= $total_berat ?>" required="required" disabled>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Mesin*</b></label>
                      <!-- <input type="text" class="form-control" name="mesin"  required="required" autofocus> -->
                      <select name="mesin" class="form-control pilihMesinPewarnaan" required>
                          <option value="" hidden>Pilih mesin</option>
                          <option>PEWARNAAN</option>
                          <option>PENGUAPAM</option>
                          <option>PENGERINGAN</option>
                      </select>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Proses awal*</b></label>
                      <input type="text" class="form-control" name="proses_awal" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Kode warna*</b></label>
                        <input type="text" class="form-control" name="warna" value=<?= $kp["kode_warna"] ?> disabled>
                        <input type="hidden" class="form-control" name="warna" value=<?= $kp["kode_warna"] ?>>
                      </select>
                    </div>
                  </div>
                  
                  <div class="form-group">
                      
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Waktu mulai*</b></label>
                      <input type="time" class="form-control" name="waktu_mulai" required="required">
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>WAktu berakhir*</b></label>
                      <input type="time" class="form-control" name="waktu_berakhir" required="required">
                    </div>
                  </div>
                    
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="tambahWarna" class="btn btn-success" style="margin-left: 50px;">Simpan</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

        </section>
    </section>


    <?php include('../template/footer.php'); ?>