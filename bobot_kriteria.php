<?php
	include('config.php');
	include('fungsi.php');

	include('header.php');
?>
<section class="content">
    <h3 class="tableheader">Tabel Tingkat Kepentingan menurut Saaty (1980)</h3>

	<div class="perkriteria">
		<div class="tablecontent">
		<table class="ui collapsing striped blue table">
			<thead>
				<tr>
					<th>Nilai Numerik</th>
					<th>Tingkat Kepentingan <em>(Preference)</em></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td class="center aligned">1</td>
					<td>Sama pentingnya <em>(Equal Importance)</em></td>
				</tr>
				<tr>
					<td class="center aligned">2</td>
					<td>Sama hingga sedikit lebih penting</td>
				</tr>
				<tr>
					<td class="center aligned">3</td>
					<td>Sedikit lebih penting <em>(Slightly more importance)</em></td>
				</tr>
				<tr>
					<td class="center aligned">4</td>
					<td>Sedikit lebih hingga jelas lebih penting</td>
				</tr>
				<tr>
					<td class="center aligned">5</td>
					<td>Jelas lebih penting <em>(Materially more importance)</em></td>
				</tr>
				<tr>
					<td class="center aligned">6</td>
					<td>Jelas hingga sangat jelas lebih penting</td>
				</tr>
				<tr>
					<td class="center aligned">7</td>
					<td>Sangat jelas lebih penting <em>(Significantly more importance)</em></td>
				</tr>
				<tr>
					<td class="center aligned">8</td>
					<td>Sangat jelas hingga mutlak lebih penting</td>
				</tr>
				<tr>
					<td class="center aligned">9</td>
					<td>Mutlak lebih penting <em>(Absolutely more importance)</em></td>
				</tr>
			</tbody>
		</table>
		</div>

		<div>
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
		</div>
	</div>
		
	<h2 class="tekskriteria">Perbandingan Kriteria</h2>
	<?php showTabelPerbandingan('kriteria','kriteria'); ?>
</section>

<?php include('footer.php'); ?>