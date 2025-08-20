<?php

include('config.php');
include('fungsi.php');
include('header.php');

?>

<?php
 $koneksi = mysqli_connect("localhost", "root", "", "ahp");
 $query = "SELECT alternatif.nama, nilai, count(*) FROM ranking INNER JOIN alternatif ON ranking.id_alternatif = alternatif.id GROUP BY alternatif.nama, nilai";
 $result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
  <head>
    <link rel="stylesheet" type="text/css" href="semantic/dist/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
	  <script src="semantic/dist/semantic.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script type="text/javascript">
      document.addEventListener("DOMContentLoaded", function(event) {
        var options = {
          chart: {
            type: 'pie',
          },
          series: [],
          labels: [],
          colors: ['#3CB371', '#1E90FF', '#4169E1', '#5F9EA0', '#B0C4DE'],
          title: {
            style: { fontSize: '25px' },
            text: 'Presentase Hasil Perankingan Alternatif'
          },
          tooltip: {
            y: {
              formatter: function(value) {
                return value + '%';
              }
            }
          },
          dataLabels: {
          enabled: true,
          formatter: function(val) {
            return val + '%';
          },
          style: {
            fontSize: '30.5px', // Adjust the font size here
          },
        },
      };

        var chartData = [
          <?php
            while($row = mysqli_fetch_array($result)) {
              echo "{ name: '".$row["nama"]."', data: ".$row["nilai"]." },";
            }
          ?>
        ];

        chartData.forEach(function(data, index) {
          options.series.push(data.data);
          options.labels.push(data.name);
          options.colors.push('#' + Math.floor(Math.random() * 16777215).toString(16));
        });

        var chart = new ApexCharts(document.querySelector("#piechart"), options);
        chart.render();
      });
    </script>
  </head>
  <body>
    <div class="piechart">
        <h1>Pie Chart Sistem Pendukung Keputusan Online Shops Metode AHP</h1>
        <br><br>
        <div id="piechart" style="width: 1000px; height: 500px;"></div>
    </div>
  </body>
</html>

<?php include('footer.php'); ?>
