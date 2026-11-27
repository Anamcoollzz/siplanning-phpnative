<?php   
      include('../template/header.php');
      $user = mysqli_query($conn, "SELECT distinct(role) as role from user where role != 'ADMIN'");
  ?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page-header"><i class="fa fa-users"></i> Pengguna</h3>
          <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
            <li><i class="fa fa-users"></i><a href="index.php">Pengguna</a></li>
            <li><i class="fa fa-plus"></i> Tambah data pengguan</li>
          </ol>
        </div>
      </div>


        <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
                Form tambah data pengguna

              </header>
              <?php alert() ?>
              <div class="panel-body">
                <form enctype="multipart/form-data" class="form-horizontal " method="post" action="proses.php">

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Nama*</label>
                      <input type="text" class="form-control" name="nama" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Username*</label>
                      <input type="text" class="form-control" name="username" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Password*</label>
                      <input type="text" class="form-control" name="password" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Group*</label>
                      <select name="group" class="form-control">
                        <?php foreach($user as $data) { ?>
                          <option value="" hidden="">--Pilih group--</option>
                          <option value="<?= $data['role'] ?>"><?= $data['role'] ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Gambar</label>
                      <input type="file" class="form-control" name="gambar" >
                    </div>
                  </div>
                    </tr>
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

<?php   include('../template/footer.php'); ?>