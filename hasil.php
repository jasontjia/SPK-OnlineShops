<?php

include('config.php');
include('fungsi.php');


// menghitung perangkingan
$jmlKriteria 	= getJumlahKriteria();
$jmlAlternatif	= getJumlahAlternatif();
$nilai			= array();

// mendapatkan nilai tiap alternatif
for ($x=0; $x <= ($jmlAlternatif-1); $x++) {
	// inisialisasi
	$nilai[$x] = 0;

	for ($y=0; $y <= ($jmlKriteria-1); $y++) {
		$id_alternatif 	= getAlternatifID($x);
		$id_kriteria	= getKriteriaID($y);

		$pv_alternatif	= getAlternatifPV($id_alternatif,$id_kriteria);
		$pv_kriteria	= getKriteriaPV($id_kriteria);

		$nilai[$x]	 	+= ($pv_alternatif * $pv_kriteria);
	}
}

// update nilai ranking
for ($i=0; $i <= ($jmlAlternatif-1); $i++) {
	$id_alternatif = getAlternatifID($i);
	$query = "INSERT INTO ranking VALUES ($id_alternatif,$nilai[$i]) ON DUPLICATE KEY UPDATE nilai=$nilai[$i]";
	$result = mysqli_query($koneksi,$query);
	if (!$result) {
		echo "Gagal mengupdate ranking";
		exit();
	}
}

include('header.php');

?>

<section class="content">
	<h2 class="ui header">Hasil Perhitungan</h2>
	<div class="tabelhasil">
	<table class="ui celled table">
		<thead>
		<tr>
			<th>Kriteria</th>
			<th>Priority Vector</th>
			<?php
			for ($i=0; $i <= (getJumlahAlternatif()-1); $i++) {
				echo "<th>".getAlternatifNama($i)."</th>\n";
			}
			?>
		</tr>
		</thead>
		<tbody>

		<?php
			for ($x=0; $x <= (getJumlahKriteria()-1) ; $x++) {
				echo "<tr>";
				echo "<td>".getKriteriaNama($x)."</td>";
				echo "<td>".round(getKriteriaPV(getKriteriaID($x)),5)."</td>";

				for ($y=0; $y <= (getJumlahAlternatif()-1); $y++) {
					echo "<td>".round(getAlternatifPV(getAlternatifID($y),getKriteriaID($x)),5)."</td>";
				}


				echo "</tr>";
			}
		?>
		</tbody>

		<tfoot>
		<tr>
			<th colspan="2">Total</th>
			<?php
			for ($i=0; $i <= ($jmlAlternatif-1); $i++) {
				echo "<th>".round($nilai[$i],5)."</th>";
			}
			?>
		</tr>
		</tfoot>

	</table>
	</div>


	<h2 class="ui header">Perangkingan</h2>
	<div class="rangking">
		<table class="ui celled collapsing table">
			<thead>
				<tr>
					<th>Peringkat</th>
					<th>Alternatif</th>
					<th>Nilai</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$query  = "SELECT id,nama,id_alternatif,nilai FROM alternatif,ranking WHERE alternatif.id = ranking.id_alternatif ORDER BY nilai DESC";
					$result = mysqli_query($koneksi, $query);

					$i = 0;
					while ($row = mysqli_fetch_array($result)) {
						$i++;
					?>
					<tr>
						<?php if ($i == 1) {
							echo "<td><div class=\"ui ribbon label\">Pertama</div></td>";
						} else {
							echo "<td>".$i."</td>";
						}

						?>

						<td><?php echo $row['nama'] ?></td>
						<td><?php echo $row['nilai'] ?></td>
					</tr>

					<?php
					}


				?>
			</tbody>
		</table>

		<div class="hasil">
			<h2>Hasil Rekomendasi</h2>
			<div class="rank">
				<h2>
				<?php
				$hasil = "SELECT a.nama FROM alternatif a INNER JOIN ranking r ON a.id = r.id_alternatif WHERE r.nilai = (SELECT MAX(nilai) FROM ranking)";

				$result = mysqli_query($koneksi, $hasil);

				$row = $result->fetch_assoc();
				
				echo $row['nama'];

				?>
				</h2>
			</div>

		</div>
	</div>


	<br><a href="presentase.php"><button type="button" class="konversi">Konversi PieChart</button></a></br>
</section>

<?php include('footer.php'); ?>
