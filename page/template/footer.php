


	<!--main content end-->
	<div class="text-right">
	  <div class="credits">
	      <!--
	        All the links in the footer should remain intact.
	        You can delete the links only if you purchased the pro version.
	        Licensing information: https://bootstrapmade.com/license/
	        Purchase the pro version form: https://bootstrapmade.com/buy/?theme=NiceAdmin
	      -->
	      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
	    </div>
	</div>

	</section>
	<!-- container section end -->

  <!-- javascripts -->
  <script src="<?= base_url('assets/js/jquery.js'); ?>"></script>
  <script src="<?= base_url('assets/DataTables/datatables.js'); ?>"></script>
  <script src="<?= base_url('assets/js/popper.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/bootstrap.min.js'); ?>"></script>
  <!-- nice scroll -->
  <script src="<?= base_url('assets/js/jquery.scrollTo.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/jquery.nicescroll.js'); ?>" type="text/javascript"></script>
  <!--custome script for all page-->
  <script src="<?= base_url('assets/js/scripts.js'); ?>"></script>
  <!-- select2 -->
	<script src="<?= base_url('assets/') ?>select2/select2.min.js"></script>

  <script type="text/javascript">
  	$(document).ready(function(){
  		$('.table').DataTable({
			"language" : {
				"decimal":        "",
				"emptyTable":     "Tak ada data yang tersedia pada tabel ini",
				"info":           "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
				"infoEmpty":      "Menanpilkan 0 hingga 0 dari 0 entri",
				"infoFiltered":   "(saring dari _MAX_ total entri)",
				"infoPostFix":    "",
				"thousands":      ",",
				"lengthMenu":     "Menampilkan _MENU_ entri",
				"loadingRecords": "Memuat...",
				"processing":     "Memproses...",
				"search":         "Pencarian:",
				"zeroRecords":    "Tidak ditemukan data yang cocok ",
				"paginate": {
					"first":      "Pertama",
					"last":       "Terakhir",
					"next":       "Selanjutnya",
					"previous":   "Sebelumnya"
				},
				"aria": {
					"sortAscending":  ": aktifkan untuk mengurutkan kolom yang naik",
					"sortDescending": ": aktifkan untuk mengurutkan kolom yang turun"
				}
			}
		  });

		  $('.pilihCustomer').select2();
		  $('#pilih_warna').select2();
		  $('#pilih_handfeel').select2();
		  $('.pilihMesinPewarnaan').select2();
		  $('.pilihMesinPenguapan').select2();
		  
	  })
	  
  </script>


</body>

</html>
