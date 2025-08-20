<?php
	include('config.php');
	include('fungsi.php');

	$jenis = $_GET['c'];

	include('header.php');
?>
<section class="content">
<h3 class="tableheader">Tabel Tingkat Kepentingan menurut Saaty (1980)</h3>

<div class="peralternatif">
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
	<table id="alternatif">
		<thead>
			<tr>
			<th>Kode</th>
			<th>Nama Alternatif</th>
			</tr>
		</thead>
		<tbody>
			<tr>
			<td data-label="Kode">A1</td>
			<td data-label="Nama Kriteria">Shopee</td>
			</tr>
			<tr>
			<td data-label="Kode">A2</td>
			<td data-label="Nama Kriteria">Bukalapak</td>
			</tr>
			<tr>
			<td data-label="Kode">A3</td>
			<td data-label="Nama Kriteria">Lazada</td>
			</tr>
			<tr>
			<td data-label="Kode">A4</td>
			<td data-label="Nama Kriteria">Blibli</td>
			</tr>
			<tr>
			<td data-label="Kode">A5</td>
			<td data-label="Nama Kriteria">Tokopedia</td>
			</tr>
		</tbody>
		</table>

	</div>
</div>

	<h2 class="teksalternatif">Perbandingan Alternatif &rarr; <?php echo getKriteriaNama($jenis-1) ?></h2>
	<?php showTabelPerbandingan($jenis,'alternatif'); ?>
</section>

<?php include('footer.php'); ?>