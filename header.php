<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Sistem Pendukung Keputusan metode AHP</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="semantic/dist/semantic.min.css">
	<link rel="icon" href="assets/img/LOGO APK PROYEK PPL ONLINE SHOP DSS.png" type="image/x-icon">
	<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
	<script src="semantic/dist/semantic.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>

<body>
<header>
	<h1>Sistem Pendukung Keputusan Dengan Metode AHP</h1>
</header>

<div class="wrapper">
	<nav id="navigation" role="navigation">
		<img src="assets/img/LOGO APK PROYEK PPL ONLINE SHOP DSS.png" alt="" class="gambar">
		<ul>
			<li><a class="item" href="index.php">Home</a></li>
			<li>
				<a class="item" href="kriteria.php">Kriteria
					<div class="ui blue tiny label" style="float: right;"><?php echo getJumlahKriteria(); ?></div>
				</a>
			</li>
			<li>
				<a class="item" href="alternatif.php">Alternatif
					<div class="ui blue tiny label" style="float: right;"><?php echo getJumlahAlternatif(); ?></div>
				</a>
			</li>
			<li><a class="item" href="bobot_kriteria.php">Perbandingan Kriteria</a></li>
			<li><a class="item" href="bobot.php?c=1">Perbandingan Alternatif</a></li>
				<ul>
					<?php
						if (getJumlahKriteria() > 0) {
							for ($i=0; $i <= (getJumlahKriteria()-1); $i++) {
								echo "<li><a class='item' href='bobot.php?c=".($i+1)."'>".getKriteriaNama($i)."</a></li>";
							}
						}
					?>
				</ul>
			<li><a class="item" href="hasil.php">Hasil</a></li>
			<li class="dropdown">
				<a class="item" href="#">Presentase Hasil</a>
				<ul class="dropdown-content">
					<li><a class="item" href="presentase.php" onclick="showPieChart()">Pie Chart</a></li>
					<li><a class="item" href="barchart.php" onclick="showBarChart()">Bar Chart</a></li>
				</ul>
			</li>
		</ul>
	</nav>

	<script type="text/javascript">
  		function showPieChart() {
    		document.getElementById('barChart').style.display = 'none';
    		document.getElementById('pieChart').style.display = 'block';
  		}

  		function showBarChart() {
    		document.getElementById('pieChart').style.display = 'none';
    		document.getElementById('barChart').style.display = 'block';
  		}
	</script>
