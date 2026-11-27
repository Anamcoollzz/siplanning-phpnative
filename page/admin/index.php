<?php   
      include('../template/header.php');
      if($_SESSION['role'] != 'ADMIN'){ header('Location: '.base_url('auth/login.php'));} 
      $query = mysqli_query($conn, "SELECT * from user where role != 'ADMIN'");
      $result = mysqli_fetch_assoc($query);
  ?>


    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="fa fa-users"></i> Pengguna</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Home</a></li>
              <li><i class="fa fa-users"></i>Pengguna</li>
            </ol>
          </div>
        </div>
        <div class="row">
                  <div class="col-lg-12">
                    <section class="panel">
                      <header class="panel-heading">
                        Data KP
                        <a href="add_user.php" class="btn btn-primary pull-right">Tambah data pengguna</a>
                      </header>

                      <?php alert() ?>
                      
                      <table class="table table-striped table-advance table-hover" id="table_users">
                        <thead>
                          <tr>
                            <th> #</th>
                            <th> Gambar</th>
                            <th> Nama</th>
                            <th> Username</th>
                            <th> Password</th>
                            <th> Group</th>
                            <th> Aksi</th>    
                            <!-- <th> Aksi</th> -->
                          </tr>
                          </thead>
                          <tbody>
                          <?php $no = 1; foreach($query as $user) { ?>
                          <tr>
                      		  <td><?= $no++ ?></td>
                      		  <td>
                      		  	<span class="profile-ava">
                      		  	<img  height="50px" width="auto" src="<?= base_url('/assets/img/upload/').$user['gambar'] ?>">
                      		  </span>
                      		  </td>
                              <td><?= $user['nama']; ?></td>
                              <td><?= $user['username']; ?></td>
                              <td><?= $user['password']; ?></td>
                              <td><?= $user['role']; ?></td>
                              <td>
                                <?php 
                                  $hapus = 'del='.$user['user_id'] . '&nama='.$user['nama'] . '&gambar='.$user['gambar'];
                                  $ubah = 'id='.$user['user_id'];
                                 ?>
                                <a href="proses.php?<?= $hapus ?>" onclick="return confirm('apakah anda yakin ingin menghapus?')" class="btn btn-danger">Hapus</a>
                                <a href="edit_user.php?<?= $ubah ?>" class="btn btn-info">Ubah</a>
                              </td>
                        </tr>
                        <?php } ?> 
                        </tbody>
                      </table>
                    </section>
                  </div>
                </div>

      </section>
    </section>

 
  <?php include('../template/footer.php') ?>