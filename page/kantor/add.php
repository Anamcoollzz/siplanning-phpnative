<?php 
    include('../template/header.php');

?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="icon_documents_alt"></i> KP Kantor</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="<?= base_url() ?>">Home</a></li>
            <li><i class="icon_documents_alt"></i>KP</li>
            <li><i class="icon_plus"></i>Tambah</li>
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
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Kode KP*</b></label>
                      <input type="text" class="form-control" name="kode_kp" value="<?= @$_GET['kode_kp'] ?>" required="required" autofocus>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Tanggal KP*</b></label>
                      <input type="date" class="form-control" name="tanggal_kp" value="<?= date('Y-m-d') ?>" required="required" readonly>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Nama Customer*</b></label>
                      <select name="id_customer" class="pilihCustomer form-control" required>
                          <option hidden="hidden" value="">--</option>
                          <option value="">Pilih Customer</option>
                          <?php $customer = mysqli_query($conn, "SELECT * from customer"); foreach($customer as $c) : ?>
                            <option value="<?= $c['id_customer'] ?>"><?= $c['nama'] ?></option>
                          <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>No PO*</b></label>
                      <input type="text" class="form-control" id="no_po" name="no_po" value="<?= @$_GET['no_po'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label"><b>Tanggal PO*</b></label>
                      <input type="date" class="form-control" id="tanggal_po" name="tanggal_po" value="" value="<?= @$_GET['tanggal_po'] ?>"  required="required">
                    </div>
                    <div class="col-sm-2">
                      <label class="col-sm control-label"><b>Estimasi Tanggal Produksi*</b></label>
                      <input type="date" class="form-control" name="tanggal_produksi" value="<?= date('Y-m-d') ?>" value="<?= @$_GET['tanggal_produksi'] ?>"  required="required">
                    </div>
                    <div class="col-sm-2">
                      <label class="col-sm control-label"><b>Jenis Kain*</b></label>
                      <input type="text" class="form-control" name="jenis_kain" value="<?= @$_GET['jenis_kain'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Kode warna*</b></label>
                      <select name="kode_warna" id="pilih_warna" class="form-control">
                      <?php $warna = mysqli_query($conn, "SELECT * from warna"); foreach($warna as $w) { ?>
                        <option value="<?= $w['id'] ?>"> <?= $w['kode_warna'] ?> &nbsp;<?= $w['nama_warna'] ?> </option>
                      <?php } ?>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Handfeel*</b></label>
                      <input type="text" class="form-control" name="handfeel" value="<?= @$_GET['handfeel'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Lebar kain*</b></label>
                      <input type="text" class="form-control" name="lebar_kain" value="<?= @$_GET['lebar_kain'] ?>" required="required">
                    </div>
                    <div class="col-sm-6">
                      <label class="col-sm control-label"><b>Gramasi*</b></label>
                      <input type="text" class="form-control" name="gramasi" value="<?= @$_GET['gramasi'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-12">
                      <label class="col-sm control-label"><b>Keterangan</b></label>
                      <textarea class="form-control" name="keterangan">
                        <?= @$_GET['keterangan'] ?>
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
                    <input type="hidden" name="jumlah_cup" value="<?= $_GET['jumlah_cup'] ?>">
                    <?php for($i = 1; $i <= $_GET['jumlah_cup']; $i++) { ?>
                    <tr>
                      <td>
                        <input type="text" class="form-control" name="cup_a-<?= $i ?>" placeholder="<?= 'cup ke '.$i ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="cup_b-<?= $i ?>" placeholder="<?= 'cup ke '.$i ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="cup_c-<?= $i ?>" placeholder="<?= 'cup ke '.$i ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="cup_d-<?= $i ?>" placeholder="<?= 'cup ke '.$i ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="cup_e-<?= $i ?>" placeholder="<?= 'cup ke '.$i ?>">
                      </td>  
                    </tr>
                  <?php } ?>
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="add" class="btn btn-success" style="margin-left: 50px;">Tambah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      </section>
    </section>
  <script src="<?= base_url('assets/js/jquery.js'); ?>"></script>
    <script type="text/javascript">
       function displayVals() {
        var singleValues = $( "#no_po" ).val(); 
        // When using jQuery 3:
        // var multipleValues = $( "#multiple" ).val();
        // console.log(singleValues);
        showPO(singleValues);
      }
       
      $( "#no_po" ).change( displayVals );
      displayVals();

      function showPO(str) {
          $.ajax({
                url: 'getpo.php',
                type: "post",
                dataType: "json",
                cache: false,
                data: {
                    nopo: str
                },
                success: function (data) {
                   console.log(data.tanggal_po);
                     $("#tanggal_po").val(data.tanggal_po); 
                  

                      if(data.id_customer){
 
                        var o = "<option selected='selected' value='"+data.id_customer+"'>"+data.id_customer+"|"+data.namacust+"</option>"
                      $("#nama_customer").prepend(o);  
                    }
                    else{ 
                      $('#nama_customer').find('option:first').remove();
                    }
                    document.getElementById("txtHint").innerHTML = data.tanggal_po;
                    document.getElementById("txtHint2").innerHTML = data.id_customer;
                }
            });
        }
    </script>

<?php   include('../template/footer.php'); ?>