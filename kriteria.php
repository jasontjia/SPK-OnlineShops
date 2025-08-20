<?php 
	include('config.php');
	include('fungsi.php');

	// menjalankan perintah edit
	if(isset($_POST['edit'])) {
		$id = $_POST['id'];

		header('Location: edit.php?jenis=kriteria&id='.$id);
		exit();
	}

	// menjalankan perintah delete
	if(isset($_POST['delete'])) {
		$id = $_POST['id'];
		deleteKriteria($id);
	}

	// menjalankan perintah tambah
	if(isset($_POST['tambah'])) {
		$nama = $_POST['nama'];
		tambahData('kriteria',$nama);
	}

	include('header.php');
?>

<!-- <section class="content">
	<h2 class="ui header">Kriteria</h2>
	
	<table class="ui celled table">
		<thead>
			<tr>
				<th class="collapsing">No</th>
				<th colspan="2">Nama Kriteria</th>
			</tr>
		</thead>
		<tbody>
		<?php
			// Menampilkan list kriteria
			$query = "SELECT id,nama FROM kriteria ORDER BY id";
			$result	= mysqli_query($koneksi, $query);
			$i = 0;
			while ($row = mysqli_fetch_array($result)) {
				$i++;
		?>
			<tr>
				<td><?php echo $i ?></td>
				<td><?php echo $row['nama'] ?></td>
				<td class="right aligned collapsing">
					<form method="post" action="kriteria.php">
						<input type="hidden" name="id" value="<?php echo $row['id'] ?>">
						<button type="submit" name="edit" class="ui mini teal left labeled icon button"><i class="right edit icon"></i>EDIT</button>
						<button type="submit" name="delete" class="ui mini red left labeled icon button"><i class="right remove icon"></i>DELETE</button>
					</form>
				</td>
			</tr>
		
	<?php } ?>
		</tbody>
		<tfoot class="full-width">
			<tr>
				<th colspan="3">
					<a href="tambah.php?jenis=kriteria">
						<div class="ui right floated small primary labeled icon button">
						<i class="plus icon"></i>Tambah
						</div>
					</a>
				</th>
			</tr>
		</tfoot>
	</table>
	<br>
	<form action="alternatif.php">
	<button class="ui right labeled icon button" style="float: right;">
		<i class="right arrow icon"></i>
		Lanjut
	</button>
	</form>
</section> -->
<section class="tablekriteria">
<table id="kriteria">
  <thead>
    <tr class="blue">
      <th>Kode</th>
      <th>Nama Kriteria</th>
    </tr>
  </thead>
  <tbody>
    <tr class="blue-background">
      <td data-label="Kode">C1</td>
      <td data-label="Nama Kriteria">Harga</td>
    </tr>
    <tr>
	  <td data-label="Kode">C2</td>
      <td data-label="Nama Kriteria">Promo</td>
    </tr>
	<tr>
	  <td data-label="Kode">C3</td>
      <td data-label="Nama Kriteria">Waktu Pengiriman</td>
    </tr>
	<tr>
	  <td data-label="Kode">C4</td>
      <td data-label="Nama Kriteria">Jumlah Seller</td>
    </tr>
	<tr>
	  <td data-label="Kode">C5</td>
      <td data-label="Nama Kriteria">Jumlah Pengguna</td>
    </tr>
	<tr>
	  <td data-label="Kode">C6</td>
      <td data-label="Nama Kriteria">Variasi Produk</td>
    </tr>
  </tbody>
</table>

</section>

<?php include('footer.php'); ?>