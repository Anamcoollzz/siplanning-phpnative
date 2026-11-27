<?php   
      include('../template/header.php');
      $user = mysqli_query($conn, "SELECT distinct(role) as role from user where role != 'ADMIN'");
      $query = mysqli_query($conn, "SELECT * from user where user_id = '$_GET[id]'");
      $row = mysqli_fetch_assoc($query);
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
                  <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                  <input type="hidden" name="gambar_lama" value="<?= $row['gambar'] ?>">
                  <div class="form-group">
                    <div class="col-sm-4">
                      <span class="profile-ava" style="center">
                        <img  height="100px" width="100px" class="ml-5"  src="../../assets/img/upload/<?= $row['gambar'] ?>">
                      </span>
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Nama*</label>
                      <input type="text" class="form-control" name="nama" value="<?= $row['nama'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Username*</label>
                      <input type="text" class="form-control" name="username"value="<?= $row['username'] ?>" required="required">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Gambar</label>
                      <input type="file" class="form-control" name="gambar" >
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Password*</label>
                      <input type="text" class="form-control" name="password" value="<?= $row['password'] ?>" required="required">
                    </div>
                    <div class="col-sm-4">
                      <label class="col-sm control-label">Group*</label>
                      <select name="group" class="form-control">
                        <?php foreach($user as $data) { ?>
                          <option value="" hidden="">--Pilih group--</option>
                          <option value="<?= $data['role'] ?>" <?= $row['role'] == $data['role'] ? 'selected' : null ?>><?= $data['role'] ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                    </tr>
                  </table>

                  <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" name="edit" class="btn btn-success" style="margin-left: 50px;">Ubah</button>
                  </div>

                </form>
              </div>
            </section>
          </div>
        </div>

      </section>
    </section>

<?php   include('../template/footer.php'); ?>